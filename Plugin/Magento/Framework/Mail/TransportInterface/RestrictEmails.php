<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Plugin\Magento\Framework\Mail\TransportInterface;

class RestrictEmails
{
    public function __construct(
        protected \MageSuite\EmailRestrictor\Helper\Config $config
    ) {
    }

    public function beforeSendMessage(\Magento\Framework\Mail\TransportInterface $subject): void
    {
        if (!$this->config->isEnabled() || empty($this->config->getWhitelistedEmails())) {
            return;
        }

        $message = $subject->getMessage();
        $recipients = $message->getTo();
        $recipientsFiltered = [];

        foreach ($recipients as $recipient) {
            if ($this->config->isEmailAllowed($recipient->getEmail())) {
                $recipientsFiltered[] = $recipient;
            }
        }

        if (empty($recipientsFiltered)) {
            throw new \Magento\Framework\Exception\LocalizedException(
                __('Email sending blocked. No recipients match the whitelist.')
            );
        }

        $this->setRecipients($message, $recipientsFiltered);
    }

    protected function setRecipients(\Magento\Framework\Mail\MessageInterface $message, array $filteredRecipients): void
    {
        $reflection = new \ReflectionClass($message);

        if (!$reflection->hasProperty('zendMessage')) {
            return;
        }

        $zendMessageProperty = $reflection->getProperty('zendMessage');
        $zendMessageProperty->setAccessible(true);
        $zendMessage = $zendMessageProperty->getValue($message);

        if (!$zendMessage || !method_exists($zendMessage, 'setTo')) {
            return;
        }

        $laminasRecipients = [];

        foreach ($filteredRecipients as $filteredRecipient) {
            $laminasRecipients[] = new \Laminas\Mail\Address($filteredRecipient->getEmail(), $filteredRecipient->getName());
        }

        $zendMessage->setTo($laminasRecipients);
    }
}
