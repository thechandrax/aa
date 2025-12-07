<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header :title="__($frontendSection->title)" :buttons="$buttons" :isFilterable="false" />
        <form action="{{ route('admin.settings.frontend-sections.update', $frontendSection->slug) }}"
            class="form-submit-edit" method="POST" class="space-y-4 xl:space-y-6">
            @csrf
            @method('PUT')

            @include('admin.pages.settings.manage-pages-sections.sections.input-forms', [
                'name' => 'content',
                'contents' => $frontendSection->content,
            ])

            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </div>
</x-admin-app-layout>
