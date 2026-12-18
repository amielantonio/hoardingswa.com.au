<script setup lang="ts">
import { ref } from 'vue';

// Rendered by blocks/faq/render.php, which also outputs the same markup as a fallback.
// The island is .faq__accordion. WAI-ARIA accordion pattern:
//   heading > button[aria-expanded][aria-controls]  +  panel[role=region][aria-labelledby]
// Keyboard: Enter / Space toggle (native button); Up / Down / Home / End move between questions.
// Closed panels are hidden="until-found": find-in-page opens them (beforematch).
// With schema on, the items carry schema.org Question / Answer microdata; the FAQPage
// itemscope is on the <section> in PHP.
// answer is sanitised with wp_kses_post in PHP.
// Styles: src/styles/blocks/_faq.scss

interface FaqItem {
  question: string;
  answer: string;
}

const props = withDefaults(
  defineProps<{
    baseId: string;
    questions: FaqItem[];
    openIndexes?: number[];
    allowMultiple?: boolean;
    schema?: boolean;
    regionRole?: boolean;
  }>(),
  {
    openIndexes: () => [0],
    allowMultiple: false,
    schema: true,
    regionRole: true,
  },
);

const open = ref<Set<number>>(new Set(props.openIndexes));
const triggers = ref<HTMLButtonElement[]>([]);

const isOpen = (i: number): boolean => open.value.has(i);

const setOpen = (i: number, value: boolean): void => {
  const next = new Set(props.allowMultiple ? open.value : []);
  if (value) {
    next.add(i);
  } else {
    next.delete(i);
  }
  open.value = next;
};

const toggle = (i: number): void => setOpen(i, !isOpen(i));

const onKeydown = (event: KeyboardEvent, i: number): void => {
  const last = props.questions.length - 1;
  const targets: Record<string, number> = {
    ArrowDown: i === last ? 0 : i + 1,
    ArrowUp: i === 0 ? last : i - 1,
    Home: 0,
    End: last,
  };
  const target = targets[event.key];
  if (target === undefined) {
    return;
  }
  event.preventDefault();
  triggers.value[target]?.focus();
};

const buttonId = (i: number): string => `${props.baseId}-q-${i + 1}`;
const panelId = (i: number): string => `${props.baseId}-a-${i + 1}`;
</script>

<template>
  <div
    v-for="(item, i) in questions"
    :key="i"
    class="faq__item"
    :class="{ 'is-open': isOpen(i) }"
    :itemscope="schema || undefined"
    :itemprop="schema ? 'mainEntity' : undefined"
    :itemtype="schema ? 'https://schema.org/Question' : undefined"
  >
    <h3 class="faq__question">
      <button
        :id="buttonId(i)"
        ref="triggers"
        type="button"
        class="faq__trigger"
        :aria-expanded="isOpen(i) ? 'true' : 'false'"
        :aria-controls="panelId(i)"
        @click="toggle(i)"
        @keydown="onKeydown($event, i)"
      >
        <span class="faq__question-text" :itemprop="schema ? 'name' : undefined">{{
          item.question
        }}</span>
        <span class="faq__chevron" aria-hidden="true"></span>
      </button>
    </h3>
    <div
      :id="panelId(i)"
      class="faq__panel"
      :role="regionRole ? 'region' : undefined"
      :aria-labelledby="buttonId(i)"
      :hidden="isOpen(i) ? undefined : 'until-found'"
      :itemscope="schema || undefined"
      :itemprop="schema ? 'acceptedAnswer' : undefined"
      :itemtype="schema ? 'https://schema.org/Answer' : undefined"
      @beforematch="setOpen(i, true)"
    >
      <!-- eslint-disable-next-line vue/no-v-html -- sanitised with wp_kses_post in render.php -->
      <div class="faq__answer" :itemprop="schema ? 'text' : undefined" v-html="item.answer" />
    </div>
  </div>
</template>
