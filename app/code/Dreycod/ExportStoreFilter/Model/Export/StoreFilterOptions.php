<?php
declare(strict_types=1);

namespace Dreycod\ExportStoreFilter\Model\Export;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Store\Model\StoreManagerInterface;

class StoreFilterOptions extends AbstractSource
{
    public function __construct(
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function getAllOptions(): array
    {
        $options = [];
        foreach ($this->storeManager->getStores(false) as $store) {
            $options[] = [
                'value' => $store->getId(),
                'label' => $store->getWebsite()->getName() . ' / ' . $store->getName(),
            ];
        }

        return $options;
    }
}
