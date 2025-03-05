<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Model;

class Whitelist
{
    public function __construct(
        protected \MageSuite\EmailRestrictor\Helper\Configuration $configuration
    ) {}

    public function isAllowed(string $email): bool
    {
        $whitelist = $this->configuration->getWhitelistedEmails();

        if (empty($whitelist)) {
            return true;
        }

        $emailDomain = substr(strrchr($email, "@"), 1);

        foreach ($whitelist as $allowedAddress) {
            if (in_array($allowedAddress, [$email, $emailDomain])) {
                return true;
            }
        }

        return false;
    }
}
