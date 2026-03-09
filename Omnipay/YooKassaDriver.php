<?php

namespace Flute\Modules\Yookassa\Omnipay;

use Flute\Core\Modules\Payments\Drivers\AbstractOmnipayDriver;

class YooKassaDriver extends AbstractOmnipayDriver
{
    public ?string $adapter = 'YooKassa';
    public ?string $name = 'YooKassa';
    public ?string $settingsView = 'flute-yookassa::settings';

    public function getValidationRules(): array
    {
        return [
            'settings__shopId' => ['required', 'string', 'max-str-len:255'],
            'settings__secret' => ['required', 'string', 'max-str-len:255'],
        ];
    }
} 