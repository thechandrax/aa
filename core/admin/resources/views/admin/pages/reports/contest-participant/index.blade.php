<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Contest Participant Reports') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$contestParticipants" />
    </div>
</x-admin-app-layout>
