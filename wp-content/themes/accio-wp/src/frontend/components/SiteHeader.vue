<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

// Rendered by blocks/site-header/render.php, which outputs the same markup as a fallback.
// Styles: src/styles/blocks/_site-header.scss
// phone.iconSvg is theme constant markup from inc/Core/Icons.php.
// The quote button opens the drawer <dialog> rendered after the header in PHP, through the
// HTML command attributes; src/frontend/drawers.ts covers browsers without them.

interface MenuItem {
  id: number;
  title: string;
  url: string;
  target: string;
  current: boolean;
  children: MenuItem[];
}

const props = defineProps<{
  siteName: string;
  homeUrl: string;
  isHome: boolean;
  isSolid?: boolean;
  logo: { src: string; width: number; height: number } | null;
  items: MenuItem[];
  phone?: { label: string; href: string; iconSvg: string } | null;
  quote?: { id: string; label: string } | null;
}>();

const scrolled = ref(false);
const menuOpen = ref(false);
const openSubmenu = ref<number | null>(null);

const onScroll = () => {
  scrolled.value = window.scrollY > 10;
};

const toggleSubmenu = (id: number) => {
  openSubmenu.value = openSubmenu.value === id ? null : id;
};

const closeAll = () => {
  menuOpen.value = false;
  openSubmenu.value = null;
};

const onKeydown = (event: KeyboardEvent) => {
  if (event.key === 'Escape') closeAll();
};

// Close an open submenu when focus leaves its item.
const onItemFocusout = (event: FocusEvent, id: number) => {
  const item = event.currentTarget as HTMLElement;
  if (openSubmenu.value === id && !item.contains(event.relatedTarget as Node | null)) {
    openSubmenu.value = null;
  }
};

// Submenus open on click, so close the open one when clicking anywhere outside it.
const onDocumentClick = (event: MouseEvent) => {
  const target = event.target as Element | null;
  // Clicks inside a parent item are handled by its own toggle (its class may not have updated yet).
  if (openSubmenu.value !== null && !target?.closest('.site-nav__item.has-children')) {
    openSubmenu.value = null;
  }
};

onMounted(() => {
  onScroll();
  document.addEventListener('click', onDocumentClick);
  window.addEventListener('scroll', onScroll, { passive: true });
  document.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => {
  window.removeEventListener('scroll', onScroll);
  document.removeEventListener('keydown', onKeydown);
  document.removeEventListener('click', onDocumentClick);
});

const linkAttrs = (item: MenuItem) => ({
  href: item.url,
  'aria-current': item.current ? ('page' as const) : undefined,
  target: item.target === '_blank' ? '_blank' : undefined,
  rel: item.target === '_blank' ? 'noopener noreferrer' : undefined,
});
</script>

<template>
  <div
    class="site-header"
    :class="{ 'is-scrolled': scrolled, 'is-menu-open': menuOpen, 'is-solid': props.isSolid }"
  >
    <div class="site-header__inner">
      <a
        class="site-header__brand"
        :href="props.homeUrl"
        rel="home"
        :aria-current="props.isHome ? 'page' : undefined"
      >
        <img
          v-if="logo"
          class="site-header__logo"
          :src="logo.src"
          :width="logo.width"
          :height="logo.height"
          :alt="siteName"
        />
        <span v-else class="site-header__name">{{ siteName }}</span>
      </a>

      <template v-if="items.length">
        <button
          class="site-header__toggle"
          type="button"
          aria-controls="site-nav"
          :aria-expanded="menuOpen"
          @click="menuOpen = !menuOpen"
        >
          <span class="sr-only">{{ menuOpen ? 'Close menu' : 'Open menu' }}</span>
          <span class="site-header__toggle-bars" aria-hidden="true" />
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Main">
          <ul class="site-nav__list">
            <li
              v-for="item in items"
              :key="item.id"
              class="site-nav__item"
              :class="{ 'has-children': item.children.length, 'is-open': openSubmenu === item.id }"
              @focusout="onItemFocusout($event, item.id)"
            >
              <!-- Parent items only open their submenu; they are not links. -->
              <template v-if="item.children.length">
                <button
                  class="site-nav__link site-nav__sub-toggle"
                  type="button"
                  :aria-expanded="openSubmenu === item.id"
                  :aria-controls="`site-nav-sub-${item.id}`"
                  @click="toggleSubmenu(item.id)"
                >
                  {{ item.title }}
                  <span class="site-nav__plus" aria-hidden="true">+</span>
                </button>
                <ul :id="`site-nav-sub-${item.id}`" class="site-nav__submenu">
                  <li v-for="child in item.children" :key="child.id" class="site-nav__subitem">
                    <a class="site-nav__sublink" v-bind="linkAttrs(child)" @click="closeAll">{{
                      child.title
                    }}</a>
                  </li>
                </ul>
              </template>
              <a v-else class="site-nav__link" v-bind="linkAttrs(item)" @click="closeAll">{{
                item.title
              }}</a>
            </li>
          </ul>

          <div v-if="phone || quote" class="site-nav__actions">
            <a v-if="phone" class="site-nav__call" :href="phone.href">
              <!-- eslint-disable-next-line vue/no-v-html -- theme constant SVG from inc/Core/Icons.php -->
              <span class="site-nav__call-icon" v-html="phone.iconSvg" />
              <span class="sr-only">Call: {{ phone.label }}</span>
              <span class="site-nav__tooltip" aria-hidden="true">Call: {{ phone.label }}</span>
            </a>

            <div v-if="quote" class="site-nav__quote">
              <button
                class="btn btn--primary btn--sm"
                type="button"
                :commandfor="quote.id"
                command="show-modal"
                aria-haspopup="dialog"
                :aria-controls="quote.id"
                :data-drawer-open="quote.id"
                @click="closeAll"
              >
                <span class="btn__label">{{ quote.label }}</span>
              </button>
            </div>
          </div>
        </nav>
      </template>
    </div>
  </div>
  <div v-if="props.isSolid" class="site-header-spacer" aria-hidden="true" />
</template>
