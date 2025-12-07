<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Update Badges') }}" :buttons="$buttons" :isFilterable="false" />
        <div class="mt-4">
            <form action="{{ route('admin.badges.update', $badge) }}" method="POST" class="form-submit-add">
                @csrf
                @method('PUT')
                <div
                    class="w-full md:w-3/4 border border-neutral-30 rounded dark:border-neutral-500 flex flex-col gap-4 p-4 xl:p-6 mx-auto">
                    <p class="text-red-600 text-sm">
                        {{ __('Note: Becarefull when updating the badge, Because all badges has his own service that will check the criteria. So, only update on criteria value and update on description according criteria') }}
                    </p>
                    <x-admin::text-input-group name="title" label="Title" :value="$badge->title" />
                    <div class="input-group">
                        <x-admin::label for="icon">
                            {{ __('Icon Image') }}
                        </x-admin::label>
                        <x-admin::file-uploader id="icon" name="icon" :value="$badge->icon" />
                        <x-admin::input-error name="icon" />
                    </div>
                    <x-admin::textarea-group name="description" label="Description" :value="$badge->description" />
                    <div class="input-group">
                        <x-admin::label for="criteria_type">
                            {{ __('Select Criteria Type') }}
                        </x-admin::label>
                        <x-admin::select-option class="select-2" name="criteria[type]" id="criteria_type">
                            @foreach ($criteriaTypes as $type => $description)
                                <option value="{{ $type }}" data-description="{{ $description }}"
                                    @selected($type == old('criteria.type', $badge->criteria['type'] ?? ''))>
                                    {{ __(ucwords(str_replace('_', ' ', $type))) }}
                                </option>
                            @endforeach
                        </x-admin::select-option>
                        <x-admin::input-error name="criteria.type" />
                        <div class="text-sm text-gray-600 ">
                            <span class="font-semibold">Note:</span>
                            <span
                                id="criteria-description">{{ old('criteria.type') ? $criteriaWithDescriptions[old('criteria.type')] ?? '' : '' }}</span>
                        </div>
                    </div>
                    <x-admin::text-input-group type="number" name="criteria[value]"
                        placeholder="{{ __('Enter Number') }}" label="Criteria Value" :value="old('criteria.value', $badge->criteria['value'] ?? '')" />
                    <x-admin::switch :value="$badge->status->value" name="status" :types="[
                        ['label' => 'Inactive', 'value' => 'inactive'],
                        ['label' => 'Active', 'value' => 'active'],
                    ]" />
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button type="submit">
                        {{ __('Update') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </div>
    </div>
    @push('scripts')
        @vite('resources/admin/js/badge/index.js')
    @endpush
</x-admin-app-layout>
