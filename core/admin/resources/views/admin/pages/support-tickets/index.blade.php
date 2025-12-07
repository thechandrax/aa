<x-admin-app-layout>
    <div class="flex justify-between items-center mb-4 xxl:mb-6">
        <p class="l-text font-medium">{{ __('Support Tickets') }}</p>
        <div>
            <x-admin::primary-button href="{{ route('admin.support-tickets.chats') }}">
                <i class="ph ph-chat"></i>
                <span class="text-xs font-medium">{{ __('Recent Ticket Chats') }}</span>
            </x-admin::primary-button>
            <x-admin::primary-button type="button" modalTarget="create-ticket-modal">
                <i class="ph ph-plus"></i>
                <span class="text-xs font-medium">{{ __('Create Support Ticket') }}</span>
            </x-admin::primary-button>
        </div>
        <x-admin::modal modalId="create-ticket-modal" title="Create New Support Ticket">
            <form class="form-submit-add" method="POST" action="{{ route('admin.support-tickets.ticket-store') }}">
                @csrf
                <div>
                    <x-admin::text-input-group name="subject" label="Subject"
                        placeholder="{{ __('Enter Your Subject') }}" />
                </div>
                <div>
                    <x-admin::label for="user_id">{{ __('Select User') }}</x-admin::label>
                    <x-admin::select-option name="user_id" class="select2-dynamic"
                        url="{{ route('admin.support-tickets.users') }}" placeholder="{{ __('Select a User') }}">
                    </x-admin::select-option>
                    <x-admin::input-error :errors="$errors" name="user_id" />
                </div>
                <div>
                    <x-admin::label for="priority">{{ __('Select Priority') }}</x-admin::label>
                    <x-admin::select-option name="priority" class="select-2"
                        placeholder="{{ __('Select ticket priority') }}">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </x-admin::select-option>
                    <x-admin::input-error :errors="$errors" name="priority" />
                </div>
                <x-admin::textarea-group name="message" label="Message" placeholder="{{ __('Enter Your Message') }}" />
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button>
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
    </div>
    <div class="white-box">
        <x-admin::page-header :tab_buttons="$tab_buttons" />
        <x-admin::table :columns="$columns" :data="$support_tickets" />
    </div>
</x-admin-app-layout>
