<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nama_kategori']; // Hanya 'nama_kategori', hapus 'slug'
    
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}