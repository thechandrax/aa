<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Jobs\SubscriberNotificationJob;
use App\Models\NotificationTemplate;
use App\Models\Subscription;
use App\Services\ModalIndexQuey;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        adminUserHasPermission('read');
        $buttons = [
            [
                'label' => __('Send Mail'),
                'link' => route('admin.subscriptions.create'),
                'type' => 'link',
                'icon' => 'ph ph-send',
            ],
        ];

        $subscriptions = ModalIndexQuey::get(Subscription::query());

        $columns = [
            [
                'label' => __('Email'),
                'key' => 'email',
                'header_class' => 'lg:w-[200px]',
            ],
            [
                'label' => __('Subscribed At'),
                'key' => 'created_at',
                'render' => fn ($subscription) => $subscription->created_at->format('d-m-Y'),
            ],
            [
                'label' => __('Action'),
                'render' => function ($subscription) {
                    $action_buttons = [
                        [
                            'label' => __('Delete'),
                            'icon' => 'ph ph-trash',
                            'type' => 'delete',
                            'href' => route('admin.subscriptions.destroy', $subscription->id),
                        ],
                    ];

                    return view('admin.components.table-action', compact('action_buttons'))->render();
                },
            ],
        ];

        return view('admin.pages.subscription.page', compact('subscriptions', 'columns', 'buttons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        adminUserHasPermission('read');

        $buttons = [
            [
                'label' => __('Back'),
                'icon' => 'ph ph-arrow-left',
                'type' => 'link',
                'link' => route('admin.subscriptions.index'),
            ],
        ];

        $notification_templates = NotificationTemplate::where('type', '!=', NotificationType::DEFAULT)->select('id', 'name')->get();

        return view('admin.pages.subscription.create', compact('buttons', 'notification_templates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'template_id' => 'nullable|exists:notification_templates,id',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        if (! $request->template_id && ! $request->subject && ! $request->message) {
            return response()->json(['message' => __('Please enter subject and message or select email template')], 422);
        }

        $subject = $request->subject;

        $message = inputSanitize($request->message);

        if ($request->template_id) {
            $template = NotificationTemplate::find($request->template_id);

            if (! $template) {
                return response()->json(['message' => __('Template not found')], 422);
            }

            $template_bodies = $template->bodies()->where('channel', 'email')->first();

            if (! $template_bodies) {
                return response()->json(['message' => __('Template not found')], 422);
            }

            $subject = $template_bodies->subject;

            $message = $template_bodies->body;
        }

        if (! $subject || ! $message) {
            return response()->json(['message' => __('Please enter subject and message')], 422);
        }

        $count = Subscription::count();

        if (! $count) {
            return response()->json(['message' => __('No subscriber found')], 422);
        }

        SubscriberNotificationJob::dispatch($subject, $message);

        return response()->json(['message' => __('Email sent successfully')]);
    }

    /**
     * Display the specified resource.
     */
    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->back()->withSuccess(__('Subscriber deleted successfully'));
    }
}
