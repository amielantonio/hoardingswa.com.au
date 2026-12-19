import { createApp, h, type Component } from 'vue';

type Loader = () => Promise<unknown>;

/**
 * Vue "islands": PHP renders markup like
 *
 *   <div data-vue="FaqAccordion" data-props='{"questions":[...]}'> ...fallback HTML... </div>
 *
 * and this mounts the matching component on top of it. Only the components used on
 * a page are downloaded (each .vue file is its own lazy chunk).
 */
export function mountIslands(modules: Record<string, Loader>, root: ParentNode = document): void {
  const registry = new Map<string, Loader>(
    Object.entries(modules).map(([path, loader]) => [
      path
        .split('/')
        .pop()!
        .replace(/\.vue$/, ''),
      loader,
    ]),
  );

  root.querySelectorAll<HTMLElement>('[data-vue]:not([data-vue-mounted])').forEach(async (el) => {
    const name = el.dataset.vue!;
    const loader = registry.get(name);

    if (!loader) {
      console.warn(`[islands] No component named "${name}"`);
      return;
    }

    let props: Record<string, unknown> = {};
    try {
      props = JSON.parse(el.dataset.props ?? '{}');
    } catch {
      console.warn(`[islands] Invalid data-props on "${name}"`);
    }

    // Resolve first, then mount, so the server-rendered fallback stays visible until ready.
    const component = ((await loader()) as { default: Component }).default;
    createApp({ render: () => h(component, props) }).mount(el);
    el.dataset.vueMounted = 'true';
  });
}
