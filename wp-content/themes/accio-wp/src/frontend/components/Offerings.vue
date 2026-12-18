<script setup lang="ts">
// Rendered by blocks/offerings/render.php, which also outputs the same markup as a fallback.
// Styles: src/styles/blocks/_offerings.scss

interface Offering {
  title: string;
  text: string;
  link: { url: string; title: string; target: string } | null;
}

defineProps<{ offerings: Offering[] }>();
</script>

<template>
  <ul class="offerings-list">
    <li v-for="(offering, i) in offerings" :key="i" class="offerings-item">
      <h3 class="offerings-item__title">{{ offering.title }}</h3>
      <p v-if="offering.text" class="offerings-item__text">{{ offering.text }}</p>
      <a
        v-if="offering.link"
        class="offerings-link"
        :href="offering.link.url"
        :target="offering.link.target === '_blank' ? '_blank' : undefined"
        :rel="offering.link.target === '_blank' ? 'noopener noreferrer' : undefined"
      >
        <span>{{ offering.link.title }}</span>
        <span class="offerings-link-arrow" aria-hidden="true"><span></span></span>
      </a>
    </li>
  </ul>
</template>
