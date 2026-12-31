<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStore\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\Escaper;

/**
 * The store that a customer chooses. It is only saved in the browser, so the pages stay the same for all customers and
 * can be cached.
 */
class MyStore
{
    /** Configuration path that enables the choice. */
    public const CONFIG_ENABLE = 'infrangible_retailstore/my_store/enable';

    /** Configuration path of the page with the search. */
    public const CONFIG_SEARCH_PAGE = 'infrangible_retailstore/my_store/search_page';

    /**
     * @param Stores $storeHelper
     * @param Escaper $escaper
     * @param Variables $variables
     */
    public function __construct(
        protected Stores $storeHelper,
        protected Escaper $escaper,
        protected Variables $variables
    ) {
    }

    /**
     * Tells whether customers can choose a store.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_ENABLE);
    }

    /**
     * Returns the path of the page with the search.
     *
     * @return string
     */
    public function getSearchPage(): string
    {
        return trim(
            $this->variables->stringValueOrDefault($this->storeHelper->getStoreConfig(self::CONFIG_SEARCH_PAGE))
        );
    }

    /**
     * Returns the button that chooses a store.
     *
     * @param Store $retailStore
     *
     * @return string an empty text if the choice is disabled
     */
    public function getButtonHtml(Store $retailStore): string
    {
        if (! $this->isEnabled()) {
            return '';
        }

        return sprintf(
            '<button type="button" class="action secondary retail-store-select" aria-pressed="false" ' .
            'data-retail-store-id="%s" data-retail-store-name="%s" data-retail-store-url="%s" ' .
            'data-selected-label="%s">%s</button>',
            $this->variables->intValue($retailStore->getId()),
            $this->escapeAttribute($retailStore->getName()),
            $this->escapeAttribute($retailStore->getUrl()),
            $this->escapeAttribute(__('My store')->render()),
            $this->escapeAttribute(__('Choose as my store')->render())
        );
    }

    /**
     * Escapes a text for HTML and its attributes.
     *
     * @param string $text
     *
     * @return string
     */
    private function escapeAttribute(string $text): string
    {
        return $this->variables->stringValueOrDefault($this->escaper->escapeHtmlAttr($text, false));
    }
}
