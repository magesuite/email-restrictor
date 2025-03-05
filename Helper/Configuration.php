<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Helper;

class Configuration
{
    protected const XML_PATH_GENERAL_IS_ENABLED = 'email_restrictor/general/is_enabled';
    protected const XML_PATH_GENERAL_WHITELIST = 'email_restrictor/general/whitelist';

    public function __construct(
        protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {}

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_GENERAL_IS_ENABLED);
    }

    public function getWhitelistedEmails(): array
    {
        $value = $this->scopeConfig->getValue(self::XML_PATH_GENERAL_WHITELIST);

        if (empty($value)) {
            return [];
        }

        return preg_split('/\r\n|\r|\n|\s/', $value);
    }
}
