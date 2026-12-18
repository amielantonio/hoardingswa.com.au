<script setup lang="ts">
import { computed } from 'vue';
import type {
  ButtonKind,
  ButtonLink,
  ButtonLinkColor,
  ButtonSize,
  ButtonVariant,
} from '@/frontend/types';

// Same markup and class lookups as Starter\Core\Button::render() (inc/Core/Button.php).
// Styles: src/styles/blocks/_button.scss
//   kind="button"       Regular button
//   kind="link-arrow"   Link with arrow
//   kind="button-arrow" Button with arrow

const kinds: Record<ButtonKind, string> = {
  button: 'btn',
  'link-arrow': 'btn-link',
  'button-arrow': 'btn btn--arrow',
};

const variants: Record<ButtonVariant, string> = {
  primary: 'btn--primary',
  'outline-primary': 'btn--outline-primary',
  'outline-light': 'btn--outline-light',
  'outline-dark': 'btn--outline-dark',
  dark: 'btn--dark',
};

const sizes: Record<ButtonSize, string> = {
  sm: 'btn--sm',
  md: 'btn--md',
  lg: 'btn--lg',
};

const linkSizes: Record<ButtonSize, string> = {
  sm: 'btn-link--sm',
  md: 'btn-link--md',
  lg: 'btn-link--lg',
};

const linkColors: Record<ButtonLinkColor, string> = {
  inherit: '',
  dark: 'btn-link--dark',
  light: 'btn-link--light',
  muted: 'btn-link--muted',
};

// Values saved by the old styles.
const legacyVariants: Record<string, ButtonVariant> = {
  secondary: 'dark',
  outline: 'outline-light',
};

const props = withDefaults(
  defineProps<
    ButtonLink & {
      kind?: ButtonKind;
      size?: ButtonSize;
      color?: ButtonLinkColor;
      fullWidth?: boolean;
    }
  >(),
  {
    target: '',
    variant: 'primary',
    kind: 'button',
    size: 'md',
    color: 'inherit',
    fullWidth: false,
  },
);

const kind = computed<ButtonKind>(() => (props.kind in kinds ? props.kind : 'button'));

const classes = computed(() => {
  const size = props.size in sizes ? props.size : 'md';

  if (kind.value === 'link-arrow') {
    return [kinds['link-arrow'], linkSizes[size], linkColors[props.color] ?? ''];
  }

  const variant =
    legacyVariants[props.variant] ?? (props.variant in variants ? props.variant : 'primary');
  return [kinds[kind.value], variants[variant], sizes[size], { 'btn--full': props.fullWidth }];
});
</script>

<template>
  <a
    :class="classes"
    :href="url"
    :target="target === '_blank' ? '_blank' : undefined"
    :rel="target === '_blank' ? 'noopener noreferrer' : undefined"
  >
    <span class="btn__label">{{ title }}</span>
    <span v-if="kind !== 'button'" class="btn-arrow" aria-hidden="true"><span></span></span>
  </a>
</template>
