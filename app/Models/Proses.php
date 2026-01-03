<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customers;
use App\Models\Models;
use App\Models\Part;
use App\Models\Subpart;


class Proses extends Model
{
    use HasFactory;
    protected $table ='proses';
    protected $primaryKey ='id';
    protected $fillable =[
        'id', 'mesin','nopros','proses','customer_id','models_id','part_id','subpart_id',
    ];
    public function customers()
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }

    public function models()
    {
        return $this->belongsTo(Models::class,'models_id');
    } 

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }
    public function subpart()
    {
        return $this->belongsTo(Subpart::class, 'subpart_id');
    }
    
}
