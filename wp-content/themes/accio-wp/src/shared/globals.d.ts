export {};

declare global {
  interface Window {
    /** Set in inc/Frontend/Assets.php */
    starterTheme?: {
      restUrl: string;
      homeUrl: string;
    };
  }
}
