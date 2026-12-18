<script setup lang="ts">
import { ref } from 'vue';

interface Item {
  question: string;
  /** HTML, sanitised with wp_kses_post() in PHP. */
  answer: string;
}

defineProps<{ items: Item[] }>();

const open = ref<number | null>(0);
const toggle = (i: number) => {
  open.value = open.value === i ? null : i;
};
</script>

<template>
  <div class="divide-y divide-muted/20 rounded-lg border border-muted/20">
    <div v-for="(item, i) in items" :key="i">
      <h3 class="m-0">
        <button
          type="button"
          class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium"
          :aria-expanded="open === i"
          :aria-controls="`faq-panel-${i}`"
          @click="toggle(i)"
        >
          <span>{{ item.question }}</span>
          <span aria-hidden="true" class="transition-transform" :class="{ 'rotate-45': open === i }"
            >+</span
          >
        </button>
      </h3>
      <div v-show="open === i" :id="`faq-panel-${i}`" class="px-5 pb-4" v-html="item.answer" />
    </div>
  </div>
</template>
