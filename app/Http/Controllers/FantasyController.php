<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FantasyController extends Controller
{

public function Bevezeto() {
    return view('bevezeto');
}

public function Valaszto() {
    return view('valaszto');
}

public function Jatekterlovag() {
    return view('jatekterlovag');
}
}
