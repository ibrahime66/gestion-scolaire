<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentPortailController extends Controller
{
    public function index()
    {
        $parent = Auth::user();
        $enfants = $parent->enfants;
        return view('portails.parent', compact('parent', 'enfants'));
    }
    //
}
