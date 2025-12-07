<?php

namespace App\Http\Controllers\Admin\SupportTicket;

use App\Enums\SupportTicketStatusEnum;
use App\Facades\Flash;
use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Services\ModalIndexQuey;
use App\Traits\MediaUploader;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportTicketController extends Controller
{
    use MediaUploader;

    public function index()
    {
        adminUserHasPermission(permission: 'read');

        $tab_buttons = [
            [
                'label' => __('All Tickets'),
                'link' => route('admin.support-tickets.index'),
            ],
            [
                'label' => __('Open'),
                'link' => route('admin.support-tickets.index', ['status' => SupportTicketStatusEnum::OPEN]),
            ],
            [
                'label' => __('Replied'),
                'link' => route('admin.support-tickets.index', ['status' => SupportTicketStatusEnum::REPLIED]),
            ],
            [
                'label' => __('Close'),
                'link' => route('admin.support-tickets.index', ['status' => SupportTicketStatusEnum::CLOSE]),
            ],
        ];

        $support_tickets = ModalIndexQuey::get(
            SupportTicket::query(),
            ['user:id,first_name,last_name,avatar']
        );

        $columns = [
            [
                'label' => __('Subject'),
                'key' => 'track',
                'header_class' => 'lg:w-[200px]',
                'render' => function ($support_ticket) {
                    return '<p class="s-text font-medium">'.$support_ticket->subject.'</p>';
                },
            ],
            [
                'label' => __('Supported By'),
                'key' => 'first_name',
                'header_class' => 'lg:w-[200px]',
                'is_sortable' => true,
                'render' => function ($support_ticket) {
                    return '<a href="'.route('admin.users.edit', ['user' => $support_ticket->user->id]).'" class="flex items-center gap-2 max-lg:justify-end">
                                <img src="'.placeAvatar($support_ticket->user->avatar, $support_ticket->user->full_name).'" width="32" height="32"
                                    class="rounded-full max-md:hidden" alt="'.$support_ticket->user->full_name.'"
                                />
                                <div class="flex flex-col justify-end">
                                    <p class="s-text font-medium">'.$support_ticket->user->full_name.'</p>
                                    <span class="text-xs">'.$support_ticket->user->full_name.'</span>
                                </div>
                            </a>';
                },
            ],
            [
                'label' => __('Priority'),
                'key' => 'priority',
                'is_sortable' => true,
                'render' => function ($support_ticket) {
                    return '<span class="status '.$support_ticket->priority->color().' capitalize">'.$support_ticket->priority->value.'</span>';
                },
            ],
            [
                'label' => __('Date'),
                'key' => 'created_at',
                'is_sortable' => true,
                'render' => function ($support_ticket) {
                    return '<p class="s-text font-medium">'.$support_ticket->created_at->format('Y-m-d H:i A').'</p>
                            <span class="text-xs">'.Carbon::parse($support_ticket->created_at)->diffForHumans().'</span>';
                },
            ],
            [
                'label' => __('Status'),
                'key' => 'status',
                'is_sortable' => true,
                'render' => function ($support_ticket) {
                    return '<span class="status '.$support_ticket->status->color().' capitalize">'.$support_ticket->status->value.'</span>';
                },
            ],
            [
                'label' => __('Action'),
                'render' => function ($support_ticket) {
                    return '<a href="'.route('admin.support-tickets.chats', ['ticket_no' => $support_ticket->ticket_no]).'" class="btn-primary outlined !py-1.5 !px-4">
                    <i class="ph ph-eye"></i>Chat</a>';
                },
            ],
        ];

        return view('admin.pages.support-tickets.index', compact('tab_buttons', 'support_tickets', 'columns'));
    }

    public function users()
    {
        $users = ModalIndexQuey::get(\App\Models\User::query(), select_columns: ['id', 'first_name', 'last_name']);

        $users->getCollection()->transform(function ($user) {
            return [
                'id' => $user->id,
                'text' => $user->full_name,
            ];
        });

        return response()->json($users);
    }

    public function storeTicket(Request $request)
    {
        adminUserHasPermission(permission: 'create');

        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'message' => 'required|string|max:1000',
            'user_id' => 'required|exists:users,id',
        ]);

        SupportTicket::create($data);

        return response()->json([
            'success' => true,
            'message' => __('Support ticket created successfully'),
            'reload' => true,
        ]);
    }

    public function store(Request $request)
    {
        adminUserHasPermission(permission: 'create');
        $request->validate([
            'ticket_no' => 'required|exists:support_tickets,ticket_no',
            'message' => 'required|string|max:1000',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|max:2048',
            'mark_resolved' => 'nullable|in:yes',
        ]);

        try {
            DB::beginTransaction();

            $supportTicket = SupportTicket::where('ticket_no', $request->ticket_no)->first();

            if ($supportTicket->status === SupportTicketStatusEnum::CLOSE) {
                throw new \Exception(__('Support ticket is already closed'));
            }

            if ($request->mark_resolved === 'yes') {
                $supportTicket->status = SupportTicketStatusEnum::CLOSE;
                $supportTicket->save();
            }

            /**
             * @var \App\Models\User $user
             */
            $user = $request->user('admin');
            $reply = $supportTicket->replies()->create([
                'message' => $request->message,
                'reply_type' => get_class($user),
                'reply_id' => $user->id,
            ]);

            if (isset($request->attachments)) {

                $attachmentsList = [];

                foreach ($request->attachments as $attachment) {
                    $attachmentsList[] = $this->upload($attachment, 'support-tickets');
                }

                $reply->attachments = $attachmentsList;
                $reply->save();
            }

            $supportTicket->updated(['status' => SupportTicketStatusEnum::REPLIED]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['message' => $th->getMessage()], 422);
        }

        return response()->json(['message' => __('Support ticket replied successfully'), 'reload' => true]);
    }

    public function show(SupportTicket $supportTicket)
    {
        adminUserHasPermission(permission: 'edit');

        return redirect()->route('admin.support-tickets.index', ['ticket_id' => $supportTicket->ticket_no]);
    }

    public function destroy(SupportTicket $supportTicket)
    {
        adminUserHasPermission(permission: 'delete');

        $supportTicket->status = SupportTicketStatusEnum::CLOSE;

        $supportTicket->save();

        Flash::success(__('Support ticket closed successfully'));

        return redirect()->route('seller.support-tickets.index');
    }

    public function supportTickets()
    {
        $support_tickets = ModalIndexQuey::get(SupportTicket::query(), ['user:id,first_name,last_name,avatar']);

        $ticket_no = request()->get('ticket_no');

        $ticket = null;

        if ($ticket_no) {
            $ticket = SupportTicket::query()->with(['replies' => fn ($q) => $q->with('reply'), 'user:id,first_name,last_name,avatar'])->where('ticket_no', $ticket_no)->first();
        }

        return view('admin.pages.support-tickets.show', compact('support_tickets', 'ticket'));
    }
}
