<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primarykey = 'id';
    protected $fillable = [
        'id','id_supplier','jenis','perusahaan','alamat1','alamt2','kontak','tlp1','tlp2','tlp3','fax'
    ];

    public function part(){
        return $this->hasMany(Part::class);
    }
}
