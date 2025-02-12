<?php

declare(strict_types=1);

namespace MageSuite\EmailRestrictor\Block\Adminhtml\Config\Field;

class WhitelistedEmails extends \Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray
{
    protected function _prepareToRender(): void
    {
        $this->addColumn('email', ['label' => __('Email/Domain'), 'class' => 'required-entry']);
        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add');
    }
}
