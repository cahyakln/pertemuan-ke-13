<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['category_id', 'judul', 'isi', 'gambar'];
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    // Comment dulu karena tidak ada kolom user_id di tabel
    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'user_id');
    // }
}