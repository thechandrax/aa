<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Buy Coin Reports') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$buy_coins"  />
    </div>
</x-admin-app-layout>
