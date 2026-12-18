<script setup lang="ts">
import { computed } from 'vue';
import type { ButtonLink, ButtonSize, ButtonVariant } from '@/frontend/types';

// Keep these class lists in step with inc/Core/Button.php (used by the PHP fallbacks).
const base =
  'inline-flex items-center justify-center gap-2 rounded-md font-medium no-underline transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';

const variants: Record<ButtonVariant, string> = {
  primary: 'bg-primary text-surface hover:bg-ink',
  secondary: 'bg-ink text-surface hover:bg-primary',
  outline:
    'border-2 border-current text-inherit hover:border-primary hover:bg-primary hover:text-surface',
};

const sizes: Record<ButtonSize, string> = {
  sm: 'px-4 py-2 text-sm',
  md: 'px-6 py-3 text-base',
  lg: 'px-8 py-4 text-lg',
};

const props = withDefaults(defineProps<ButtonLink & { size?: ButtonSize; fullWidth?: boolean }>(), {
  target: '',
  variant: 'primary',
  size: 'md',
  fullWidth: false,
});

const classes = computed(() => [
  base,
  variants[props.variant] ?? variants.primary,
  sizes[props.size] ?? sizes.md,
  { 'w-full': props.fullWidth },
]);
</script>

<template>
  <a
    :class="classes"
    :href="url"
    :target="target === '_blank' ? '_blank' : undefined"
    :rel="target === '_blank' ? 'noopener noreferrer' : undefined"
    >{{ title }}</a
  >
</template>
