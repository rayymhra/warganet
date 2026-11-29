<?php
namespace App\Http\Controllers;
use App\Models\{Conversation, Message, Notification};
use Illuminate\Http\Request;

class ConversationController extends Controller {
    private function guard(Request $r, Conversation $c): void {
        abort_unless(config('warganet.chat_enabled'), 404);
        abort_unless(in_array($r->user()->id, [$c->resident_id, $c->vendor_user_id], true), 403, 'Percakapan ini bukan milik Anda.');
    }

    public function show(Request $r, Conversation $conversation) {
        $this->guard($r, $conversation);
        $conversation->load('messages.sender', 'business', 'resident', 'vendor');
        Message::where('conversation_id', $conversation->id)->where('sender_id', '!=', $r->user()->id)->whereNull('read_at')->update(['read_at' => now()]);
        $vendor = $r->user()->role === 'vendor';
        return view('chat.show', ['c' => $conversation, 'me' => $r->user(),
            'backUrl' => $vendor ? '/vendor/pokes' : '/resident/pokes',
            'postUrl' => ($vendor ? '/vendor' : '/resident') . "/conversations/{$conversation->id}/messages"]);
    }

    public function send(Request $r, Conversation $conversation) {
        $this->guard($r, $conversation);
        $d = $r->validate(['body' => 'required|string|max:1000']);
        Message::create(['conversation_id' => $conversation->id, 'sender_id' => $r->user()->id, 'body' => $d['body']]);

        $to = $r->user()->id === $conversation->resident_id ? $conversation->vendor_user_id : $conversation->resident_id;
        $already = Notification::where('user_id', $to)->where('type', 'new_message')->where('related_id', $conversation->id)->whereNull('read_at')->exists();
        if (!$already) {
            Notification::create(['user_id' => $to, 'type' => 'new_message', 'related_id' => $conversation->id, 'related_type' => 'conversation',
                'title' => 'Pesan baru', 'message' => $r->user()->name . ' mengirim pesan di percakapan ' . $conversation->business->name . '.']);
        }
        return redirect()->back();
    }
}
