<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Create Question With AI For the Contest' . $contest->title) }}"
            :buttons="$buttons" :isFilterable="false" />

        <div class="tabs space-y-4">
            <form action="{{ route('admin.contests.questions.store.ai', $contest) }}" method="POST"
                class="form-submit-add">
                @csrf
                <input type="hidden" name="locale" value="en">
                <div class="mt-4">
                    <div
                        class="w-full md:w-3/4 border border-neutral-30 rounded dark:border-neutral-500 flex flex-col gap-4 p-4 xl:p-6 mx-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="input-group">
                                <x-admin::label for="question_type">
                                    {{ __('Question Type') }}
                                </x-admin::label>
                                <x-admin::select-option class="select-2" name="question_type" id="question_type">
                                    @foreach (\App\Enums\QuestionTypeEnum::cases() as $type)
                                        <option value="{{ $type->value }}" @selected($type->value == old('question_type', \App\Enums\QuestionTypeEnum::MULTIPLE_CHOICE->value))>
                                            {{ $type->label() }}
                                        </option>
                                    @endforeach
                                </x-admin::select-option>
                                <x-admin::input-error name="question_type" />
                            </div>
                            <x-admin::text-input-group name="question_count"
                                placeholder="{{ __('Enter Question Count') }}" label="Question Count" type="number" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-admin::text-input-group name="time_limit" placeholder="{{ __('Enter Time Limit') }}"
                                label="Time Limit (in minutes)" type="number" />
                            <x-admin::text-input-group name="score" label="Score"
                                placeholder="{{ __('Enter Score') }}" type="number" />
                        </div>
                        <x-admin::textarea-group name="topic_details"
                            label="{{ 'Give Subtopic with details for this ' . $contest->category->title . ' topic' }}"
                            placeholder="{{ __('Enter Topic Details') }}" id="topic_details" />
                    </div>
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button type="submit">
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </div>

    </div>
    @push('scripts')
        @vite('resources/admin/js/contest/question.js')
    @endpush
</x-admin-app-layout>
