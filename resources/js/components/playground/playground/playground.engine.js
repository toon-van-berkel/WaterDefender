import Matter from 'matter-js';
import { PLAYGROUND_CONFIG as config } from './playground.config.js';

const { Engine, Render, Runner } = Matter;

export function createPlayground(playground) {
    const engine = Engine.create(config.engine);
    const render = Render.create({
        element: playground,
        engine,
        options: {
            width: playground.clientWidth,
            height: playground.clientHeight,
            wireframes: false,
            background: config.rendering.background,
            pixelRatio: Math.min(
                globalThis.devicePixelRatio || 1,
                config.rendering.maxPixelRatio,
            ),
        },
    });
    const runner = Runner.create();
    let started = false;

    return {
        playground,
        engine,
        render,
        get width() {
            return render.options.width;
        },
        get height() {
            return render.options.height;
        },
        start() {
            if (started) {
                return;
            }

            started = true;
            Render.run(render);
            Runner.run(runner, engine);
        },
        destroy() {
            if (!started) {
                return;
            }

            Render.stop(render);
            Runner.stop(runner);
            render.canvas.remove();
            Engine.clear(engine);
            started = false;
        },
    };
}
