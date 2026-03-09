<?php

namespace Flute\Modules\Yookassa\Listeners;

class PaymentListener
{
    public static function registerYooKassa()
    {
        app()->getLoader()->addPsr4('Omnipay\\YooKassa\\', module_path('Yookassa', 'Omnipay/'));
        app()->getLoader()->register();
    }
} 