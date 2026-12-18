<script setup lang="ts">
// Rendered by blocks/page-hero/render.php, which also outputs the same markup as a fallback.
// Background and spacing live in src/styles/blocks/_page-hero.scss.
withDefaults(
  defineProps<{
    sectionTitle: string;
    sectionSubtitle?: string;
    /** HTML, sanitised with wp_kses_post() in PHP. */
    sectionContent?: string;
  }>(),
  { sectionSubtitle: '', sectionContent: '' },
);
</script>

<template>
  <div class="page-hero__content">
    <h1 class="page-hero__title">{{ sectionTitle }}</h1>

    <p v-if="sectionSubtitle" class="page-hero__subtitle">{{ sectionSubtitle }}</p>

    <div v-if="sectionContent" class="page-hero__body" v-html="sectionContent" />
  </div>
</template>
