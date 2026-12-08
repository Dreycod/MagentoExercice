<?php
declare(strict_types=1);

namespace Dreycod\CronLog\Cron;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Psr\Log\LoggerInterface;

class ProductCount
{
    public function __construct(
        private LoggerInterface $logger,
        private CollectionFactory $productCollectionFactory
    ) {
    }

    public function execute(): void
    {
        $count = $this->productCollectionFactory->create()->getSize();

        $this->logger->info('Nombre de produits sur le site : ' . $count);
    }
}
