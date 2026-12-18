<script setup lang="ts">
import CtaButton from './CtaButton.vue';
import type { ButtonLink, ButtonVariant } from '@/frontend/types';

// Rendered by blocks/call-to-action/render.php, which also outputs the same markup as a fallback.
// The island is .call-to-action__island (display: contents), so these children sit
// straight on the section's flex row. Background and font colour classes stay in PHP.
// Styles: src/styles/blocks/_call-to-action.scss

withDefaults(
  defineProps<{
    sectionTitle: string;
    sectionSubtitle?: string;
    link?: ButtonLink | null;
    buttonVariant?: ButtonVariant;
  }>(),
  {
    sectionSubtitle: '',
    link: null,
    buttonVariant: 'dark',
  },
);
</script>

<template>
  <div class="call-to-action__text">
    <h2 class="call-to-action__title">{{ sectionTitle }}</h2>
    <p v-if="sectionSubtitle" class="call-to-action__subtitle">{{ sectionSubtitle }}</p>
  </div>

  <div v-if="link" class="call-to-action__actions">
    <CtaButton v-bind="link" kind="button-arrow" :variant="buttonVariant" size="md" />
  </div>
</template>
