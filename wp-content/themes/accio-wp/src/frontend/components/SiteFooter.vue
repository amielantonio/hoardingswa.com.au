<script setup lang="ts">
// Rendered by blocks/site-footer/render.php, which also outputs the same markup as a fallback.
// The island is .site-footer__content; the wordmark and copyright bar stay in PHP.
// itemprop values are schema.org Organization properties (the itemscope is on .site-footer).
// iconSvg is theme constant markup from inc/Core/Icons.php.
// Styles: src/styles/blocks/_site-footer.scss

interface FooterMenuItem {
  id: number;
  title: string;
  url: string;
  target: string;
  current: boolean;
}

interface FooterContact {
  label: string;
  /** tel:, mailto: or a map link; '' shows plain text. */
  href: string;
  itemprop: 'telephone' | 'email' | 'address';
  iconSvg: string;
  external: boolean;
}

withDefaults(
  defineProps<{
    sectionTitle?: string;
    sectionSubtitle?: string;
    items?: FooterMenuItem[];
    contacts?: FooterContact[];
  }>(),
  {
    sectionTitle: '',
    sectionSubtitle: '',
    items: () => [],
    contacts: () => [],
  },
);
</script>

<template>
  <h2 v-if="sectionTitle" class="site-footer__title">{{ sectionTitle }}</h2>
  <p v-if="sectionSubtitle" class="site-footer__description">{{ sectionSubtitle }}</p>

  <nav v-if="items.length" class="site-footer__nav" aria-label="Footer">
    <ul class="site-footer__menu">
      <li v-for="item in items" :key="item.id" class="site-footer__menu-item">
        <a
          class="site-footer__menu-link"
          :href="item.url"
          :aria-current="item.current ? 'page' : undefined"
          :target="item.target === '_blank' ? '_blank' : undefined"
          :rel="item.target === '_blank' ? 'noopener noreferrer' : undefined"
          >{{ item.title }}</a
        >
      </li>
    </ul>
  </nav>

  <address v-if="contacts.length" class="site-footer__contact">
    <ul class="site-footer__contact-list">
      <li v-for="contact in contacts" :key="contact.itemprop" class="site-footer__contact-item">
        <component
          :is="contact.href ? 'a' : 'span'"
          class="site-footer__contact-link"
          :href="contact.href || undefined"
          :target="contact.href && contact.external ? '_blank' : undefined"
          :rel="contact.href && contact.external ? 'noopener noreferrer' : undefined"
        >
          <!-- eslint-disable-next-line vue/no-v-html -- theme constant SVG from inc/Core/Icons.php -->
          <span class="site-footer__contact-icon" v-html="contact.iconSvg" />
          <span class="site-footer__contact-text" :itemprop="contact.itemprop">{{
            contact.label
          }}</span>
        </component>
      </li>
    </ul>
  </address>
</template>
