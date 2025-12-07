<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header :tab_buttons="$tab_buttons" />
        <x-admin::table :columns="$columns" :data="$withdraws" />
    </div>
</x-admin-app-layout>
