<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Contact') }}" />
        <x-admin::table :columns="$columns" :data="$contacts" />
    </div>
</x-admin-app-layout>
