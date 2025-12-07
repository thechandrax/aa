<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Edit Quiz') }}" :buttons="$buttons" :isFilterable="false" />
        <div x-data="langData()" x-init="languages = {{ json_encode($languages) }};
        locals = {{ json_encode($quiz->translations) }};
        locals.map(lang => lang.level = languages.find(l => l.code == lang.locale).name);" class="mt-4">
            <form action="{{ route('admin.quizzes.update', $quiz) }}" method="POST" class="form-submit-edit">
                @csrf
                @method('PUT')
                <div class="w-full grid grid-cols-1 md:grid-cols-4 gap--4 xxl:gap-6">
                    <div
                        class="col-span-3 border border-neutral-30 dark:border-neutral-500 rounded p-4 xl:p-6 flex flex-col gap-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="input-group">
                                <x-admin::label for="image">
                                    {{ __('Image') }}
                                </x-admin::label>
                                <x-admin::file-uploader id="image" :value="$quiz->image" name="image" />
                                <x-admin::input-error name="image" />
                            </div>
                            <div class="input-group">
                                <x-admin::label for="banner_image">
                                    {{ __('Banner Image') }}
                                </x-admin::label>
                                <x-admin::file-uploader id="banner_image" :value="$quiz->banner_image" name="banner_image" />
                                <x-admin::input-error name="banner_image" />
                            </div>
                        </div>
                        <div class="flex items-center justify-between mb-4 xxl:mb-6">
                            <h6 class="m-text font-medium">{{ __('Select Language') }}</h6>
                            <x-admin::primary-button modalTarget="add-new-Lang" type="button" class="text-sm">
                                {{ __('Add Language') }}
                            </x-admin::primary-button>
                        </div>
                        <template x-for="(lang, index) in locals" :key="index">
                            <div class="border-t border-neutral-30 dark:border-neutral-500 pt-2 xl:pt-4 relative">
                                <div class="input-group">
                                    <x-admin::label for="title">
                                        {{ __('Title') }}
                                    </x-admin::label>
                                    <input :name="'lang[' + index + '][title]'" :value="lang.title"
                                        class="text-input" placeholder="{{ __('Enter Title') }}" />
                                    <x-admin::input-error name="title" />
                                </div>
                                <input type="hidden" :name="`lang[${index}][locale]`" :value="lang.locale">
                                <div class="input-group">
                                    <x-admin::label for="level">
                                        {{ __('Tags') }}
                                    </x-admin::label>
                                    <select class="tags-select-2" :id="'lang[' + index + '][tags]'"
                                        :name="'lang[' + index + '][tags][]'" multiple>
                                        <template x-for="tag in lang.tags" :key="tag">
                                            <option :value="tag" x-text="tag" selected></option>
                                        </template>
                                    </select>
                                    <x-admin::input-error name="tags" />
                                </div>
                                <div class="input-group">
                                    <x-admin::label for="description">
                                        {{ __('Description') }}
                                    </x-admin::label>
                                    <textarea :name="'lang[' + index + '][description]'" :value="lang.description" rows="5" class="text-input"
                                        placeholder="{{ __('Enter Description') }}"></textarea>
                                    <x-admin::input-error name="description" />
                                </div>

                                <div class="absolute top-2 right-0 flex items-center gap-2">
                                    <h6 class="m-text font-medium" x-text="lang.level"></h6>
                                    <button type="button" class="text-red-500" x-on:click="removeLang(index)">
                                        <i class="ph ph-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div
                        class="col-span-1 border border-neutral-30 dark:border-neutral-500 rounded p-4 xl:p-6 flex flex-col gap-4">
                        <div class="input-group">
                            <x-admin::label for="quiz_category_id">
                                {{ __('Select a Category') }}
                            </x-admin::label>
                            <x-admin::select-option class="select2-dynamic" name="category_id" label="Category"
                                url="{{ route('admin.quiz.category.list') }}" :value="old('category_id', $quiz->category_id)">
                                @php
                                    $selectedCategoryId = old('category_id', $quiz->category_id);
                                    $selectedCategory = $selectedCategoryId
                                        ? getModelById(\App\Models\QuizCategory::class, $selectedCategoryId)
                                        : null;
                                @endphp

                                @if ($selectedCategory)
                                    <option value="{{ $selectedCategory->id }}" selected>
                                        {{ $selectedCategory->name }}
                                    </option>
                                @endif
                            </x-admin::select-option>
                            <x-admin::input-error name="quiz_category_id" />
                        </div>
                        <div class="input-group">
                            <x-admin::label for="question_type">
                                {{ __('Quiz level') }}
                            </x-admin::label>
                            <x-admin::select-option class="select-2" name="quiz_level" id="quiz_level">
                                @foreach (\App\Enums\DifficultyLevelEnums::cases() as $type)
                                    <option value="{{ $type->value }}" @selected($type->value == old('quiz_level', \App\Enums\DifficultyLevelEnums::BEGINNER->value))
                                        @selected($type->value == $quiz->quiz_level->value)>
                                        {{ $type->label() }}
                                    </option>
                                @endforeach
                            </x-admin::select-option>
                            <x-admin::input-error name="quiz_level" />
                        </div>
                        <div class="input-group">
                            <x-admin::label for="is_free">{{ __('Is free?') }}</x-admin::label>
                            <x-admin::switch name="is_free" :value="$quiz->is_free" :types="[['label' => 'No', 'value' => 0], ['label' => 'Yes', 'value' => 1]]" />
                        </div>
                        <div id="point_to_pass">
                            <x-admin::text-input-group name="point_to_pass" :value="$quiz->point_to_pass" label="Enrollment Point"
                                placeholder="50" />
                        </div>
                        <div class="input-group">
                            <x-admin::label for="has_level">{{ __('You will add level?') }}</x-admin::label>
                            <x-admin::switch name="has_level" :value="$quiz->has_level" :types="[['label' => 'No', 'value' => 0], ['label' => 'Yes', 'value' => 1]]" />
                        </div>
                        <div class="input-group">
                            <x-admin::label for="status">{{ __('Status') }}</x-admin::label>
                            <x-admin::switch :value="$quiz->status" name="status" value="active" :types="[
                                ['label' => 'Inactive', 'value' => 'inactive'],
                                ['label' => 'Active', 'value' => 'active'],
                            ]" />
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <x-admin::primary-button type="submit">
                                {{ __('Save') }}
                            </x-admin::primary-button>
                        </div>
                    </div>
                </div>

            </form>
            <x-admin::modal modalId="add-new-Lang" title="Add new Language">
                <form class="add-new-Lang" method="POST">
                    <div class="input-group">
                        <x-admin::label for="question_type">
                            {{ __('Select Language') }}
                        </x-admin::label>
                        <x-admin::select-option class="select-2" name="lang" id="lang">
                            @foreach ($languages as $language)
                                <option value="{{ $language->code }}" @selected($language->code == old('lang'))>
                                    {{ $language->name }}
                                </option>
                            @endforeach
                        </x-admin::select-option>
                        <x-admin::input-error name="lang" />
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <x-admin::primary-button type="button" x-on:click="addNewLang()">
                            {{ __('Save') }}
                        </x-admin::primary-button>
                    </div>
                </form>
            </x-admin::modal>
        </div>
    </div>
    @push('scripts')
        @vite('resources/admin/js/quiz/quiz.js')
    @endpush
</x-admin-app-layout>
