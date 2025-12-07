<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Withdraw Reports') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$withdrawals"  />
    </div>
</x-admin-app-layout>
