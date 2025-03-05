<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Plugin\Magento\Framework\Mail\TransportInterface;

class RestrictEmails
{
    public function __construct(
        protected \MageSuite\EmailRestrictor\Helper\Configuration $configuration,
        protected \MageSuite\EmailRestrictor\Model\Whitelist $whitelist
    ) {}

    public function aroundSendMessage(
        \Magento\Framework\Mail\TransportInterface $subject,
        callable $proceed
    ): void
    {
        if (!$this->configuration->isEnabled()) {
            $proceed();
            return;
        }

        $message = $subject->getMessage();
        $recipients = array_merge(
            $message->getTo(),
            (array)$message->getCc(),
            (array)$message->getBcc()
        );
        $isWhitelisted = true;

        foreach ($recipients as $recipient) {
            if (!$this->whitelist->isAllowed($recipient->getEmail())) {
                $isWhitelisted = false;
                break;
            }
        }

        if ($isWhitelisted) {
            $proceed();
        }
    }
}
