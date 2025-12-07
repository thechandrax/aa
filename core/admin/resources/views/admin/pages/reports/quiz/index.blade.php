<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Quiz Reports') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$userQuizzes"  />
    </div>
</x-admin-app-layout>
