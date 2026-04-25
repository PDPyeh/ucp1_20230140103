<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Menyesuaikan nama tabel dengan convention database
    protected $table = 'kategori';

    // Hanya kolom 'name' yang bisa di-fill karena id dan timestamps auto-manage
    protected $fillable = [
        'name'
    ];

    /**
     * Relasi One-to-Many ke Product
     * 1 Kategori memiliki banyak Product
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    /**
     * Accessor untuk menghitung total produk dalam kategori ini
     * Digunakan di view untuk menampilkan jumlah produk
     */
    public function getTotalProductsAttribute()
    {
        return $this->products()->count();
    }
}