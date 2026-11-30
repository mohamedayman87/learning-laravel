<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterationRequest;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class RegisterationController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterationRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/Ideas');
    }


}
