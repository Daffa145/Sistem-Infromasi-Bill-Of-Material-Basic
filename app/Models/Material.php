<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Plant;
use App\Models\Bahanbaku;

class Material extends Model
{
    protected $table = 'material';
    protected $primarykey = 'id';
    protected $fillable = [
        'id','plant_id','nama_plant','grp','kode_material','deskripsi','satuan'
    ];

    public function plant(){
        return $this->belongsTo(Plant::class,'plant_id');
    }
    public function bahanbaku(){
        return $this->hasMany(Material::class);
    }
}
