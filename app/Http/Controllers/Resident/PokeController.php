<?php
namespace App\Http\Controllers\Resident;
use App\Http\Controllers\Controller;
use App\Models\{Business, Poke, Notification};
use Illuminate\Http\Request;

class PokeController extends Controller {
    public function index(Request $r) {
        return view('resident.pokes', ['pokes' => Poke::with('business', 'conversation')->where('resident_id', $r->user()->id)->latest()->limit(50)->get()]);
    }

    public function store(Request $r, Business $business) {
        abort_unless($business->status === 'published', 404);
        if (!$business->user_id) return back()->withErrors(['poke' => 'Usaha ini belum memiliki akun vendor, jadi belum bisa menerima Poke.']);

        $d = $r->validate([
            'inquiry_type' => 'required|in:' . implode(',', array_keys(config('warganet.inquiry_types'))),
            'message' => 'nullable|string|max:200',
        ]);
        $u = $r->user();

        $dup = Poke::where('business_id', $business->id)->where('resident_id', $u->id)->where('status', 'pending')->exists();
        if ($dup) return back()->withErrors(['poke' => 'Anda masih punya Poke yang menunggu jawaban untuk usaha ini.']);

        $poke = Poke::create(['business_id' => $business->id, 'resident_id' => $u->id, 'vendor_user_id' => $business->user_id,
            'inquiry_type' => $d['inquiry_type'], 'message' => $d['message'] ?? null, 'status' => 'pending']);

        Notification::create(['user_id' => $business->user_id, 'type' => 'poke_received', 'related_id' => $poke->id, 'related_type' => 'poke',
            'title' => 'Poke baru dari ' . $u->name,
            'message' => $u->name . ' bertanya: "' . config('warganet.inquiry_types')[$d['inquiry_type']] . '"']);

        return back()->with('ok', 'Poke terkirim. Anda akan diberi tahu saat vendor menjawab.');
    }

    public function cancel(Request $r, Poke $poke) {
        abort_unless($poke->resident_id === $r->user()->id, 403);
        if ($poke->status === 'pending') $poke->update(['status' => 'cancelled']);
        return back()->with('ok', 'Poke dibatalkan.');
    }
}
