<?php
namespace App\Http\Controllers\Vendor;
use App\Http\Controllers\Controller;
use App\Models\{Notification, Poke};
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index(Request $r) {
        $u = $r->user();
        $b = $u->business?->load('latestCheckIn');
        $notes = Notification::where('user_id', $u->id)->latest()->limit(10)->get();
        $unread = $notes->whereNull('read_at')->pluck('id');
        Notification::whereIn('id', $unread)->update(['read_at' => now()]);

        return view('vendor.dashboard', [
            'b' => $b, 'notes' => $notes, 'unread' => $unread,
            'pendingPokes' => Poke::where('vendor_user_id', $u->id)->where('status', 'pending')->count(),
        ]);
    }
}
