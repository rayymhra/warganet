<?php
namespace App\Http\Controllers\Vendor;
use App\Http\Controllers\Controller;
use App\Models\VendorCheckIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckInController extends Controller {
    use OwnsBusiness;

    public function index(Request $r) {
        $b = $this->biz($r)->load('latestCheckIn');
        abort_unless($b->service_type === 'mobile', 403, 'Check-in hanya untuk usaha keliling. Ubah jenis usaha di Profil Usaha.');
        return view('vendor.checkin', ['b' => $b, 'history' => $b->checkIns()->limit(15)->get()]);
    }

    // Satu kali pembacaan lokasi setelah vendor menekan konfirmasi. Tidak ada pelacakan latar belakang.
    public function store(Request $r) {
        $b = $this->biz($r);
        abort_unless($b->service_type === 'mobile', 403, 'Check-in hanya untuk usaha keliling. Ubah jenis usaha di Profil Usaha.');
        $d = $r->validate([
            'latitude' => 'required|numeric|between:-90,90', 'longitude' => 'required|numeric|between:-180,180',
            'location_label' => 'nullable|string|max:150',
        ]);
        DB::transaction(function () use ($b, $r, $d) {
            VendorCheckIn::where('business_id', $b->id)->where('expires_at', '>', now())->update(['expires_at' => now()]);
            VendorCheckIn::create($d + ['business_id' => $b->id, 'vendor_user_id' => $r->user()->id,
                'checked_in_at' => now(), 'expires_at' => now()->addHours((int) config('warganet.checkin_hours'))]);
        });
        return back()->with('ok', 'Check-in berhasil. Lokasi tampil ke warga selama ' . config('warganet.checkin_hours') . ' jam.');
    }

    public function end(Request $r) {
        $b = $this->biz($r);
        VendorCheckIn::where('business_id', $b->id)->where('expires_at', '>', now())->update(['expires_at' => now()]);
        return back()->with('ok', 'Check-in diakhiri. Lokasi tidak lagi ditampilkan sebagai lokasi terkini.');
    }
}
