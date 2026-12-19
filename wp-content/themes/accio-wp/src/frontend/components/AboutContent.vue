<script setup lang="ts">
import CtaButton from './CtaButton.vue';
import type { ButtonKind, ButtonLink, ButtonLinkColor } from '@/frontend/types';

// Rendered by blocks/about-content/render.php, which also outputs the same markup as a fallback.
// The island is .about-content__island; the eyebrow and statement stay in PHP.
// content is sanitised with wp_kses_post in PHP.
// Styles: src/styles/blocks/_about-content.scss

interface RowButton extends ButtonLink {
  kind: ButtonKind;
  color: ButtonLinkColor;
}

interface ContentRow {
  number: string;
  heading: string;
  content: string;
  button: RowButton | null;
}

withDefaults(defineProps<{ rows: ContentRow[]; headingLevel?: 2 | 3 }>(), {
  headingLevel: 3,
});
</script>

<template>
  <ol class="about-content__rows">
    <li v-for="row in rows" :key="row.number" class="about-content__row">
      <span class="about-content__number" aria-hidden="true">{{ row.number }}</span>
      <div class="about-content__body">
        <component :is="headingLevel === 2 ? 'h2' : 'h3'" class="about-content__heading">{{
          row.heading
        }}</component>

        <!-- eslint-disable-next-line vue/no-v-html -- sanitised with wp_kses_post in render.php -->
        <div v-if="row.content" class="about-content__text" v-html="row.content" />

        <div v-if="row.button" class="about-content__actions">
          <CtaButton v-bind="row.button" />
        </div>
      </div>
    </li>
  </ol>
</template>
