<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'user_id',
        'category_id', // Foreign key ke kategori
        'name',
        'qty',
        'price'
    ];

    /**
     * Relasi Many-to-One ke User
     * Banyak Product milik satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Many-to-One ke Kategori
     * Banyak Product termasuk dalam satu Kategori
     * 'category_id' adalah foreign key di tabel products
     * 'id' adalah primary key di tabel kategoris
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'category_id', 'id');
    }
}