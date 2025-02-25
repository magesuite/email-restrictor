<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Helper;

class Config
{
    const XML_PATH_ENABLE = 'email_restrictor/general/enable';
    const XML_PATH_WHITELISTED_EMAILS = 'email_restrictor/general/whitelisted_emails';

    public function __construct(
        protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        protected \Magento\Framework\Serialize\SerializerInterface $serializer
    ) {
    }

    public function isEnabled($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLE, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getWhitelistedEmails($storeId = null): array
    {
        return $this->serializer->unserialize($this->scopeConfig->getValue(self::XML_PATH_WHITELISTED_EMAILS, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId));
    }

    public function isEmailAllowed($email): bool
    {
        $whitelist = $this->getWhitelistedEmails();
        if (empty($whitelist)) {
            return false;
        }

        $emailDomain = substr(strrchr($email, "@"), 1);
        foreach ($whitelist as $allowed) {
            if ($allowed['email'] === $email || $allowed['email'] === $emailDomain) {
                return true;
            }
        }

        return false;
    }
}
