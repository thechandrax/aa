<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Teams') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$teams" />
    </div>

</x-admin-app-layout>
