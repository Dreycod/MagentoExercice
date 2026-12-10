<?php
declare(strict_types=1);

namespace Dreycod\ProductNameSkuObserver\Observer;

use Magento\Catalog\Model\Product;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class AppendSkuToName implements ObserverInterface
{
    public function execute(Observer $observer): void
    {
        /** @var Product $product */
        $product = $observer->getEvent()->getProduct();

        $name = (string) $product->getName();
        $sku = (string) $product->getSku();
        $suffix = '__' . $sku;

        if ($sku !== '' && !str_ends_with($name, $suffix)) {
            $product->setName($name . $suffix);
        }
    }
}
