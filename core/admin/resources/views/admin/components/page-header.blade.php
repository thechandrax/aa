@props([
    'title' => 'Table',
    'tab_buttons' => [],
    'buttons' => [],
    'isFilterable' => true,
    'dateFilter' => true,
])

<div class="flex justify-between items-center gap-4 flex-wrap mb-4 xl:mb-6">
    @if (isset($tab_buttons) && count($tab_buttons) > 0)
        <div
            class="flex flex-wrap gap-3 p-1 rounded-lg md:rounded-full border border-neutral-30 dark:border-neutral-500 relative">
            @php
                $queryParams = extractQueryParams($tab_buttons);
            @endphp
            @foreach ($tab_buttons as $tab_button)
                <a href="{{ $tab_button['link'] }}"
                    class="px-4 relative z-[3] py-2 flex items-center gap-2 text-sm rounded-full {{ isSameUrlForQueryParams(request()->fullUrl(), $tab_button['link'], $queryParams) ? 'text-neutral-0 bg-primary' : '' }}">{{ $tab_button['label'] }}</a>
            @endforeach
        </div>
    @else
        <p class="m-text font-medium">{{ $title }}</p>
    @endif
    <div class="flex gap-4 items-center flex-wrap grow justify-end">
        @if ($isFilterable)
            @php
                $dateRange = request('start_date', '') . ' - ' . request('end_date', '');
            @endphp
            <form class="search-form">
                <input type="text" value="{{ request('search') }}" name="search" id="search" placeholder="{{ __('Search') }}" />
                <button type="button" id="table-header-search-btn">
                    <i class="ph ph-magnifying-glass text-lg"></i>
                </button>
            </form>
            @if ($dateFilter)
                <div class="flex items-center gap-3">
                    <span class="text-sm max-md:hidden">{{ __('Date Range') }}: </span>
                    <input type="text" value="{{ $dateRange }}" class="datepicker" id="date-range" />
                </div>
            @endif
        @endif
        @foreach ($buttons as $button)
            @if ($button['type'] == 'link')
                <a href="{{ $button['link'] }}"
                    @if (isset($button['target'])) target="{{ $button['target'] }}" @endif
                    class="btn-primary outlined {{ isset($button['style']) ? $button['style'] : '' }}">
                    <i class="{{ $button['icon'] }}"></i>
                    <span class="text-xs font-medium">{{ $button['label'] }}</span>
                </a>
            @elseif ($button['type'] == 'modal')
                <button data-modal-target="{{ $button['id'] }}"
                    data-row="{{ isset($button['row']) ? $button['row'] : '' }}" data-action="{{ $button['href'] }}"
                    type="button"
                    class="btn-primary outlined set-create-modal-form-data {{ isset($button['style']) ? $button['style'] : '' }}">
                    <i class="{{ $button['icon'] }}"></i>
                    <span class="text-xs font-medium">{{ $button['label'] }}</span>
                </button>
            @endif
        @endforeach
        @if ($isFilterable)
            <a href="{{ url()->current() }}" class="btn-primary">
                <i class="ph ph-arrows-counter-clockwise text-xs"></i>
            </a>
        @endif
    </div>
</div>
