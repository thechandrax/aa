<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __(key: 'Add New Team Member') }}" :isFilterable="false" :buttons="$buttons" />
        <form action="{{ route('admin.settings.teams.store') }}" method="POST"
            class="form-submit-add space-y-4 xl:space-y-6">
            @csrf
            <x-admin::text-input-group name="name" label="Name" placeholder="Enter Name" />
            <x-admin::text-input-group name="designation" label="Designation" placeholder="Enter Designation" />
            <div class="input-group">
                <x-admin::label for="image">{{ __('Image') }}</x-admin::label>
                <x-admin::file-uploader id="image" type="text" name="image" label="Image" />
                <x-admin::input-error name="image" />
            </div>
            <div class="border border-neutral-30 dark:border-neutral-700 p-4 rounded space-y-4">
                <h5>{{ __('Socials') }}</h5>
                <div class=" flex flex-col gap-4">
                    @foreach ($socials as $key => $social)
                        <x-admin::text-input-group name="socials[{{ $key }}][link]"
                            label="{{ $social['level'] }}" placeholder="Enter {{ $social['level'] }} Link" />
                        <input type="hidden" name="socials[{{ $key }}][icon]" value="{{ $social['icon'] }}">
                        <input type="hidden" name="socials[{{ $key }}][name]" value="{{ $social['level'] }}">
                    @endforeach
                </div>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </div>
    @push('scripts')
        @vite('resources/admin/js/settings/page-sections/team.js')
    @endpush
</x-admin-app-layout>
