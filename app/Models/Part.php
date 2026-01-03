<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Bom;
use App\Models\Customers;
use App\Models\Subpart;
use App\Models\Models;

class Part extends Model
{
    use HasFactory;

    protected $table = 'part';
    protected $primaryKey = 'id'; // Penulisan yang benar
    protected $fillable = [
        'id',
        'gambar_part1',
        'no_part',
        'namapart',
        'models_id',
    ];

 

    public function models()
    {
        return $this->belongsTo(Models::class, 'models_id');
    }
    public function customers()
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }


    public function bom()
    {
        return $this->hasMany(Bom::class);
    }
    public function subpart()
{
    return $this->belongsToMany(Subpart::class, 'bom', 'part_id', 'subpart_id');
}


}