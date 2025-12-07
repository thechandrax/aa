<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Maintenance Mode') }}" :isFilterable="false" />
        <form action="{{ route('admin.settings.maintenance.store') }}" method="POST" class="form-submit-add">
            @csrf
            <div class="flex flex-col gap-4 xxl:gap-6">
                <div>
                    <x-admin::label for="image">{{ __('Image') }}</x-admin::label>
                    <x-admin::file-uploader id="maintenance_image" type="text" name="image" :value="isset($maintenance['image']) ? $maintenance['image'] : ''"
                        label="Image" />
                    <x-admin::input-error name="image" />
                </div>
                <x-admin::textarea-group name="description" :value="isset($maintenance['description']) ? $maintenance['description'] : ''" label="Description" />
                <x-admin::text-input-group name="countdown" type="datetime-local" :value="isset($maintenance['countdown']) ? $maintenance['countdown'] : ''" label="Countdown" />
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button>
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </div>
    @push('scripts')
        @vite('resources/admin/js/settings/maintenance.js')
    @endpush
</x-admin-app-layout>
