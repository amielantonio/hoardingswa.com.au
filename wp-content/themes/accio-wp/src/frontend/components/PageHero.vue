<script setup lang="ts">
// Rendered by blocks/page-hero/render.php, which also outputs the same markup as a fallback.
// Background and spacing live in src/styles/blocks/_page-hero.scss.
withDefaults(
  defineProps<{
    sectionTitle: string;
    sectionEyebrow?: string;
    sectionDescription?: string;
  }>(),
  { sectionEyebrow: '', sectionDescription: '' },
);
</script>

<template>
  <div class="page-hero__content">
    <p v-if="sectionEyebrow" class="page-hero__eyebrow">{{ sectionEyebrow }}</p>
    <hr v-else class="page-hero__rule" />

    <div class="page-hero__row">
      <h1 class="page-hero__title">{{ sectionTitle }}</h1>

      <p v-if="sectionDescription" class="page-hero__description">{{ sectionDescription }}</p>
    </div>
  </div>
</template>
