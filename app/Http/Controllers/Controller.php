<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
{
    if(auth()->user()->role == 'admin'){
        return view('dashboard.admin');
    } elseif(auth()->user()->role == 'petugas'){
        return view('dashboard.petugas');
    } else {
        return view(view: 'dashboard.user');
    }
    
}

}
