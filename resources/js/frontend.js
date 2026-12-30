import '@fontsource-variable/fraunces/index.css';
import '@fontsource/be-vietnam-pro/400.css';
import '@fontsource/be-vietnam-pro/500.css';
import '@fontsource/be-vietnam-pro/600.css';
import '../css/frontend.css';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const focusableSelector = [
    'a[href]',
    'area[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    'iframe',
    'summary',
    '[tabindex]:not([tabindex="-1"])',
    '[contenteditable="true"]',
].join(',');

/**
 * Focus management for the modal drawers: move focus into the dialog when it
 * opens, keep Tab/Shift+Tab inside it, and return focus to the trigger on close.
 */
Alpine.data('focusTrap', (flag) => ({
    trigger: null,
    wasOpen: false,

    init() {
        this.$watch(flag, (open) => {
            if (open) {
                const active = document.activeElement;
                this.trigger = active instanceof HTMLElement && active !== document.body ? active : null;
                this.wasOpen = true;
                this.$nextTick(() => this.focusInitial());
            } else if (this.wasOpen) {
                this.wasOpen = false;
                const trigger = this.trigger;
                this.trigger = null;
                if (trigger instanceof HTMLElement && trigger.isConnected) {
                    trigger.focus();
                }
            }
        });
    },

    focusables() {
        return [...this.$el.querySelectorAll(focusableSelector)].filter(
            (element) =>
                element instanceof HTMLElement &&
                element.getClientRects().length > 0 &&
                ! element.hasAttribute('disabled') &&
                element.getAttribute('aria-hidden') !== 'true'
        );
    },

    focusInitial() {
        const target = this.$el.querySelector('[data-autofocus]') ?? this.focusables()[0] ?? this.$el;

        if (target === this.$el && ! this.$el.hasAttribute('tabindex')) {
            this.$el.setAttribute('tabindex', '-1');
        }

        target.focus();
    },

    trapTab(event) {
        const items = this.focusables();

        if (items.length === 0) {
            event.preventDefault();
            this.$el.focus();

            return;
        }

        const first = items[0];
        const last = items[items.length - 1];
        const active = document.activeElement;

        if (event.shiftKey) {
            if (active === first || ! this.$el.contains(active)) {
                event.preventDefault();
                last.focus();
            }
        } else if (active === last || ! this.$el.contains(active)) {
            event.preventDefault();
            first.focus();
        }
    },
}));

Alpine.start();
