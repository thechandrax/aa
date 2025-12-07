<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('KYC Form') }}" :buttons="$buttons" />
        <form action="{{ route('admin.settings.kyc-forms.position-update') }}" method="POST" class="form-submit-add">
            @csrf
            <div x-data="metaAdd()" x-init="selectedItems = {{ json_encode($forms) }};" class="n10-box mt-4">
                <ul class="flex flex-col gap-3 h-full p-1 "
                    :class="isDragging ? 'bg-primary/10 border-primary border-dashed' : 'border-transparent'"
                    @dragover="allowDrop($event)" @drop="handleDrop($event)">
                    <template x-for="(item, index) in selectedItems" :key="index">
                        <li draggable="true" @dragstart="startDrag($event, 'selected', index)" @dragend="endDrag"
                            @dragover="allowDrop($event)" @drop="handleDrop($event, index)"
                            class="dd-item flex justify-between items-center bg-neutral-0 dark:bg-neutral-904"
                            :key="index">
                            <div
                                class="grid grid-cols-2 sm:grid-cols-4 gap-3 w-full py-3 px-4 border border-neutral-30 dark:border-neutral-500 rounded-md">
                                <div class="flex items-center gap-3 dd-handle">
                                    <button type="button" class="f-center text-xl">
                                        <i class="ph ph-dots-six-vertical"></i>
                                    </button>
                                    <span class="capitalize" x-text="item.label"></span>
                                </div>
                                <div class="flex items-center sm:justify-center capitalize text-sm max-sm:justify-end"
                                    x-text="item.field_type">

                                </div>
                                <div class="flex items-center sm:justify-center capitalize text-sm">
                                    <template x-if="item.required">
                                        <span
                                            class="py-1 px-2 inline-flex font-medium rounded-md bg-secondary text-neutral-0 text-xs">
                                            {{ __('Required') }}
                                        </span>
                                    </template>

                                    <template x-if="!item.required">
                                        <span
                                            class="py-1 px-2 inline-flex font-medium rounded-md bg-warning text-neutral-0 text-xs">
                                            {{ __('Not Required') }}
                                        </span>
                                    </template>
                                </div>
                                <input type="hidden" :value="item.id" :name="`forms[${index}][id]`">
                                <input type="hidden" :value="index" :name="`forms[${index}][position]`">
                                <div class="flex justify-end items-center">
                                    <button type="button" class="set-edit-modal-form-data"
                                        :data-row="JSON.stringify(item)"
                                        :data-action="`/admin/settings/user/kyc-forms/${item.id}`"
                                        data-modal-target="kyc_form_edit_modal_id">
                                        <i class="ph ph-pencil text-lg"></i>
                                    </button>
                                    <button type="button" class="delete-item-action"
                                        :data-action="`/admin/settings/user/kyc-forms/${item.id}`">
                                        <i class="ph ph-trash text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </div>
    <x-admin::modal modalId="kyc_form_add_modal_id" title="Add Form">
        <form class="form-submit-add" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-4">
                <x-admin::text-input-group name="label" label="Label" />
                <x-admin::text-input-group name="placeholder" label="Placeholder" />

                <div>
                    <x-admin::label for="field_type">{{ __('Type') }}</x-admin::label>
                    <x-admin::select-option id="kyc_type_select" type="text" name="field_type" label="Type">
                        @foreach ($types as $type)
                            <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                        @endforeach
                    </x-admin::select-option>
                    <x-admin::input-error name="field_type" />
                </div>
                <div class="flex flex-col gap-4 hidden" id="option_container">
                    <div class="flex justify-between items-center">
                        <h6>{{ __('Select Options') }}</h6>
                        <div>
                            <button type="button" class="btn btn-sm btn-primary" id="add_option">
                                <i class="ph ph-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div id="option_list" class="flex flex-col gap-4 mt-4">

                    </div>
                </div>
                <div id="file_container" class="input-group hidden">
                    <x-admin::label for="file">File Type</x-admin::label>
                    <x-admin::select-option name="options[]" :multiple="true" id="file_types" class="select-2">
                        @foreach (['image', 'pdf', 'xlsx', 'csv', 'doc', 'docx'] as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </x-admin::select-option>
                    <x-admin::input-error name="file" />
                </div>
                <x-admin::textarea-group name="instructions" label="Instruction (Optional)" />
                <div>
                    <x-admin::label for="required">{{ __('Required') }}</x-admin::label>
                    <x-admin::switch label="Status" name="required" value="1" :types="$required_types" />
                    <x-admin::input-error name="required" />
                </div>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
    <x-admin::modal modalId="kyc_form_edit_modal_id" title="Edit Form">
        <form class="form-submit-edit" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-4">
                <x-admin::text-input-group name="label" label="Label" />
                <x-admin::text-input-group name="placeholder" label="Placeholder" />

                <div>
                    <x-admin::label for="field_type">{{ __('Type') }}</x-admin::label>
                    <x-admin::select-option id="kyc_type_select2" class="select-2" type="text" name="field_type"
                        label="Type">
                        @foreach ($types as $type)
                            <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                        @endforeach
                    </x-admin::select-option>
                    <x-admin::input-error name="field_type" />
                </div>
                <div class="flex flex-col gap-4 hidden" id="option_container2">
                    <div class="flex justify-between items-center">
                        <h6>{{ __('Select Options') }}</h6>
                        <div>
                            <button type="button" class="btn btn-sm btn-primary" id="add_option2">
                                <i class="ph ph-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div id="option_list2" class="flex flex-col gap-4 mt-4">

                    </div>
                </div>
                <div id="file_container2" class="input-group hidden">
                    <x-admin::label for="file">File Type</x-admin::label>
                    <x-admin::select-option name="options[]" :multiple="true" class="select-2">
                        @foreach (['image', 'pdf', 'xlsx', 'csv', 'doc', 'docx'] as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </x-admin::select-option>
                    <x-admin::input-error name="file" />
                </div>
                <x-admin::textarea-group name="instructions" label="Instruction (Optional)" />
                <div>
                    <x-admin::label for="required">{{ __('Required') }}</x-admin::label>
                    <x-admin::switch label="Status" name="required" value="1" :types="$required_types" />
                    <x-admin::input-error name="required" />
                </div>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
    @push('scripts')
        @vite('resources/admin/js/settings/kyc-form.js')
    @endpush
</x-admin-app-layout>
