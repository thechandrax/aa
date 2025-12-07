<x-admin-app-layout>
    <div  class="white-box">
        <x-admin::page-header title="{{ __('Currencies') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$currencies" />
    </div>
</x-admin-app-layout>
