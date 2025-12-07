<x-admin-app-layout>
    <div  class="white-box">
        <x-admin::page-header title="{{ __('Withdrawal Methods') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$withdraw_methods" />
    </div>
</x-admin-app-layout>
