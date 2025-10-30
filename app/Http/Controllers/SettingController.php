<?php

namespace App\Http\Controllers;
use App\Models;
use Illuminate\Http\Request;
use App\Models\Setting;
class SettingController extends Controller
{
    public function index()
    { 
        return view('settings');
    }
    //
}
