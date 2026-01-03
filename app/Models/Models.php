<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Part;
use App\Models\Customers;

class Models extends Model
{
    protected $table = 'models';
    protected $primarykey = 'id';
    protected $fillable = [
       'nama','no_dokumen','customer_id'
    ];

    public function customers()
    {
        return $this->belongsTo(Customers::class,'customer_id');
    }
    public function part(){
        return $this->hasMany(Part::class);
    }
}