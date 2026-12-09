<?php
declare(strict_types=1);

namespace Dreycod\ProductNameSku\Plugin;

use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Framework\Model\AbstractModel;

class AppendSkuToName
{
    public function beforeSave(ProductResource $subject, AbstractModel $product): array
    {
        $name = (string) $product->getName();
        $sku = (string) $product->getSku();
        $suffix = '__' . $sku;

        if ($sku !== '' && !str_ends_with($name, $suffix)) {
            $product->setName($name . $suffix);
        }

        return [$product];
    }
}
