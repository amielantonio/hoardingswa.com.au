<script setup lang="ts">
import CtaButton from './CtaButton.vue';
import type { ButtonLink, ButtonVariant } from '@/frontend/types';

// Rendered by blocks/editorial-split/render.php, which also outputs the same markup as a fallback.
// The island is .editorial-split__content; the eyebrow stays in PHP.
// sectionDescription and supportingItems are already sanitised with wp_kses_post in PHP.
// Styles: src/styles/blocks/_editorial-split.scss

withDefaults(
  defineProps<{
    sectionTitle: string;
    sectionDescription?: string;
    link?: ButtonLink | null;
    buttonVariant?: ButtonVariant;
    supportingItems?: string[];
    supportingColumns?: 1 | 2;
  }>(),
  {
    sectionDescription: '',
    link: null,
    buttonVariant: 'dark',
    supportingItems: () => [],
    supportingColumns: 2,
  },
);

// Complete class names only: never build them by concatenation.
const columnClasses: Record<1 | 2, string> = {
  1: 'editorial-split__supporting--cols-1',
  2: 'editorial-split__supporting--cols-2',
};
</script>

<template>
  <h2 class="editorial-split__heading">{{ sectionTitle }}</h2>

  <!-- eslint-disable-next-line vue/no-v-html -- sanitised with wp_kses_post in render.php -->
  <div v-if="sectionDescription" class="editorial-split__description" v-html="sectionDescription" />

  <div v-if="link" class="editorial-split__actions">
    <CtaButton v-bind="link" kind="button" :variant="buttonVariant" size="sm" />
  </div>

  <div
    v-if="supportingItems.length"
    class="editorial-split__supporting"
    :class="columnClasses[supportingColumns] ?? columnClasses[2]"
  >
    <!-- eslint-disable-next-line vue/no-v-html -- sanitised with wp_kses_post in render.php -->
    <div
      v-for="(item, i) in supportingItems"
      :key="i"
      class="editorial-split__supporting-item"
      v-html="item"
    />
  </div>
</template>
