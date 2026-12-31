<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStore\Block;

use Infrangible\RetailStore\Model\MyStore as MyStoreModel;
use Magento\Framework\View\Element\Template;

/**
 * The chosen store in the header.
 */
class MyStore extends Template
{
    /**
     * @param Template\Context $context
     * @param MyStoreModel $myStore
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Template\Context $context, protected MyStoreModel $myStore, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Returns the address of the page with the search.
     *
     * @return string an empty text without page
     */
    public function getSearchUrl(): string
    {
        $searchPage = $this->myStore->getSearchPage();

        return $searchPage === '' ? '' : $this->getUrl('', ['_direct' => $searchPage]);
    }
}
