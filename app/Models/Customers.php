<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    protected $table = 'customers';
    protected $primarykey = 'id';
    protected $fillable = [
        'id','id_customer','nama','alamat1','alamat2','provinsi','kontak','telepon','fax'
    ];

    public function models(){
        return $this->hasMany(Models::class,'customer_id');
    }
    public function part(){
        return $this->hasMany(Part::class);
    }
}
