<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Transaction Reports') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$transactions"  />
    </div>
</x-admin-app-layout>
