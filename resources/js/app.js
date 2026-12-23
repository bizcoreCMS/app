const themeModes = new Set(['system', 'light', 'dark']);
const themeControl = document.querySelector('[data-theme-control]');
const colorSchemePreference = window.matchMedia('(prefers-color-scheme: dark)');

function applyTheme(mode, persist = false) {
    if (!themeModes.has(mode)) {
        throw new Error(`Unsupported theme mode: ${mode}`);
    }

    const resolvedMode =
        mode === 'system'
            ? colorSchemePreference.matches
                ? 'dark'
                : 'light'
            : mode;

    document.documentElement.dataset.themeMode = mode;
    document.documentElement.dataset.theme = resolvedMode;

    if (themeControl instanceof HTMLSelectElement) {
        themeControl.value = mode;
    }

    if (persist) {
        localStorage.setItem('bizcore-theme', mode);
    }
}

applyTheme(document.documentElement.dataset.themeMode || 'system');

if (themeControl instanceof HTMLSelectElement) {
    themeControl.addEventListener('change', (event) => {
        applyTheme(event.currentTarget.value, true);
    });
}

colorSchemePreference.addEventListener('change', () => {
    if (document.documentElement.dataset.themeMode === 'system') {
        applyTheme('system');
    }
});

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;

    if (!target) {
        return;
    }

    const themeButton = target.closest('[data-theme-set]');

    if (themeButton instanceof HTMLElement) {
        applyTheme(themeButton.dataset.themeSet, true);

        return;
    }

    const openButton = target.closest('[data-modal-open]');

    if (openButton instanceof HTMLElement) {
        const modal = document.getElementById(openButton.dataset.modalOpen);

        if (!(modal instanceof HTMLDialogElement)) {
            throw new Error(`Modal not found: ${openButton.dataset.modalOpen}`);
        }

        modal.showModal();

        return;
    }

    const closeButton = target.closest('[data-modal-close]');

    if (closeButton) {
        const modal = closeButton.closest('dialog');

        if (!(modal instanceof HTMLDialogElement)) {
            throw new Error('Modal close control must be inside a dialog');
        }

        modal.close();
    }
});

document.querySelectorAll('[data-tabs]').forEach((tabSet) => {
    const tabs = [...tabSet.querySelectorAll('[role="tab"]')];

    if (tabs.length === 0) {
        return;
    }

    const activate = (activeTab, focus = false) => {
        tabs.forEach((tab) => {
            const isActive = tab === activeTab;
            const panel = document.getElementById(
                tab.getAttribute('aria-controls'),
            );

            tab.setAttribute('aria-selected', String(isActive));
            tab.tabIndex = isActive ? 0 : -1;

            if (panel) {
                panel.hidden = !isActive;
            }
        });

        if (focus) {
            activeTab.focus();
        }
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab));
        tab.addEventListener('keydown', (event) => {
            let nextIndex;

            switch (event.key) {
                case 'ArrowRight':
                    nextIndex = (index + 1) % tabs.length;
                    break;
                case 'ArrowLeft':
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                    break;
                case 'Home':
                    nextIndex = 0;
                    break;
                case 'End':
                    nextIndex = tabs.length - 1;
                    break;
                default:
                    return;
            }

            event.preventDefault();
            activate(tabs[nextIndex], true);
        });
    });

    activate(
        tabs.find((tab) => tab.getAttribute('aria-selected') === 'true') ??
            tabs[0],
    );
});

const billingFrequency = document.querySelector('[data-billing-frequency]');
const currencyFormatter = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
});

if (billingFrequency instanceof HTMLSelectElement) {
    const updatePlanPrices = () => {
        const yearly = billingFrequency.value === 'yearly';

        document.querySelectorAll('[data-plan-card]').forEach((card) => {
            const price = card.querySelector('[data-plan-price]');
            const term = card.querySelector('[data-plan-term]');
            const equivalent = card.querySelector('[data-plan-equivalent]');
            const savings = card.querySelector('[data-plan-savings]');
            const monthlyCents = Number(card.dataset.monthlyPrice);
            const yearlyCents = card.dataset.yearlyPrice;

            if (!(price instanceof HTMLElement) || !(term instanceof HTMLElement)) {
                throw new Error('Membership plan card is missing its price display.');
            }

            if (yearly && yearlyCents === '') {
                price.textContent = 'Not available';
                term.textContent = 'Annual billing unavailable';
                if (equivalent instanceof HTMLElement) {
                    equivalent.textContent = '';
                }
                if (savings instanceof HTMLElement) {
                    savings.textContent = '';
                }

                return;
            }

            const cents = yearly ? Number(yearlyCents) : monthlyCents;
            price.textContent = currencyFormatter.format(cents / 100);
            term.textContent = yearly ? 'per year' : 'per month';

            if (equivalent instanceof HTMLElement) {
                equivalent.textContent = yearly
                    ? `${currencyFormatter.format(cents / 12 / 100)} per month, billed yearly`
                    : '';
            }

            if (savings instanceof HTMLElement) {
                const savedCents = monthlyCents * 12 - Number(yearlyCents);
                savings.textContent =
                    yearly && yearlyCents !== '' && savedCents > 0
                        ? `Save ${currencyFormatter.format(savedCents / 100)} per year`
                        : '';
            }
        });
    };

    billingFrequency.addEventListener('change', updatePlanPrices);
    updatePlanPrices();
}
