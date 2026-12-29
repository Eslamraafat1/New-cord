// Loaded on the home page only when its sections were rearranged from the dashboard: the scroll scenes
// measure themselves in the order they were made, so they are put in the order of the page.
const scenes = Object.values(await import(new URL(import.meta.url).searchParams.get('gsap')))
    .find((tool) => tool && tool.getAll && tool.sort && tool.refresh);
let known = 0;
const follow = () => {
    const all = scenes.getAll();
    if (all.length === known) return;
    known = all.length;
    // The page gives its scenes fixed priorities; they are replaced by the place of each on the page.
    const first = (scene) => (scene.vars.placed ??= scene.vars.refreshPriority || 0);
    [...all].sort((a, b) => {
        if (!a.trigger || !b.trigger || a.trigger === b.trigger) return first(b) - first(a);
        return a.trigger.compareDocumentPosition(b.trigger) & Node.DOCUMENT_POSITION_PRECEDING ? 1 : -1;
    }).forEach((scene, i) => (scene.vars.refreshPriority = all.length - i));
    scenes.sort();
    scenes.refresh();
};
if (scenes) {
    follow();
    setInterval(follow, 500);
}
