<script setup lang="ts">
import CtaButton from './CtaButton.vue';
import type { ButtonLink } from '@/frontend/types';

// Rendered by blocks/home-hero/render.php, which also outputs the same markup as a fallback.
// Layout and background styles live in src/styles/blocks/_home-hero.scss.
withDefaults(
  defineProps<{
    sectionTitle: string;
    sectionSubtitle?: string;
    buttons?: ButtonLink[];
  }>(),
  { sectionSubtitle: '', buttons: () => [] },
);
</script>

<template>
  <div class="home-hero__content">
    <h1 class="home-hero__title">{{ sectionTitle }}</h1>

    <p v-if="sectionSubtitle" class="home-hero__subtitle">{{ sectionSubtitle }}</p>

    <div v-if="buttons.length" class="home-hero__actions">
      <CtaButton
        v-for="(button, i) in buttons"
        :key="i"
        v-bind="button"
        kind="link-arrow"
        color="light"
        size="lg"
      />
    </div>
  </div>
</template>
