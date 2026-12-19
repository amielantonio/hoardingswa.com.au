<script setup lang="ts">
// Left column of blocks/contact/render.php, which also outputs the same markup as a fallback.
// The form panel stays in PHP (shortcode HTML). iconSvg is theme constant markup from
// inc/Core/Icons.php. Styles: src/styles/blocks/_contact.scss

interface ContactItem {
  label: string;
  value: string;
  /** tel:, mailto: or a map link; '' shows plain text. */
  href: string;
  iconSvg: string;
  highlight: boolean;
  external: boolean;
}

withDefaults(
  defineProps<{
    sectionTitle: string;
    sectionEyebrow?: string;
    sectionDescription?: string;
    sectionClosing?: string;
    contacts?: ContactItem[];
  }>(),
  {
    sectionEyebrow: '',
    sectionDescription: '',
    sectionClosing: '',
    contacts: () => [],
  },
);
</script>

<template>
  <p v-if="sectionEyebrow" class="contact__eyebrow">{{ sectionEyebrow }}</p>

  <h2 class="contact__title">{{ sectionTitle }}</h2>

  <p v-if="sectionDescription" class="contact__description">{{ sectionDescription }}</p>

  <ul v-if="contacts.length" class="contact__list">
    <li v-for="contact in contacts" :key="contact.label" class="contact__item">
      <!-- eslint-disable-next-line vue/no-v-html -- theme constant SVG from inc/Core/Icons.php -->
      <span class="contact__icon" aria-hidden="true" v-html="contact.iconSvg" />
      <span class="contact__label">{{ contact.label }}</span>
      <a
        v-if="contact.href"
        :class="['contact__value', { 'contact__value--highlight': contact.highlight }]"
        :href="contact.href"
        :target="contact.external ? '_blank' : undefined"
        :rel="contact.external ? 'noopener noreferrer' : undefined"
        >{{ contact.value }}</a
      >
      <span v-else class="contact__value">{{ contact.value }}</span>
    </li>
  </ul>

  <p v-if="sectionClosing" class="contact__closing">{{ sectionClosing }}</p>
</template>
