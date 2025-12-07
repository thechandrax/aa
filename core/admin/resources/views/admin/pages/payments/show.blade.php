<x-admin-app-layout>

    <div class="white-box grow">
        <x-admin::page-header :title="__('Payment Details')" :isFilterable="false" :buttons="$buttons" />
        <div class="flex flex-col lg:flex-row">
            <ul class="s-text flex-1">
                <li
                    class="border-y border-neutral-30 flex justify-between items-center dark:border-neutral-500 md:border-r">
                    <span class="p-5 inline-block">{{ __('User Name') }}</span>
                    <span class="p-5 inline-block">{{ $payment?->user?->full_name }}</span>
                </li>
                <li
                    class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500 md:border-r">
                    <span class="p-5 inline-block">{{ __('Email') }}</span>
                    <span class="p-5 inline-block">{{ $payment?->user?->email }}</span>
                </li>
                @if ($payment->paymentMethod->type == 'manual')
                    @foreach ($payment->meta as $field)
                        <li
                            class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500 md:border-r">
                            <span class="p-5 inline-block">{{ $field['level'] }}</span>
                            <span class="p-5 inline-block">
                                @if ($field['type'] == 'image')
                                    <a href="{{ $field['value'] }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $field['value'] }}" alt="" class="w-10 h-10 object-cover">
                                    </a>
                                @elseif ($field['type'] == 'file')
                                    <a href="{{ $field['value'] }}" target="_blank"
                                        class="text-primary">{{ __('Download') }}</a>
                                @else
                                    {{ $field['value'] }}
                                @endif
                            </span>
                        </li>
                    @endforeach
                @endif
            </ul>
            <ul class="s-text flex-1">
                <li
                    class="max-lg:border-b lg:border-y border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('Amount') }}</span>
                    <span class="inline-block px-5">{{ amountWithSymbol(Number::format($payment->amount)) }}</span>
                </li>
                <li class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('Payment Identifier') }}</span>
                    <span class="p-5 inline-block">{{ $payment->payment_identifier }}</span>
                </li>
                <li class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('Charge') }}</span>
                    <span class="p-5 inline-block">{{ amountWithSymbol(Number::format($payment->charge)) }}</span>
                </li>
                <li class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('Currency') }}</span>
                    <span class="p-5 inline-block">{{ $payment->currency }}</span>
                </li>
                <li class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('Rate') }}</span>
                    <span
                        class="p-5 inline-block">{{ amountWithSymbol(currencyRate($payment->currency, defaultCurrency()->code), $payment->currency) }}</span>
                </li>
                <li class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('After Rate Conversion') }}</span>
                    <span class="p-5 inline-block">{{ amountWithSymbol(Number::format($payment->payable)) }}</span>
                </li>
                <li class="border-b border-neutral-30 flex justify-between items-center dark:border-neutral-500">
                    <span class="p-5 inline-block">{{ __('Status') }}</span>
                    <span class="inline-block px-5">
                        <span class="status {{ $payment->status->color() }}">{{ $payment->status->label() }}</span>
                    </span>
                </li>
            </ul>


        </div>
        @if ($payment->isPending())
            <div class="flex justify-end mt-4 gap-4">
                <x-admin::primary-button type="button" data-action="{{ route('admin.payments.accept', $payment) }}"
                    data-status="{{ \App\Enums\PaymentStatusEnum::PAID->value }}" class="btn-success handle-action">
                    {{ __('Approve') }}
                </x-admin::primary-button>
                <x-admin::primary-button type="button" data-action="{{ route('admin.payments.cancel', $payment) }}"
                    data-status="{{ \App\Enums\PaymentStatusEnum::CANCELLED->value }}" class="btn-error handle-action">
                    {{ __('Reject') }}
                </x-admin::primary-button>
            </div>
        @endif
    </div>
    @push('scripts')
        @vite('resources/admin/js/payments/details.js')
    @endpush
</x-admin-app-layout>
