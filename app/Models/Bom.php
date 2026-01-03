<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Part;
use App\Models\Subpart;

class Bom extends Model
{
    protected $table = 'bom'; // kalau kamu pakai nama tabel `bom` (tanpa 's')

    protected $fillable = ['part_id', 'subpart_id','qty_sub'];

    public function part()
    {
        return $this->belongsTo(Part::class,'part_id');
    }

    public function subpart()
    {
        return $this->belongsTo(Subpart::class, 'subpart_id');
    }
}
