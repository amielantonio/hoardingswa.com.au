/**
 * Drawers are native modal <dialog> elements (e.g. the quote drawer in
 * blocks/site-header/render.php). Buttons open and close them with the HTML command
 * attributes, which need no JavaScript:
 *
 *   <button commandfor="quote-drawer" command="show-modal" data-drawer-open="quote-drawer">
 *   <button commandfor="quote-drawer" command="close" data-drawer-close>
 *
 * and <dialog closedby="any"> closes on Esc or a click on the backdrop.
 * This covers browsers that do not support those attributes yet. It listens on the
 * document, so buttons rendered later by Vue islands work too.
 */

const supportsCommands = 'command' in HTMLButtonElement.prototype;
const supportsClosedBy = 'closedBy' in HTMLDialogElement.prototype;

export function initDrawers(): void {
  document.addEventListener('click', (event) => {
    const target = event.target as Element | null;

    if (!supportsCommands) {
      const opener = target?.closest<HTMLElement>('[data-drawer-open]');
      const dialog = opener ? document.getElementById(opener.dataset.drawerOpen ?? '') : null;
      if (dialog instanceof HTMLDialogElement && !dialog.open) {
        dialog.showModal();
        return;
      }

      const closer = target?.closest('[data-drawer-close]');
      closer?.closest('dialog')?.close();
    }

    // Light dismiss: a click on the backdrop lands on the <dialog> itself.
    if (!supportsClosedBy && target instanceof HTMLDialogElement && target.open) {
      const box = target.getBoundingClientRect();
      const { clientX: x, clientY: y } = event as MouseEvent;
      if (x < box.left || x > box.right || y < box.top || y > box.bottom) {
        target.close();
      }
    }
  });
}
