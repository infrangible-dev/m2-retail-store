/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */
/**
 * Saves the store that the customer chooses in the browser, and shows it in the header. Works without other scripts, so
 * that it can be used in every theme.
 */
(function () {
    'use strict';

    const storageKey = 'infrangible-my-retail-store';

    /**
     * Returns the chosen store.
     *
     * @returns {{id: String, name: String, url: String}|null}
     */
    function getMyStore() {
        try {
            const myStore = JSON.parse(window.localStorage.getItem(storageKey));

            return myStore && myStore.id && myStore.name && /^https?:\/\//.test(myStore.url) ? myStore : null;
        } catch (error) {
            // the storage is blocked or damaged
            return null;
        }
    }

    /**
     * Shows a label of an element, and keeps the original one.
     *
     * @param {HTMLElement} element
     * @param {Boolean} isSelected
     */
    function updateLabel(element, isSelected) {
        element.dataset.defaultLabel = element.dataset.defaultLabel || element.textContent;
        element.textContent = isSelected ? element.dataset.selectedLabel : element.dataset.defaultLabel;
    }

    /**
     * Shows the chosen store in the header and at its buttons.
     */
    function update() {
        const myStore = getMyStore();

        document.querySelectorAll('[data-my-retail-store]').forEach(function (element) {
            const link = element.querySelector('[data-my-retail-store-link]');
            const search = element.querySelector('[data-my-retail-store-search]');

            element.querySelector('[data-my-retail-store-selected]').hidden = myStore === null;

            if (myStore) {
                link.textContent = myStore.name;
                link.href = myStore.url;
            }

            if (search) {
                updateLabel(search, myStore !== null);
            }
        });

        document.querySelectorAll('[data-retail-store-id]').forEach(function (button) {
            const isSelected = myStore !== null && myStore.id === button.dataset.retailStoreId;

            button.setAttribute('aria-pressed', String(isSelected));
            updateLabel(button, isSelected);
        });
    }

    document.addEventListener('click', function (event) {
        const button = event.target instanceof Element ? event.target.closest('[data-retail-store-id]') : null;

        if (!button) {
            return;
        }

        try {
            window.localStorage.setItem(storageKey, JSON.stringify({
                id: button.dataset.retailStoreId,
                name: button.dataset.retailStoreName,
                url: button.dataset.retailStoreUrl
            }));
        } catch (error) {
            // without storage, nothing can be chosen
            return;
        }

        update();
        document.dispatchEvent(new CustomEvent('infrangible:my-retail-store', {detail: getMyStore()}));
    });

    // another tab
    window.addEventListener('storage', update);

    update();
}());
