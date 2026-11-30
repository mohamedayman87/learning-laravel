<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Auth;
use Illuminate\Http\Request;

class SessionController extends Controller
{



    /**
     * Store a newly created resource in storage.
     */
    public function store(LoginRequest $request)
    {
        if(Auth::attempt($request->validated())){
            return redirect('/Ideas');
        }
        $request->session()->regenerate();
        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        Auth::logout();
        return redirect('/Ideas');
    }
}
