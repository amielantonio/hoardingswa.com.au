<script setup lang="ts">
// Rendered by blocks/certificates/render.php, which also outputs the same markup as a fallback.
// iconSvg is theme constant markup from inc/Core/Icons.php; iconUrl is a custom uploaded icon.
// Styles: src/styles/blocks/_certificates.scss

interface Certificate {
  title: string;
  text: string;
  iconSvg: string;
  iconUrl: string;
}

withDefaults(defineProps<{ certificates: Certificate[]; columns?: 2 | 3 | 4 }>(), {
  columns: 4,
});

// Complete class names only: never build them by concatenation.
const columnClasses: Record<2 | 3 | 4, string> = {
  2: 'certificates__list--cols-2',
  3: 'certificates__list--cols-3',
  4: 'certificates__list--cols-4',
};
</script>

<template>
  <ul class="certificates__list" :class="columnClasses[columns] ?? columnClasses[4]">
    <li v-for="(certificate, i) in certificates" :key="i" class="certificates__item">
      <span class="certificates__icon">
        <img
          v-if="certificate.iconUrl"
          :src="certificate.iconUrl"
          alt=""
          width="24"
          height="24"
          loading="lazy"
          decoding="async"
        />
        <!-- eslint-disable-next-line vue/no-v-html -- theme constant SVG from inc/Core/Icons.php -->
        <span v-else class="certificates__icon-svg" v-html="certificate.iconSvg" />
      </span>
      <div class="certificates__body">
        <h3 class="certificates__title">{{ certificate.title }}</h3>
        <p v-if="certificate.text" class="certificates__text">{{ certificate.text }}</p>
      </div>
    </li>
  </ul>
</template>
