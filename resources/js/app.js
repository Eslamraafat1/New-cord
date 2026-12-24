import { initializeCordMotion } from './motion';

// Bootstrap 5 JS, axios and Vue are only needed where a page provides #app (the
// auth scaffolding layout), so public pages never download or parse them.
if (document.querySelector('#app')) {
    Promise.all([
        import('vue'),
        import('./components/ExampleComponent.vue'),
        import('./bootstrap'),
    ]).then(([{ createApp }, { default: ExampleComponent }]) => {
        const app = createApp({});
        app.component('example-component', ExampleComponent);
        app.mount('#app');
    });
}

// Once the entrance states are set, the master layout may reveal arriving content
// (html.cord-motion), even if a module failed along the way.
const startMotion = () => {
    try {
        initializeCordMotion();
    } finally {
        document.documentElement.classList.add('cord-motion');
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startMotion, { once: true });
} else {
    startMotion();
}
