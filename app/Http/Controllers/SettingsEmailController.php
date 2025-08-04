<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsEmailController extends Controller
{
    public function index(Request $req){
        return view('panel.pages.settings-email.index');
    }
}
