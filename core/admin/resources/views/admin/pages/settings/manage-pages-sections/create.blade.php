<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Frontend Page Content') }}" :isFilterable="false" :buttons="$buttons" />
        <form action="{{ route('admin.settings.frontend-sections.store') }}" method="POST"
            class="form-submit-add space-y-4 xl:space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-admin::text-input-group name="title" label="Title" />
                <div class="input-group">
                    <x-admin::label for="icon">
                        {{ __('Icon') }}
                    </x-admin::label>
                    <x-admin::icon-picker name="icon" />
                </div>
            </div>
            <x-admin::editor name="content[content]" label="Content" :errors="$errors" />
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </div>
</x-admin-app-layout>
