<?php
namespace App\Http\Controllers;

use App\Models\{Member, Setting};
use App\Services\HargaService;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(HargaService $svc)
    {
        $members = Member::withCount('orders')->orderByRaw("level = 'vip' desc")->orderBy('nama')->get();
        return view('member.index', [
            'members' => $members,
            'vipPersen' => $svc->persenVip(),
            'vipOtomatis' => (int) Setting::ambil('vip_otomatis', 0),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'nullable|string|max:30',
            'level' => 'nullable|in:reguler,vip',
        ]);
        $data['level'] = $data['level'] ?? 'reguler';
        $m = Member::create($data);

        if ($r->expectsJson()) return response()->json(['id' => $m->id, 'nama' => $m->nama]);
        return back()->with('success', 'Pelanggan ' . $m->nama . ' berhasil ditambahkan.');
    }

    public function level(Member $member)
    {
        $member->update(['level' => $member->is_vip ? 'reguler' : 'vip']);
        return back()->with('success', $member->nama . ' sekarang ' . ($member->is_vip ? 'member VIP.' : 'pelanggan biasa.'));
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return back()->with('success', 'Pelanggan dihapus.');
    }

    public function setting(Request $r)
    {
        $data = $r->validate([
            'vip_diskon' => 'required|integer|min:0|max:50',
            'vip_otomatis' => 'nullable|integer|min:0',
        ]);
        Setting::simpan('vip_diskon', $data['vip_diskon']);
        Setting::simpan('vip_otomatis', $data['vip_otomatis'] ?? 0);
        return back()->with('success', 'Pengaturan VIP disimpan.');
    }
}
