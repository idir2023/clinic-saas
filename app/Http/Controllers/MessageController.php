<?php
namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $user = auth()->user();
        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id
                    ? $message->receiver_id
                    : $message->sender_id;
            });

        $conversationUsers = collect();
        foreach ($conversations as $userId => $msgs) {
            $otherUser = User::find($userId);
            if ($otherUser) {
                $unreadCount = $msgs->where('receiver_id', $user->id)
                    ->whereNull('read_at')
                    ->count();
                $conversationUsers->push([
                    'user' => $otherUser,
                    'last_message' => $msgs->first(),
                    'unread_count' => $unreadCount,
                ]);
            }
        }

        $conversationUsers = $conversationUsers->sortByDesc(function ($c) {
            return $c['last_message']->created_at;
        });

        $availableUsers = User::where('id', '!=', $user->id)
            ->where('is_active', true)
            ->role(['Admin', 'Doctor'])
            ->get();

        return view('messages.index', compact('conversationUsers', 'availableUsers'));
    }

    public function conversation(User $otherUser)
    {
        $user = auth()->user();

        Message::where('sender_id', $otherUser->id)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::conversation($user->id, $otherUser->id)
            ->with(['sender', 'receiver'])
            ->get();

        return view('messages.conversation', compact('messages', 'otherUser'));
    }

    public function getConversation(User $otherUser)
    {
        $user = auth()->user();

        Message::where('sender_id', $otherUser->id)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::conversation($user->id, $otherUser->id)
            ->with(['sender', 'receiver'])
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'body' => $msg->body,
                    'attachment' => $msg->attachment,
                    'attachment_name' => $msg->attachment_name,
                    'created_at' => $msg->created_at->diffForHumans(),
                    'is_mine' => $msg->sender_id === auth()->id(),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body' => 'required_without:attachment|string|max:5000',
            'attachment' => 'nullable|file|max:10240|mimes:jpg,png,pdf,doc,docx,txt',
        ]);

        $data = [
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body' => $request->body ?? '',
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('messages/' . auth()->id(), 'public');
            $data['attachment'] = $path;
            $data['attachment_name'] = $file->getClientOriginalName();
            $data['attachment_type'] = $file->getClientMimeType();
        }

        $message = Message::create($data);

        $receiver = User::find($request->receiver_id);
        $this->notificationService->newMessage($message);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'body' => $message->body,
                'attachment' => $message->attachment ? Storage::url($message->attachment) : null,
                'attachment_name' => $message->attachment_name,
                'created_at' => $message->created_at->diffForHumans(),
                'is_mine' => true,
            ],
        ]);
    }

    public function getUnreadCount()
    {
        $count = Message::where('receiver_id', auth()->id())
            ->whereNull('read_at')
            ->count();
        return response()->json(['count' => $count]);
    }

    public function getContacts()
    {
        $user = auth()->user();
        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id
                    ? $message->receiver_id
                    : $message->sender_id;
            });

        $contacts = collect();
        foreach ($conversations as $userId => $msgs) {
            $otherUser = User::find($userId);
            if ($otherUser) {
                $contacts->push([
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'avatar' => $otherUser->avatar,
                    'last_message' => $msgs->first()->body,
                    'last_time' => $msgs->first()->created_at->diffForHumans(),
                    'unread' => $msgs->where('receiver_id', $user->id)->whereNull('read_at')->count(),
                ]);
            }
        }

        return response()->json([
            'contacts' => $contacts->sortByDesc('last_time')->values(),
        ]);
    }
}
