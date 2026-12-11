<?php
declare(strict_types=1);

namespace Dreycod\EnvironmentBanner\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Environment implements OptionSourceInterface
{
    public const LOCAL = 'local';
    public const DEVELOPMENT = 'development';
    public const STAGING = 'staging';
    public const PRODUCTION = 'production';

    public function toOptionArray(): array
    {
        return [
            ['value' => self::LOCAL, 'label' => __('Local')],
            ['value' => self::DEVELOPMENT, 'label' => __('Development')],
            ['value' => self::STAGING, 'label' => __('Staging')],
            ['value' => self::PRODUCTION, 'label' => __('Production (no banner)')],
        ];
    }
}
