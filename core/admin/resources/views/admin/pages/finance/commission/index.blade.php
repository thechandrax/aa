<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Commissions') }}" />
        <x-admin::table :columns="$columns" :data="$commissions" />
    </div>
</x-admin-app-layout>
