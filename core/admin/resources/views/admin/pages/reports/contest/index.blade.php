<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Contest Reports') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$contests"  />
    </div>
</x-admin-app-layout>
