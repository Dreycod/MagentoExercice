<?php
declare(strict_types=1);

namespace Dreycod\EnvironmentBanner\Block;

use Dreycod\EnvironmentBanner\Model\Config\Source\Environment;
use Magento\Framework\View\Element\Template;

class Banner extends Template
{
    private const XML_PATH_ENVIRONMENT = 'general/environment_banner/environment';

    /** Background color for each environment that shows a banner */
    private const COLORS = [
        Environment::LOCAL => '#1565c0',
        Environment::DEVELOPMENT => '#2e7d32',
        Environment::STAGING => '#e65100',
    ];

    public function getEnvironment(): string
    {
        return (string) $this->_scopeConfig->getValue(self::XML_PATH_ENVIRONMENT);
    }

    public function getColor(): string
    {
        return self::COLORS[$this->getEnvironment()];
    }

    protected function _toHtml(): string
    {
        // No banner in production, or when the value is unknown
        if (!isset(self::COLORS[$this->getEnvironment()])) {
            return '';
        }

        return parent::_toHtml();
    }
}
