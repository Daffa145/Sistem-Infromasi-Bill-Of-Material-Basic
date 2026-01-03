<?php

namespace App\Http\Controllers;
Use App\Models\User;
use Illuminate\Http\Request;

class UserloginController extends Controller
{
    public function index() 
    {
        $users = User::all();
        $users = $users->map(function ($users, $key) {
          $users->no_urut = $key + 1;
          return $users;
        });
        return view('user.userlogin', compact('users'));
    }
    
}
