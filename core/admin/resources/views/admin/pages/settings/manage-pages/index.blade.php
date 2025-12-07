<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Manage Pages') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$pages" />
        <x-admin::modal modalId="page_add_modal_id" title="Create Page">
            <form class="form-submit-add" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-admin::text-input-group name="title" label="Title" placeholder="Enter Your Name" />
                    <x-admin::text-input-group name="slug" label="Slug" placeholder="Enter Your Name" />
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button>
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
        <x-admin::modal modalId="page-edit-modal" title="Edit Page">
            <form class="form-submit-edit" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-admin::text-input-group name="title" label="Title" placeholder="Enter Your Name" />
                    <x-admin::text-input-group name="slug" label="Slug" placeholder="Enter Your Name" />
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button>
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
    </div>
</x-admin-app-layout>
