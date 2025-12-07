<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Teams') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$teams" />
        <x-admin::modal modalId="team_create_modal" title="Add New Team">
            <form class="form-submit-add" method="POST">
                @csrf
                <x-admin::text-input-group name="name" label="Name" placeholder="Enter Name" />
                <x-admin::text-input-group name="designation" label="Designation" placeholder="Enter Designation" />
                <div>
                    <x-admin::label for="image">{{ __('Image') }}</x-admin::label>
                    <x-admin::file-uploader id="image" type="text" name="image" label="Image" />
                    <x-admin::input-error name="image" />
                </div>
                <div class="border border-neutral-30 dark:border-neutral-700 p-4 rounded space-y-4">
                    <h5>{{ __('Socials') }}</h5>
                    <div class=" flex flex-col gap-4">
                        @foreach ($socials as $social)
                            <x-admin::text-input-group name="socials[{{ $social['key'] }}]"
                                label="{{ $social['level'] }}" placeholder="Enter {{ $social['level'] }} Link" />
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button type="submit">
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
        <x-admin::modal modalId="team_edit_modal" title="Edit Team">
            <form class="form-submit-edit" method="POST">
                @csrf
                <x-admin::text-input-group name="name" label="Name" placeholder="Enter Name" />
                <x-admin::text-input-group name="designation" label="Designation" placeholder="Enter Designation" />
                <div>
                    <x-admin::label for="image">{{ __('Image') }}</x-admin::label>
                    <x-admin::file-uploader id="image" type="text" name="image" label="Image" />
                    <x-admin::input-error name="image" />
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button>
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
    </div>
    @push('scripts')
        @vite('resources/admin/js/settings/page-sections/team.js')
    @endpush
</x-admin-app-layout>
