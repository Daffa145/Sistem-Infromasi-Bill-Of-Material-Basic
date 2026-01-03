<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Proses;
use App\Models\Bom;

class Subpart extends Model
{
    use HasFactory;

    protected $table = 'subpart';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'nama',
        'nomor',
        'image',
        'qty_sub',
    ];


    
   
   
    public function proses()
    {
        return $this->hasMany(Proses::class, 'part_id');
    }
    public function bom()
{
    return $this->hasMany(Bom::class );
}
public function part()
{
    return $this->belongsToMany(Part::class, 'bom', 'subpart_id', 'part_id');
}

}
