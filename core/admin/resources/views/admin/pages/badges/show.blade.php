<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Badge Details') }}" :buttons="$buttons" :isFilterable="false" />

        <div class="mt-4">
            <div
                class="w-full md:w-3/4 border border-neutral-30 rounded dark:border-neutral-500 flex flex-col gap-4 p-4 xl:p-6 mx-auto">
                <div>
                    <x-admin::label>
                        {{ __('Title') }}
                    </x-admin::label>
                    <div class="text-gray-800 dark:text-gray-200">
                        {{ $badge->title }}
                    </div>
                </div>
                <div>
                    <x-admin::label>
                        {{ __('Icon Image') }}
                    </x-admin::label>
                    @if ($badge->icon)
                        <img src="{{ asset($badge->icon) }}" alt="{{ $badge->title }}"
                            class="w-20 h-20 object-cover rounded">
                    @else
                        <span class="text-gray-500">{{ __('No Image') }}</span>
                    @endif
                </div>
                <div>
                    <x-admin::label>
                        {{ __('Description') }}
                    </x-admin::label>
                    <div class="text-gray-800 dark:text-gray-200">
                        {{ $badge->description }}
                    </div>
                </div>
                @php
                    $criteria = $badge->criteria;
                @endphp
                <div>
                    <x-admin::label>
                        {{ __('Criteria Type') }}
                    </x-admin::label>
                    <div class="text-gray-800 dark:text-gray-200">
                        {{ $criteria['type'] ?? '-' }}
                    </div>
                </div>
                <div>
                    <x-admin::label>
                        {{ __('Criteria Value') }}
                    </x-admin::label>
                    <div class="text-gray-800 dark:text-gray-200">
                        {{ $criteria['value'] ?? '-' }}
                    </div>
                </div>
                <div>
                    <x-admin::label>
                        {{ __('Status') }}
                    </x-admin::label>
                    <div class="text-gray-800 dark:text-gray-200">
                        {{ $badge->status }}
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="link" :href="route('admin.badges.index')">
                    {{ __('Back') }}
                </x-admin::primary-button>
            </div>
        </div>
    </div>
</x-admin-app-layout>
