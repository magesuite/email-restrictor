<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Model\Config\Backend;

class Whitelist extends \Magento\Framework\App\Config\Value
{
    public function beforeSave()
    {
        $value = $this->getValue();

        if (empty($value)) {
            return $this;
        }

        $addresses = preg_split('/\r\n|\r|\n/', $value);

        foreach ($addresses as $key => $address) {
            if (!filter_var($address, FILTER_VALIDATE_EMAIL)
                && !filter_var(gethostbyname($address), FILTER_VALIDATE_IP)) {
                throw new \Exception(
                    (string)__('The address %1 must be email or domain.', $address)
                );
            }
        }

        return $this;
    }
}
