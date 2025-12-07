<x-admin-app-layout>
    <div class="white-box">
        <x-admin::page-header title="{{ __('Prizes') }}" :buttons="$buttons" />
        <form action="{{ route('admin.contests.prizes.update-rank', $contest) }}" method="POST" class="form-submit-edit">
            @csrf
            @method('PUT')
            <div x-data="metaAdd()" x-init="selectedItems = {{ json_encode($prizes) }};
            contest = {{ json_encode($contest) }};" class="n10-box mt-4">
                <ul class="flex flex-col gap-3 h-full p-1 "
                    :class="isDragging ? 'bg-primary/10 border-primary border-dashed' : 'border-transparent'"
                    @dragover="allowDrop($event)" @drop="handleDrop($event)">
                    <template x-for="(item, index) in selectedItems" :key="index">
                        <li draggable="true" @dragstart="startDrag($event, 'selected', index)" @dragend="endDrag"
                            @dragover="allowDrop($event)" @drop="handleDrop($event, index)"
                            class="dd-item flex justify-between items-center bg-neutral-0 dark:bg-neutral-904"
                            :key="index">
                            <div
                                class="grid grid-cols-2 sm:grid-cols-4 gap-3 w-full py-3 px-4 border border-neutral-30 dark:border-neutral-500 rounded-md">
                                <div class="flex items-center gap-3 dd-handle">
                                    <button class="f-center text-xl cursor-pointer">
                                        <i class="ph ph-dots-six-vertical"></i>
                                    </button>
                                    <span class="capitalize" x-text="item.name"></span>
                                </div>
                                <div class="flex items-center sm:justify-center capitalize text-sm max-sm:justify-end"
                                    x-text="item.amount">
                                </div>
                                <div class="flex items-center sm:justify-center capitalize text-sm max-sm:justify-end"
                                    x-text="item.rank">
                                </div>
                                <input type="hidden" :value="item.id" :name="`prizes[${index}][id]`">
                                <input type="hidden" :value="index" :name="`prizes[${index}][order]`">
                                <div class="flex justify-end items-center">
                                    <button type="button"class="set-edit-modal-form-data"
                                        :data-row="JSON.stringify(item)"
                                        :data-action="`/admin/contests/${contest.id}/prizes/${item.id}`"
                                        data-modal-target="edit-prize-modal">
                                        <i class="ph ph-pencil text-lg"></i>
                                    </button>
                                    <button type="button" class="delete-item-action"
                                        :data-action="`/admin/contests/${contest.id}/prizes/${item.id}`">
                                        <i class="ph ph-trash text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-admin::primary-button type="submit">
                    {{ __('Save') }}
                </x-admin::primary-button>
            </div>
        </form>
        <x-admin::modal modalId="create-prize-modal" title="Add new Prize">
            <form class="form-submit-add" method="POST">
                @csrf
                <x-admin::text-input-group name="name" label="Name" placeholder="Prize Name" />
                <x-admin::text-input-group name="amount" type="number" label="Amount" placeholder="5000 (coins)" />
                <x-admin::text-input-group name="rank" type="number" label="Rank" placeholder="1" />
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button type="submit">
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
        <x-admin::modal modalId="edit-prize-modal" title="Edit new Prize">
            <form class="form-submit-edit" method="POST">
                @csrf
                <x-admin::text-input-group name="name" label="Name" placeholder="Prize Name" />
                <x-admin::text-input-group name="amount" type="number" label="Amount" placeholder="5000 (coins)" />
                <x-admin::text-input-group name="rank" type="number" label="Rank" placeholder="1" />
                <div class="flex items-center justify-end mt-4">
                    <x-admin::primary-button type="submit">
                        {{ __('Save') }}
                    </x-admin::primary-button>
                </div>
            </form>
        </x-admin::modal>
    </div>
    @push('scripts')
        @vite('resources/admin/js/contest/prize-list.js')
    @endpush
</x-admin-app-layout>
