@props([
    'id' => 'editor-id',
    'label' => '',
    'value' => '',
    'name' => 'name',
    'errors' => null,
])
<div class="text-editor">
    <x-admin::label :for="$name">
        {{ __($label) }}
    </x-admin::label>
    <input type="hidden" id="{{ $id }}_input" name="{{ $name }}" value="{{ $value }}">
    {{-- <div id="{{ $id }}-toolbar">
        <!-- Toolbar buttons will be injected here by Quill -->
    </div> --}}
    <div id="{{ $id }}"
        class="text-editor-content rounded-b-xl !border-neutral-30 dark:!border-neutral-500 !h-[400px]">
        {!! html_entity_decode($value) !!}
    </div>
    <span class="input-text-error"></span>
</div>
@push('scripts')
    @vite('resources/shared/js/editor.js')
@endpush
