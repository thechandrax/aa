{{-- <button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button> --}}
@props(['href' => null, 'type' => 'submit', 'modalTarget' => null])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn-error']) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => $type, 'class' => 'btn-error']) }}
        @if ($modalTarget) data-modal-target="{{ $modalTarget }}" @endif>
        <span class="btn-spinner hidden">
            <i class="ph ph-spinner gap-2 animate-spin"></i> Loading...
        </span>
        <div class="btn-text"> {{ $slot }} </div>
    </button>
@endif
