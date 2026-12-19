<script setup lang="ts">
import CtaButton from './CtaButton.vue';
import type { ButtonLink } from '@/frontend/types';

// Rendered by blocks/home-hero/render.php, which also outputs the same markup as a fallback.
// Layout and background styles live in src/styles/blocks/_home-hero.scss.
interface HeroImage {
  src: string;
  srcset: string;
  sizes: string;
  width: number;
  height: number;
  alt: string;
}

withDefaults(
  defineProps<{
    heroImage?: HeroImage | null;
    sectionTitle: string;
    sectionSubtitle?: string;
    buttons?: ButtonLink[];
  }>(),
  { heroImage: null, sectionSubtitle: '', buttons: () => [] },
);
</script>

<template>
  <div class="home-hero__content">
    <img
      v-if="heroImage"
      class="home-hero__logo"
      :src="heroImage.src"
      :srcset="heroImage.srcset || undefined"
      :sizes="heroImage.srcset ? heroImage.sizes : undefined"
      :width="heroImage.width"
      :height="heroImage.height"
      :alt="heroImage.alt"
      loading="eager"
      decoding="async"
    />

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
