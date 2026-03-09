<?php

namespace Flute\Modules\Yookassa\ServiceProviders;

use Flute\Core\Modules\Payments\Events\RegisterPaymentFactoriesEvent;
use Flute\Core\Support\ModuleServiceProvider;
use Flute\Core\Modules\Payments\Factories\PaymentDriverFactory;
use Flute\Modules\Yookassa\Omnipay\YooKassaDriver;
use Flute\Modules\Yookassa\Listeners\PaymentListener;

class YookassaServiceProvider extends ModuleServiceProvider
{
    public array $extensions = [];

    public function boot(\DI\Container $container): void
    {
        $this->bootstrapModule();
        $this->loadViews('Resources/views', 'flute-yookassa');
        app(PaymentDriverFactory::class)->register('YooKassa', YooKassaDriver::class);
        events()->addDeferredListener(RegisterPaymentFactoriesEvent::NAME, [PaymentListener::class, 'registerYooKassa']);
    }

    public function register(\DI\Container $container): void {}
} 