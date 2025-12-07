@switch($key)
    @case('email')
        <x-admin::text-input-group name="{{ $name }}" type="email" label="{{ __(snackCaseToNormalWord($key)) }}"
            value="{{ $value }}" />
    @break

    @case('phone')
        <x-admin::phone-number-input-group name="{{ $name }}" label="{{ __(snackCaseToNormalWord($key)) }}"
            value="{{ $value }}" />
    @break

    @case('description')
        <x-admin::textarea-group name="{{ $name }}" label="{{ __(snackCaseToNormalWord($key)) }}"
            value="{{ $value }}" />
    @break

    @case('is_show')
        <div class="input-group">
            <x-admin::label for="{{ $name }}">
                {{ __(snackCaseToNormalWord($key)) }}
            </x-admin::label>
            <x-admin::switch name="{{ $name }}" label="{{ __(snackCaseToNormalWord($key)) }}"
                value="{{ $value }}" :types="[['label' => 'No', 'value' => 0], ['label' => 'Yes', 'value' => 1]]" />
        </div>
    @break

    @case('icon')
        <div class="input-group">
            <x-admin::label for="{{ $name }}">
                {{ __(snackCaseToNormalWord($key)) }}
            </x-admin::label>
            <x-admin::icon-picker name="{{ $name }}" value="{{ $value }}" />
        </div>
    @break

    @case('image')
        <div class="input-group">
            <x-admin::label for="{{ $key }}">
                {{ __(snackCaseToNormalWord($key)) }}
            </x-admin::label>
            <x-admin::file-uploader id="{{ $key }}" :value="$value" :image_preview="true" name="{{ $key }}"
                label="Thumbnail" />
            <x-admin::input-error name="{{ $key }}" />
        </div>
    @break

    @case('gallery')
        <div class="input-group">
            <x-admin::label for="{{ $key }}">
                {{ __(snackCaseToNormalWord($key)) }}
            </x-admin::label>
            <input type="text" id="gallery" name="{{ $name }}" value="{{ $value }}" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4" id="gallery_container">
                @if ($value)
                    @foreach (json_decode($value) as $image)
                        <div
                            class="w-full cursor-pointer relative flex items-center justify-center border border-neutral-30 dark:border-neutral-500 p-4 h-[200px] rounded-md">
                            <img src="{{ $image->url }}" alt="" class="w-full h-full" />
                            <i data-id="{{ $image->id }}"
                                class="remove-file ph ph-trash text-24 text-red-500 absolute top-2 right-2 cursor-pointer"></i>
                        </div>
                    @endforeach
                @endif
                <button id="add_gallery_image" data-input="gallery" data-preview="gallery_container" type="button"
                    class="w-full cursor-pointer flex items-center justify-center border border-neutral-30 dark:border-neutral-500 p-4 h-[200px] rounded-md">
                    <i class="ph ph-plus"></i>
                    <span>{{ __('Add Image') }}</span>
                </button>
            </div>
            <x-admin::input-error name="gallery" />
        </div>
    @break

    @case('count')
    @case('limit')
        <x-admin::number-input-group name="{{ $name }}" :with_currencySymbol="false"
            label="{{ __(snackCaseToNormalWord($key)) }}" value="{{ $value }}" />
    @break

    @case('embed_link')
        <x-admin::text-input-group name="{{ $name }}" class="embedded-input" :with_currencySymbol="false"
            label="{{ __(snackCaseToNormalWord($key)) }}" value="{{ $value }}" />
    @break


@break

@case('content')
    <x-admin::editor name="{{ $name }}" label="{{ __(snackCaseToNormalWord($key)) }}"
        value="{{ $value }}" />
@break

@default
    <x-admin::text-input-group name="{{ $name }}" label="{{ __(snackCaseToNormalWord($key)) }}"
        value="{{ $value }}" />
@break

@endswitch
