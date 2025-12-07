<x-admin-app-layout>
    <div  class="white-box">
        <x-admin::page-header title="{{ __('Payment Methods') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$payment_methods" />
    </div>
</x-admin-app-layout>
