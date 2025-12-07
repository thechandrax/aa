<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Contact Details') }}" :isFilterable="false" />
        <div class="white-box">
            <form action="{{ route('admin.contacts.update', $contact) }}" method="POST"
                class="space-y-6 form-submit-edit">
                @csrf
                @method('PUT')
                <div class="flex flex-col gap-4">
                    <x-admin::label for="template_id">Select Email Template</x-admin::label>
                    <x-admin::select-option id="template_id2" name="template_id" label="Subject">
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                        @endforeach
                    </x-admin::select-option>
                    <x-admin::input-error name="template_id" />
                </div>
                <x-admin::text-input-group name="subject" label="Subject" />


                <x-admin::editor label="Email Template Body" name="body" id="email_body_editor" name="body"
                    :errors="$errors" />

                <div class="flex gap-4">
                    <x-admin::primary-button type="submit">
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </div>
    </div>
    @push('scripts')
        @vite('resources/admin/js/manage-user/send-notification.js')
    @endpush
</x-admin-app-layout>
