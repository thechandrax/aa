<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Quiz level settings') }}" :dateFilter="false" :buttons="$buttons" />
        <x-admin::table :columns="$columns" :data="$levels" :is_pagination="false" />
        <x-admin::modal modalId="edit_quiz_ranking_level" title="Edit Quiz Ranking Level">
            <form class="form-submit-edit" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-admin::text-input-group name="title" label="Title" placeholder="Intermediate" />
                    <x-admin::text-input-group name="min_score" label="Minimum Score" placeholder="50" />
                    <x-admin::text-input-group name="max_score" label="Minimum Score" placeholder="100" />
                </div>
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button>
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
        <x-admin::modal modalId="create-quiz-ranking-level-modal" title="Add Quiz Ranking Level">
            <form class="form-submit-edit" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-admin::text-input-group name="title" label="Title" placeholder="Intermediate" />
                    <x-admin::text-input-group name="min_score" label="Minimum Score" placeholder="50" />
                    <x-admin::text-input-group name="max_score" label="Minimum Score" placeholder="100" />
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
