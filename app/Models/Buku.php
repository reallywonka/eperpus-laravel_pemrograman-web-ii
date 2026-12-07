<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode_buku', 'judul_buku', 'penulis', 'kategori', 'stok', 'harga'])]
class Buku extends Model
{
    //
}