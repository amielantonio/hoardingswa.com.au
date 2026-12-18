/** Button types. Keep in step with inc/Core/Button.php. */
export type ButtonKind = 'button' | 'link-arrow' | 'button-arrow';
export type ButtonVariant =
  'primary' | 'outline-primary' | 'outline-light' | 'outline-dark' | 'dark';
export type ButtonSize = 'sm' | 'md' | 'lg';
export type ButtonLinkColor = 'inherit' | 'dark' | 'light' | 'muted';

/** Matches Starter\Core\Button::link() in PHP, plus the chosen style. */
export interface ButtonLink {
  url: string;
  title: string;
  /** '_blank' or '' */
  target?: string;
  variant?: ButtonVariant;
}
