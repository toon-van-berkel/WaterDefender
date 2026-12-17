import Matter from 'matter-js';

import { PLAYGROUND_CONFIG as config } from './playground.config.js';
import { limitVelocity } from '../physics/physics.velocity.js';

const { Body, Composite, Constraint, Query, Sleeping, Vector } = Matter;

// Calculate a capped throw velocity from recent pointer samples.
export function calculateThrowVelocity(samples) {
    if (samples.length < 2) {
        return null;
    }

    const firstSample = samples[0];
    const lastSample = samples.at(-1);
    const elapsedTime = lastSample.timestamp - firstSample.timestamp;

    if (elapsedTime < config.throwing.minSampleDuration) {
        return null;
    }

    // Convert pointer movement into velocity per physics step.
    const velocity = {
        x: ((lastSample.x - firstSample.x) * config.throwing.stepDuration) / elapsedTime,
        y: ((lastSample.y - firstSample.y) * config.throwing.stepDuration) / elapsedTime,
    };

    return limitVelocity(velocity, config.physics.maxSpeed);
}

export function installInteractions(engine, render, bodies) {
    const canvas = render.canvas;
    let activeDrag = null;
    let selectedBody = null;

    // Convert CSS pixels to Matter.js world coordinates.
    function getPointerPosition(event) {
        const canvasBounds = canvas.getBoundingClientRect();

        return {
            x: ((event.clientX - canvasBounds.left) * render.options.width) / canvasBounds.width,
            y: ((event.clientY - canvasBounds.top) * render.options.height) / canvasBounds.height,
        };
    }

    function showObjectInformation(body) {
        if (body) {
            canvas.dispatchEvent(
                new CustomEvent('playground:object', {
                    bubbles: true,
                    detail: { id: body.plugin.object.definition.id },
                }),
            );
        }
    }

    function handleKeyboard(event) {
        const keys = ['PageUp', 'PageDown', 'ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'];
        if (!keys.includes(event.key) || !bodies.length) {
            return;
        }

        event.preventDefault();
        const index = bodies.indexOf(selectedBody);
        if (event.key === 'PageUp' || event.key === 'PageDown' || index === -1) {
            const direction = event.key === 'PageUp' ? -1 : 1;
            selectedBody = bodies[index === -1 ? 0 : (index + direction + bodies.length) % bodies.length];
            showObjectInformation(selectedBody);
            const status = canvas.closest('.playground-wrapper')?.querySelector('[data-playground-status]');
            if (status) {
                status.textContent = `Selected ${selectedBody.plugin.object.definition.name}.`;
            }
            return;
        }

        const offsets = {
            ArrowUp: [0, -20],
            ArrowDown: [0, 20],
            ArrowLeft: [-20, 0],
            ArrowRight: [20, 0],
        };
        const [x, y] = offsets[event.key];
        const { position, bounds } = selectedBody;
        const dx = Math.max(-bounds.min.x, Math.min(x, render.options.width - bounds.max.x));
        const dy = Math.max(-bounds.min.y, Math.min(y, render.options.height - bounds.max.y));
        Sleeping.set(selectedBody, false);
        Body.setPosition(selectedBody, { x: position.x + dx, y: position.y + dy });
        Body.setVelocity(selectedBody, { x: 0, y: 0 });
    }

    function handleObjectHover(event) {
        if (!activeDrag && event.pointerType !== 'touch') {
            showObjectInformation(Query.point(bodies, getPointerPosition(event)).at(-1));
        }
    }

    function handlePointerDown(event) {
        if (event.button !== 0 || activeDrag) {
            return;
        }

        const pointerPosition = getPointerPosition(event);
        const body = Query.point(bodies, pointerPosition).at(-1);

        if (!body) {
            return;
        }

        showObjectInformation(body);
        Sleeping.set(body, false);
        event.preventDefault();
        canvas.setPointerCapture(event.pointerId);

        // The constraint stores the attachment offset at the body's current angle.
        const dragConstraint = Constraint.create({
            pointA: pointerPosition,
            bodyB: body,
            pointB: Vector.sub(pointerPosition, body.position),
            length: 0,
            stiffness: config.dragging.stiffness,
            damping: config.dragging.damping,
            render: { visible: false },
        });

        Composite.add(engine.world, dragConstraint);

        activeDrag = {
            body,
            constraint: dragConstraint,
            pointerId: event.pointerId,
            samples: [
                {
                    ...pointerPosition,
                    timestamp: performance.now(),
                },
            ],
        };

        canvas.classList.add('dragging');
    }

    function handlePointerMove(event) {
        if (!activeDrag || activeDrag.pointerId !== event.pointerId) {
            return;
        }

        if (!bodies.includes(activeDrag.body)) {
            releaseObject();
            return;
        }

        const pointerPosition = getPointerPosition(event);
        activeDrag.constraint.pointA.x = pointerPosition.x;
        activeDrag.constraint.pointA.y = pointerPosition.y;

        const timestamp = performance.now();

        activeDrag.samples.push({ ...pointerPosition, timestamp });

        // Keep only recent movement so old samples do not affect the throw.
        activeDrag.samples = activeDrag.samples.filter(
            (sample) => timestamp - sample.timestamp <= config.throwing.sampleDuration,
        );
    }

    function releaseObject(event, shouldThrow = false) {
        if (!activeDrag || (event && event.pointerId !== activeDrag.pointerId)) {
            return;
        }

        if (shouldThrow) {
            handlePointerMove(event);
        }

        // A move can release the drag when rebuilding removes its body.
        if (!activeDrag) {
            return;
        }

        const { body, constraint, pointerId, samples } = activeDrag;
        activeDrag = null;

        Composite.remove(engine.world, constraint);

        if (shouldThrow && bodies.includes(body)) {
            const throwVelocity = calculateThrowVelocity(samples);

            if (throwVelocity) {
                Body.setVelocity(body, throwVelocity);
            }
        }

        if (canvas.hasPointerCapture(pointerId)) {
            canvas.releasePointerCapture(pointerId);
        }

        canvas.classList.remove('dragging');
    }

    const handlePointerUp = (event) => releaseObject(event, true);
    const handlePointerCancel = (event) => releaseObject(event);
    const handleWindowBlur = () => releaseObject();

    canvas.addEventListener('pointerdown', handlePointerDown);
    const scene = canvas.parentElement;
    scene.addEventListener('keydown', handleKeyboard);
    canvas.addEventListener('pointermove', handleObjectHover);
    canvas.addEventListener('pointermove', handlePointerMove);
    canvas.addEventListener('pointerup', handlePointerUp);
    canvas.addEventListener('pointercancel', handlePointerCancel);
    canvas.addEventListener('lostpointercapture', handlePointerCancel);
    window.addEventListener('blur', handleWindowBlur);

    return {
        release: () => releaseObject(),
        destroy() {
            releaseObject();
            scene.removeEventListener('keydown', handleKeyboard);
            canvas.removeEventListener('pointerdown', handlePointerDown);
            canvas.removeEventListener('pointermove', handleObjectHover);
            canvas.removeEventListener('pointermove', handlePointerMove);
            canvas.removeEventListener('pointerup', handlePointerUp);
            canvas.removeEventListener('pointercancel', handlePointerCancel);
            canvas.removeEventListener('lostpointercapture', handlePointerCancel);
            window.removeEventListener('blur', handleWindowBlur);
        },
    };
}
