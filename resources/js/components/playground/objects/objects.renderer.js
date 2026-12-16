import Matter from 'matter-js';

// Display a multiplier when one body represents multiple objects.
function drawQuantityLabel(context, quantity) {
    if (quantity <= 1) {
        return;
    }

    context.font = 'bold 11px system-ui';
    context.textAlign = 'center';
    context.textBaseline = 'middle';
    context.strokeStyle = '#18212b';
    context.lineWidth = 3;
    context.fillStyle = '#fff';
    context.strokeText(`×${quantity}`, 0, 0);
    context.fillText(`×${quantity}`, 0, 0);
}

function drawObject(context, body, pixelRatio) {
    const { image, width, height, scale, offset } = body.plugin.render;

    if (!image.complete || !image.naturalWidth) {
        return;
    }

    const widthAtScale = width * scale;
    const heightAtScale = height * scale;
    const cosine = Math.cos(body.angle);
    const sine = Math.sin(body.angle);

    // Apply the body's rotation and position only to this object's drawing.
    context.setTransform(
        pixelRatio * cosine,
        pixelRatio * sine,
        pixelRatio * -sine,
        pixelRatio * cosine,
        pixelRatio * body.position.x,
        pixelRatio * body.position.y,
    );
    context.drawImage(
        image,
        (-width / 2 + offset.x) * scale,
        (-height / 2 + offset.y) * scale,
        widthAtScale,
        heightAtScale,
    );
    drawQuantityLabel(context, body.plugin.object.quantity);
}

// Draw generated artwork after Matter.js has drawn the physical scene.
export function installObjectRenderer(render, bodies) {
    function drawObjects() {
        const context = render.context;
        const ratio = render.options.pixelRatio;

        context.save();

        for (const body of bodies) {
            drawObject(context, body, ratio);
        }

        context.restore();
    }

    Matter.Events.on(render, 'afterRender', drawObjects);

    return {
        destroy() {
            Matter.Events.off(render, 'afterRender', drawObjects);
        },
    };
}
