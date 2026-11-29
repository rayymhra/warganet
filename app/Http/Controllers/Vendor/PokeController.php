<?php
namespace App\Http\Controllers\Vendor;
use App\Http\Controllers\Controller;
use App\Models\{Poke, Conversation, Notification};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PokeController extends Controller {
    public function index(Request $r) {
        return view('vendor.pokes', ['pokes' => Poke::with('resident', 'conversation')->where('vendor_user_id', $r->user()->id)->latest()->limit(50)->get()]);
    }

    public function respond(Request $r, Poke $poke) {
        abort_unless($poke->vendor_user_id === $r->user()->id, 403);
        $d = $r->validate(['decision' => 'required|in:accepted,declined']);
        if ($poke->status !== 'pending') return back()->withErrors(['poke' => 'Poke ini sudah ditanggapi sebelumnya.']);

        DB::transaction(function () use ($poke, $d) {
            $poke->update(['status' => $d['decision'], 'responded_at' => now()]);
            $chat = $d['decision'] === 'accepted' && config('warganet.chat_enabled');
            if ($chat) {
                Conversation::firstOrCreate(['poke_id' => $poke->id],
                    ['business_id' => $poke->business_id, 'resident_id' => $poke->resident_id, 'vendor_user_id' => $poke->vendor_user_id]);
            }
            $name = $poke->business->name;
            Notification::create(['user_id' => $poke->resident_id, 'type' => 'poke_responded', 'related_id' => $poke->id, 'related_type' => 'poke',
                'title' => $d['decision'] === 'accepted' ? 'Poke diterima' : 'Poke ditolak',
                'message' => $d['decision'] === 'accepted'
                    ? "$name menerima Poke Anda." . ($chat ? ' Anda bisa lanjut mengobrol dari halaman Poke Saya.' : '')
                    : "$name belum bisa melayani Poke Anda saat ini."]);
        });
        return back()->with('ok', $d['decision'] === 'accepted' ? 'Poke diterima.' : 'Poke ditolak.');
    }
}
