@props(['user'])
<form id="subtract-money-form" action="{{ route('admin.users.subtract-balance', $user) }}" method="POST"
    class="form-submit-add">
    @csrf
    <x-admin::text-input-group name="amount" label="Amount" placeholder="Enter Amount" />

    <div class="flex gap-4 mt-4">
        <x-admin::primary-button type="submit">
            {{ __('Subtract Money') }}
        </x-admin::primary-button>
    </div>
</form>
