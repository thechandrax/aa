<x-admin-app-layout>
    @section('title', __('Update - ' . config('application_info.company_info.name')))
    <div class="white-box">
        <x-admin::page-header title="{{ __('System Update') }}" :isFilterable="false" />
        @if ($response['is_update_available'] ?? false)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg shadow mb-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-yellow-800 dark:text-yellow-300">
                            {{ __('A new update is available!') }}
                        </h3>
                        <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-400">
                            {{ __('Please make sure to back up your data before updating.') }}
                        </p>
                    </div>
                    <div class="ml-4">
                        <form action="{{ route('admin.extras.check-for-update') }}" method="POST" class="form-submit-add">
                            @csrf
                            <input type="hidden" name="file_url" value="{{ $response['file_path'] ?? '' }}">
                            <x-admin::primary-button type="submit">
                                {{ __('Check for Update') }}
                            </x-admin::primary-button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-lg shadow mb-6">
                <div class="flex items-start">
                    <div>
                        <h3 class="text-sm font-semibold text-green-800 dark:text-green-300">
                            {{ __('You are up to date!') }}
                        </h3>
                        <p class="mt-1 text-sm text-green-700 dark:text-green-400">
                            {{ __('No new updates available at this moment.') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
        <div class="lg:max-w-3xl xxl:max-w-4xl 3xl:max-w-5xl mx-auto">
            <!-- single version -->
            @forelse ($response['update_logs'] ?? [] as $log)
                <div class="flex flex-col md:flex-row justify-between relative mb-6">
                    <div class="update-timeline">
                        <span class="status n10 bg-neutral-10 dark:bg-neutral-900 text-black dark:text-white">
                            v{{ $log['client_version'] }}
                        </span>
                        <p class="text-xs mt-4 text-neutral-700 dark:text-neutral-300">
                            Released on {{ \Carbon\Carbon::parse($log['created_at'])->format('M d, Y') }}
                        </p>
                    </div>

                    <div class="max-w-[572px] w-full">
                        <div class="relative overflow-hidden text-sm font-normal flex flex-col gap-4 lg:gap-6 pb-6">
                            <div
                                class="cursor-pointer group bg-primary/5 dark:bg-primary/10 rounded-xl border border-neutral-200 dark:border-neutral-700 transition-colors">
                                <div>
                                    <div class="px-4 py-4 md:px-5 xl:px-6  text-neutral-800 dark:text-neutral-100">
                                        {!! $log['changelog'] !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="white-box bg-white dark:bg-neutral-900 text-center py-10 rounded-lg shadow-sm">
                    <p class="text-neutral-600 dark:text-neutral-300 text-sm">{{ __('No updates found') }}</p>
                </div>
            @endforelse
        </div>
    </div>

</x-admin-app-layout>
