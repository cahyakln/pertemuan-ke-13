<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('category')->latest()->get();
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        if ($categories->isEmpty()) {
            return redirect()->route('categories.create')->with('info', 'Silakan buat kategori terlebih dahulu sebelum menulis berita.');
        }
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255|min:10',
            'category_id' => 'required|exists:categories,id',
            'isi' => 'required|string',
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'judul.min' => 'Judul berita minimal harus terdiri dari 10 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih.',
            'isi.required' => 'Isi berita wajib diisi.',
        ]);

        Article::create([
            'category_id' => $request->category_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            // 'gambar' => null, // opsional
        ]);

        return redirect()->route('articles.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'judul' => 'required|string|max:255|min:10',
            'category_id' => 'required|exists:categories,id',
            'isi' => 'required|string',
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'judul.min' => 'Judul berita minimal harus terdiri dari 10 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih.',
            'isi.required' => 'Isi berita wajib diisi.',
        ]);

        $article->update([
            'category_id' => $request->category_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
        ]);

        return redirect()->route('articles.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Berita berhasil dihapus!');
    }
}