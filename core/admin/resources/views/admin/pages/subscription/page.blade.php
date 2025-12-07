<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Subscription') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$subscriptions" />
    </div>
</x-admin-app-layout>
