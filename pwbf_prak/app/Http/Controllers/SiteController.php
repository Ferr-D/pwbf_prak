<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()    { return view('site.home'); }
    public function layanan() { return view('site.layanan'); }
    public function struktur(){ return view('site.struktur'); }
    public function visimisi(){ return view('site.visimisi'); }
    public function login()   { return view('site.login'); }
}
