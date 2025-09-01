<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(){
        $program = Program::first();
        return view('index', compact('program'));
    }
}
