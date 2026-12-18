export type ButtonVariant = 'primary' | 'secondary' | 'outline';
export type ButtonSize = 'sm' | 'md' | 'lg';

/** Matches Starter\Core\Button::link() in PHP, plus the chosen style. */
export interface ButtonLink {
  url: string;
  title: string;
  /** '_blank' or '' */
  target?: string;
  variant?: ButtonVariant;
}
