<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Test\Unit\Plugin\Magento\Framework\Mail\TransportInterface;

class RestrictEmailsTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\TestFramework\Mail\Template\TransportBuilderMock $transportBuilderMock;
    protected $proceedMock;
    protected bool $isProceedMockCalled = false;
    protected ?\MageSuite\EmailRestrictor\Plugin\Magento\Framework\Mail\TransportInterface\RestrictEmails $model;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->transportBuilderMock = $objectManager->get(\Magento\TestFramework\Mail\Template\TransportBuilderMock::class);
        $this->proceedMock = function () {
            $this->isProceedMockCalled = true;
        };
        $this->model = $objectManager->get(\MageSuite\EmailRestrictor\Plugin\Magento\Framework\Mail\TransportInterface\RestrictEmails::class);
    }

    /**
     * @magentoAppIsolation enabled
     * @magentoConfigFixture default/email_restrictor/general/is_enabled 1
     * @magentoConfigFixture default/email_restrictor/general/whitelist valid@example.com another.com
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('sendMessageDataProvider')]
    public function testAroundSendMessageForAddress(string $email, bool $shouldProceedRun): void
    {
        $this->isProceedMockCalled = false;
        $transport = $this->transportBuilderMock
            ->setTemplateIdentifier('contact_email_email_template')
            ->setTemplateOptions([
                'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                'store' => \Magento\Store\Model\Store::DEFAULT_STORE_ID])
            ->setTemplateVars([])
            ->setFrom(['name' => 'Example From','email' => 'from@example.com'])
            ->addTo($email, 'Example To')
            ->getTransport();

        $this->model->aroundSendMessage($transport, $this->proceedMock);
        $this->assertEquals($shouldProceedRun, $this->isProceedMockCalled);
    }

    public static function sendMessageDataProvider(): array
    {
        return [
            ['valid@example.com', true],
            ['not-valid@example.com', false],
            ['dummy@another.com', true]
        ];
    }
}
