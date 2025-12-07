<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Badges') }}"  />
        <x-admin::table :columns="$columns" :data="$badges" />
    </div>
</x-admin-app-layout>
