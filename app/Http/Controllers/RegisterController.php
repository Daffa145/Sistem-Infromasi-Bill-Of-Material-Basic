<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index() 
    {
        $users = User::all();
        $users = $users->map(function ($users, $key) {
          $users->no_urut = $key + 1;
          return $users;
        });
        return view('/register', compact('users'));
    }
    
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name'=> 'required|max:255|alpha',
            // 'username'=>['required', 'min:3', 'max:255', 'unique:users'],
            'email' => 'required|email:dns|unique:users',
            'password'=> 'required|min:5|max:255'
        ]);
    $validateData['password'] = Hash::make ($validateData['password']);

      User::create($validateData);

    //   $request->session()->flash('success','Registration successfull! Please login');

      return redirect('/register')->with('success','Registration successfull! Please login');
    }

    //  public function edit($id)
    //  {
    //      $users = User::findOrFail($id);
    //      return view('user.edituser', compact('users'));
    //  }

    //  public function update(Request $request, $id)
    //  { 
    //      $users = User::findOrFail($id);
    //      $users->update($request->all());
    //      return redirect('user/userlogin')->with('toast_success ', 'Data Berhasil DiUbah');
    //  }

    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $users->delete();
    
        return back()->with('info', 'Data Berhasil DiHapus');
    }
}

