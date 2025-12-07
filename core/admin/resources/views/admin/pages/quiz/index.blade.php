<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Quizzes') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$quizzes" />
    </div>
</x-admin-app-layout>
