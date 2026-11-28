<?php
namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index(Request $r)
    {
        $q = Voucher::query();
        if ($r->q) $q->where(fn($w) => $w->where('nama', 'like', '%' . $r->q . '%')->orWhere('kode', 'like', '%' . $r->q . '%'));
        return view('voucher.index', ['vouchers' => $q->latest()->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('voucher.form', ['voucher' => new Voucher]);
    }

    public function store(Request $r)
    {
        Voucher::create($this->data($r));
        return redirect()->route('voucher.index')->with('success', 'Voucher berhasil dibuat.');
    }

    public function edit(Voucher $voucher)
    {
        return view('voucher.form', ['voucher' => $voucher]);
    }

    public function update(Request $r, Voucher $voucher)
    {
        $voucher->update($this->data($r, $voucher->id));
        return redirect()->route('voucher.index')->with('success', 'Voucher berhasil diubah.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', 'Voucher dihapus.');
    }

    public function toggle(Voucher $voucher)
    {
        $voucher->update(['is_active' => !$voucher->is_active]);
        return back()->with('success', 'Voucher ' . $voucher->kode . ($voucher->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    private function data(Request $r, ?int $id = null): array
    {
        $r->merge(['kode' => strtoupper(trim((string) $r->kode))]);

        $data = $r->validate([
            'kode' => 'required|alpha_dash|max:30|unique:vouchers,kode' . ($id ? ',' . $id : ''),
            'nama' => 'required|string|max:100',
            'tipe' => 'required|in:persen,nominal',
            'nilai' => 'required|integer|min:1' . ($r->tipe === 'persen' ? '|max:100' : ''),
            'min_belanja' => 'nullable|integer|min:0',
            'maks_potongan' => 'nullable|integer|min:1',
            'kuota' => 'nullable|integer|min:1',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
        ], [
            'kode.unique' => 'Kode voucher ini sudah dipakai, pilih kode lain.',
            'kode.alpha_dash' => 'Kode hanya boleh huruf, angka, dan tanda minus.',
            'selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $data['min_belanja'] = $data['min_belanja'] ?? 0;
        $data['khusus_vip'] = $r->boolean('khusus_vip');
        $data['is_active'] = $r->boolean('is_active');
        if ($data['tipe'] === 'nominal') $data['maks_potongan'] = null;
        return $data;
    }
}
