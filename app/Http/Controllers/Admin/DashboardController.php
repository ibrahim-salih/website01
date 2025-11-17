<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Traits\MsgTrait;

class DashboardController extends Controller
{
    //
    use MsgTrait;
    public function index(){
        // return 'dash';
        Session::put('page','dashboard');
        $admininfo = Auth::guard('admin')->user();
        $setting = Setting::first();
        $webDetails = Setting::first();
        $usersOnline = User::orderBy('last_seen','DESC')->get();
        //return $webDetails;
        return view('admin.welcome')->with(compact('admininfo','setting','webDetails','usersOnline'));
    }
}
