@props(['user'])
<form id="add-money-form" action="{{ route('admin.users.add-balance', $user) }}" method="POST" class="form-submit-add">
    @csrf
    <x-admin::text-input-group name="coins" label="Coins" placeholder="500" type="number" />
    <div class="flex gap-4 mt-4">
        <x-admin::primary-button type="submit">
            {{ __('Add Money') }}
        </x-admin::primary-button>
    </div>
</form>
