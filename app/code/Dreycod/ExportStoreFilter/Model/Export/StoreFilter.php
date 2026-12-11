<?php
declare(strict_types=1);

namespace Dreycod\ExportStoreFilter\Model\Export;

use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\CatalogImportExport\Model\Export\ProductFilterInterface;
use Magento\Store\Model\StoreManagerInterface;

class StoreFilter implements ProductFilterInterface
{
    private const NAME = 'store_id';

    public function __construct(
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function filter(Collection $collection, array $filters): Collection
    {
        $storeId = (int) ($filters[self::NAME] ?? 0);
        if (!$storeId) {
            return $collection;
        }

        // Products are assigned to websites, so keep those of the store view's website
        $websiteId = (int) $this->storeManager->getStore($storeId)->getWebsiteId();
        $collection->addWebsiteFilter([$websiteId]);
        $collection->setFlag(self::NAME . '_filter_applied');

        return $collection;
    }
}
