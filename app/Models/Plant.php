<?php

namespace App\Models;
use App\Models\Material;
use App\Models\Bahanbaku;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    protected $table = 'plant';
    protected $primarykey = 'id';
    protected $fillable = [
        'id','kode_plant','nama_plant'
    ];

    public function material()
    {
        return $this->hasMany(Material::class,'material_id' );
    }  
    public function Bahanbaku()
    {
        return $this->hasMany(Bahanbaku::class,'bahanbaku_id' );
    }  
}
