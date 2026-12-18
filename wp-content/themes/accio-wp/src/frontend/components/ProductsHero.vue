<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import type { ButtonKind, ButtonVariant } from '@/frontend/types';

// Text column of blocks/products-hero/render.php, which also outputs the same markup as a
// fallback (the "buy" dropdown falls back to <details>). Styles: _products-hero.scss.

type ActionType = 'quote' | 'hire' | 'buy';

interface Action {
  type: ActionType;
  title: string;
  kind: ButtonKind;
  variant: ButtonVariant;
  /** From Starter\Core\Button::classes(). */
  classes: string;
}

interface BuyOption {
  title: string;
  /** tel: or mailto: link. */
  url: string;
  /** Theme icon markup (Starter\Core\Icons), safe for v-html. */
  iconSvg: string;
}

interface Labels {
  /** Title above "Request a Quote". */
  quote: string;
  /** Tooltip text explaining Supply & Install. */
  tip: string;
  /** Accessible name of the tooltip's info button. */
  tipButton: string;
  /** Divider between the quote button and the Hire / Buy group. */
  or: string;
  /** Accessible name of the Hire / Buy group. */
  others: string;
}

/** Detail of the `starter:product-enquiry` event, for the enquiry form to listen to. */
export interface ProductEnquiryDetail {
  type: Exclude<ActionType, 'buy'>;
  productId: number;
  productTitle: string;
}

const props = withDefaults(
  defineProps<{
    productId: number;
    sectionTitle: string;
    sectionEyebrow?: string;
    /** HTML, sanitised with wp_kses_post() in PHP. */
    sectionContent?: string;
    actions?: Action[];
    buyOptions?: BuyOption[];
    chevronSvg?: string;
    infoSvg?: string;
    labels?: Labels;
  }>(),
  {
    sectionEyebrow: '',
    sectionContent: '',
    actions: () => [],
    buyOptions: () => [],
    chevronSvg: '',
    infoSvg: '',
    labels: () => ({
      quote: 'Supply & Install',
      tip: '',
      tipButton: 'What is Supply & Install?',
      or: 'or',
      others: 'Other options',
    }),
  },
);

// "Request a Quote" on its own; Hire and Buy joined below it.
const quoteAction = computed(() => props.actions.find((action) => action.type === 'quote'));
const otherActions = computed(() => props.actions.filter((action) => action.type !== 'quote'));
const tipId = `products-hero-tip-${props.productId}`;

// Tooltip also opens on tap (touch has no hover, and iOS doesn't focus buttons on tap).
const tipOpen = ref(false);

// Quote and Hire: no form yet. Announce the click so the enquiry form can open itself later.
const enquire = (type: ProductEnquiryDetail['type']) => {
  window.dispatchEvent(
    new CustomEvent<ProductEnquiryDetail>('starter:product-enquiry', {
      detail: { type, productId: props.productId, productTitle: props.sectionTitle },
    }),
  );
};

// "Planning to Buy Instead?" dropdown.
const buyOpen = ref(false);
const menuId = `products-hero-buy-${props.productId}`;

const closeOnOutside = (event: Event) => {
  const target = event.target as Element | null;
  if (buyOpen.value && !target?.closest?.(`#${menuId}-wrap`)) {
    buyOpen.value = false;
  }
  if (tipOpen.value && !target?.closest?.('.products-hero__tip')) {
    tipOpen.value = false;
  }
};
const closeOnEscape = (event: KeyboardEvent) => {
  if (event.key === 'Escape') {
    tipOpen.value = false;
  }
  if (buyOpen.value && event.key === 'Escape') {
    buyOpen.value = false;
    document.querySelector<HTMLButtonElement>(`[aria-controls="${menuId}"]`)?.focus();
  }
};

onMounted(() => {
  document.addEventListener('click', closeOnOutside);
  document.addEventListener('keydown', closeOnEscape);
});
onBeforeUnmount(() => {
  document.removeEventListener('click', closeOnOutside);
  document.removeEventListener('keydown', closeOnEscape);
});
</script>

<template>
  <div class="products-hero__content">
    <p v-if="sectionEyebrow" class="products-hero__eyebrow">{{ sectionEyebrow }}</p>

    <h1 class="products-hero__title">{{ sectionTitle }}</h1>

    <div v-if="sectionContent" class="products-hero__body" v-html="sectionContent" />

    <div v-if="actions.length" class="products-hero__actions">
      <div v-if="quoteAction" class="products-hero__quote">
        <p class="products-hero__action-label">
          {{ labels.quote }}
          <span v-if="labels.tip" class="products-hero__tip" :class="{ 'is-open': tipOpen }">
            <button
              type="button"
              class="products-hero__tip-toggle"
              :aria-describedby="tipId"
              :aria-label="labels.tipButton"
              :aria-expanded="tipOpen"
              @click="tipOpen = !tipOpen"
              v-html="infoSvg"
            />
            <span :id="tipId" class="products-hero__tip-text" role="tooltip">{{ labels.tip }}</span>
          </span>
        </p>
        <button
          type="button"
          :class="quoteAction.classes"
          data-product-action="quote"
          @click="enquire('quote')"
        >
          <span class="btn__label">{{ quoteAction.title }}</span>
          <span class="btn-arrow" aria-hidden="true"><span></span></span>
        </button>
      </div>

      <p v-if="quoteAction && otherActions.length" class="products-hero__or">
        <span>{{ labels.or }}</span>
      </p>

      <div
        v-if="otherActions.length"
        class="products-hero__group"
        role="group"
        :aria-label="labels.others"
      >
        <template v-for="action in otherActions" :key="action.type">
          <div
            v-if="action.type === 'buy'"
            :id="`${menuId}-wrap`"
            class="products-hero__buy"
            :class="{ 'is-open': buyOpen }"
          >
            <button
              type="button"
              :class="action.classes"
              aria-haspopup="true"
              :aria-expanded="buyOpen"
              :aria-controls="menuId"
              @click="buyOpen = !buyOpen"
            >
              <span class="btn__label">{{ action.title }}</span>
              <span class="products-hero__chevron" v-html="chevronSvg" />
            </button>
            <ul v-show="buyOpen" :id="menuId" class="products-hero__menu">
              <li v-for="option in buyOptions" :key="option.url">
                <a :href="option.url" @click="buyOpen = false">
                  <span v-html="option.iconSvg" />
                  {{ option.title }}
                </a>
              </li>
            </ul>
          </div>

          <button
            v-else
            type="button"
            :class="action.classes"
            :data-product-action="action.type"
            @click="enquire('hire')"
          >
            <span class="btn__label">{{ action.title }}</span>
          </button>
        </template>
      </div>
    </div>
  </div>
</template>
