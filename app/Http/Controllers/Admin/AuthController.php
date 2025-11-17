<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\loginAdminRequest;
use Illuminate\Http\Request;
use App\Traits\MsgTrait;
use App\Models\Admin;
use App\Models\Setting;
use Spatie\Permission\Traits\HasRoles;

class AuthController extends Controller
{
    //
    use MsgTrait;
    public function login_view()
    {
        // $data['page_name'] = trans('admin/home.login');
        $data['webDetails'] = Setting::first();
        return view('admin.login', $data);
    }

    public function login(loginAdminRequest $request){
//        return $request;
        if(auth()->guard('admin')->attempt(['email'=>$request->input('email'),'password'=>$request->input('password')]))
        {
            // $status = "success";
            // return view('admin.scanner')->with(['status'=>'success']);
            return redirect()->route('admin.welcome');
        }else{
            $status = "error";
//            return view('admin.scanner')->with(['error_status'=>'error','error_message'=> $this->ErrorLogin()]);
            return redirect()->back()->with(['error_status'=>'error','error_message'=> $this->ErrorLogin()]);
        }
    }

    public function logout()
    {
        // auth()->logout();
        auth()->guard('admin')->logout();
        return redirect()->route('admin.showLogin');
    }

    public function save_admin()
    {
        $admin['name'] = "ibrahim";
        $admin['email'] = "admin@admin.com";
        $admin['password'] = bcrypt("admin");
        $admin['mobile'] = "01201824546";
        $admin['image'] = "admin.png";
        Admin::create($admin);
    }
}
