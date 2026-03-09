@php
    $settings = $gateway ? $gateway->getSettings() : [];

    if (empty($settings)) {
        $settings = [
            'shopId' => '',
            'secret' => '',
        ];
    }
@endphp

<x-alert type="info" withClose="false" class="mb-0">
    О том, как настроить платежную систему YooKassa, можно узнать в <a href="https://docs.flute-cms.com/payments/yookassa" target="_blank">документации</a>
</x-alert>

<x-forms.field>
    <x-forms.label for="settings__shopId" required>Идентификатор магазина:</x-forms.label>
    <x-fields.input name="settings__shopId" id="settings__shopId"
        value="{{ request()->input('settings__shopId', $settings['shopId']) }}"
        placeholder="Вставьте сюда shopId" required />
</x-forms.field>

<x-forms.field>
    <x-forms.label for="settings__secret" required>Секретный ключ:</x-forms.label>
    <x-fields.input name="settings__secret" id="settings__secret" type="password"
        value="{{ request()->input('settings__secret', $settings['secret']) }}"
        placeholder="Вставьте сюда секретный ключ" required />
</x-forms.field> 