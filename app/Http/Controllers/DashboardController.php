<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use App\Models\User;
use App\Models\Models;
use App\Models\Part;
use App\Models\Bom;
use App\Models\Subpart;
use App\Models\Proses;

use Illuminate\Http\Request;

class DashboardController extends Controller
{


    public function index()
    {
        $totalCustomers = Customers::count();
        $totalUser = User::count();
        $totalModel = Models::count();
        $totalPart = Part::count();
        $totalBom = Bom::count();
        $totalSubpart = Subpart::count();
        $totalProses = Proses::count();
        


        return view('dashboard', compact('totalCustomers',  'totalUser', 'totalModel','totalPart', 'totalBom', 'totalSubpart','totalProses'));
    }
}
