<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Question levels') }}" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$questionLevels" />
    </div>
    <x-admin::modal :modalId="$modalKeys['create']" title="Add New level">
        <form class="form-submit-add" method="POST">
            @csrf
            <div>
                <x-admin::label for="level_id">{{ __('Select level') }}</x-admin::label>
                <x-admin::select-option class="select-2" name="level_id" label="Name">
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}">{{ $level->title }}</option>
                    @endforeach
                </x-admin::select-option>
                <x-admin::input-error name="level_id" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
    <x-admin::modal :modalId="$modalKeys['edit']" title="Edit level">
        <form class="form-submit-edit" method="POST">
            @csrf
            <div>
                <x-admin::label for="level_id">{{ __('Select level') }}</x-admin::label>
                <x-admin::select-option class="select-2" name="level_id" label="Name">
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}">{{ $level->title }}</option>
                    @endforeach
                </x-admin::select-option>
                <x-admin::input-error name="level_id" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button>
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
</x-admin-app-layout>
