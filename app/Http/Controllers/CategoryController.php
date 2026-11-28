<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate(['nama' => 'required|string|max:100']);
        Category::create($data);
        return back()->with('success', 'Kategori ' . $data['nama'] . ' ditambahkan.');
    }

    public function destroy(Category $kategori)
    {
        $kategori->delete();
        return back()->with('success', 'Kategori dihapus.');
    }
}
