<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\RetailStore\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\RetailStore\Model\MyStore;
use Infrangible\RetailStore\Model\Store;
use Magento\Framework\Escaper;
use PHPUnit\Framework\TestCase;

/**
 * Tests the button that chooses a store.
 */
class MyStoreTest extends TestCase
{
    /**
     * The values of the store are escaped.
     *
     * @return void
     */
    public function testButton(): void
    {
        $html = $this->createButton(true);

        $this->assertStringContainsString('data-retail-store-id="7"', $html);
        $this->assertStringContainsString('data-retail-store-name="Bob &quot;&amp;&quot; Sons"', $html);
        $this->assertStringContainsString('>Choose as my store</button>', $html);
    }

    /**
     * There is no button if the choice is disabled.
     *
     * @return void
     */
    public function testDisabled(): void
    {
        $this->assertSame('', $this->createButton(false));
    }

    /**
     * Creates the button of a store.
     *
     * @param bool $isEnabled
     *
     * @return string
     */
    private function createButton(bool $isEnabled): string
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfigFlag')->willReturn($isEnabled);

        $escaper = $this->createStub(Escaper::class);
        $escaper->method('escapeHtmlAttr')->willReturnCallback(
            static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES)
        );

        $retailStore = $this->createStub(Store::class);
        $retailStore->method('getId')->willReturn('7');
        $retailStore->method('getName')->willReturn('Bob "&" Sons');
        $retailStore->method('getUrl')->willReturn('https://example.com/bob.html');

        return (new MyStore($storeHelper, $escaper, new Variables()))->getButtonHtml($retailStore);
    }
}
