<?php
namespace App\Http\Controllers\Resident;
use App\Http\Controllers\Controller;
use App\Models\VendorApplication;
use Illuminate\Http\Request;

class VendorApplicationController extends Controller {
    public function create(Request $r) {
        return view('resident.vendor-application', [
            'last' => VendorApplication::where('user_id', $r->user()->id)->latest()->first(),
        ]);
    }

    public function store(Request $r) {
        $u = $r->user();
        if (VendorApplication::where('user_id', $u->id)->where('status', 'pending')->exists()) {
            return back()->withErrors(['application' => 'Pengajuan Anda masih menunggu pemeriksaan pengurus.']);
        }
        $d = $r->validate([
            'business_name' => 'required|max:150',
            'category' => 'required|in:' . implode(',', config('warganet.business_categories')),
            'service_type' => 'required|in:' . implode(',', array_keys(config('warganet.service_types'))),
            'description' => 'required|string|min:10',
            'address' => 'required|string',
            'phone' => 'nullable|max:30',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($r->hasFile('image')) $d['image_path'] = $r->file('image')->store('businesses', 'public');
        unset($d['image']);
        VendorApplication::create($d + ['user_id' => $u->id, 'status' => 'pending']);
        return redirect('/resident/vendor-application')->with('ok', 'Pengajuan terkirim. Pengurus akan memeriksanya dan Anda akan mendapat pemberitahuan.');
    }
}
