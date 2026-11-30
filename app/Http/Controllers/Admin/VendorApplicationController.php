<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{VendorApplication, Business, Notification};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorApplicationController extends Controller {
    public function index(Request $r) {
        $q = VendorApplication::with('user')->latest();
        if ($r->status) $q->where('status', $r->status);
        else $q->orderByRaw("status = 'pending' desc");
        return view('admin.vendor-applications', ['items' => $q->limit(100)->get()]);
    }

    public function approve(Request $r, VendorApplication $application) {
        if ($application->status !== 'pending') return back()->withErrors(['application' => 'Pengajuan ini sudah diproses.']);
        $user = $application->user;
        if ($user->role !== 'resident') return back()->withErrors(['application' => 'Akun pengaju bukan warga biasa.']);

        DB::transaction(function () use ($application, $user, $r) {
            Business::create([
                'user_id' => $user->id, 'name' => $application->business_name, 'category' => $application->category,
                'service_type' => $application->service_type, 'description' => $application->description,
                'address' => $application->address, 'phone' => $application->phone, 'image_path' => $application->image_path,
                'availability_status' => 'unavailable', 'status' => 'published', 'created_by' => $r->user()->id,
            ]);
            $user->forceFill(['role' => 'vendor'])->save();
            $application->update(['status' => 'approved', 'reviewed_by' => $r->user()->id, 'reviewed_at' => now(),
                'admin_notes' => $r->input('admin_notes')]);
            Notification::create(['user_id' => $user->id, 'type' => 'vendor_approved', 'related_id' => $application->id, 'related_type' => 'vendor_application',
                'title' => 'Pengajuan vendor disetujui',
                'message' => 'Usaha "' . $application->business_name . '" kini terdaftar. Buka Dashboard Vendor untuk mengatur status jualan.']);
        });
        return back()->with('ok', 'Pengajuan disetujui. Akun kini berperan vendor dan usaha sudah dibuat.');
    }

    public function reject(Request $r, VendorApplication $application) {
        $d = $r->validate(['admin_notes' => 'required|string|max:500']);
        if ($application->status !== 'pending') return back()->withErrors(['application' => 'Pengajuan ini sudah diproses.']);
        DB::transaction(function () use ($application, $d, $r) {
            $application->update(['status' => 'rejected', 'reviewed_by' => $r->user()->id, 'reviewed_at' => now(), 'admin_notes' => $d['admin_notes']]);
            Notification::create(['user_id' => $application->user_id, 'type' => 'vendor_rejected', 'related_id' => $application->id, 'related_type' => 'vendor_application',
                'title' => 'Pengajuan vendor ditolak', 'message' => 'Alasan: ' . $d['admin_notes'] . ' Anda dapat mengajukan ulang.']);
        });
        return back()->with('ok', 'Pengajuan ditolak dan pemohon diberi tahu.');
    }
}
