<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Material;
use App\Models\Plant;

class Bahanbaku extends Model
{
    protected $table = 'bahanbaku';
    protected $primarykey = 'id';
    protected $fillable = [
        'id','jenis_material','material_id','grp','plant_id','deskripsi','satuan'
    ];

    public function plant(){
        return $this->belongsTo(Plant::class,'plant_id');
    }
    

    public function material(){
        return $this->belongsTo(Material::class,'material_id');
    }
}
