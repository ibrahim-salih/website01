<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use App\Models\Setting;
use App\Models\User;
use App\Traits\MsgTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\NewPassMail;
use App\Models\About;
use App\Models\Contact;
use App\Models\Section;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class UserAuthController extends Controller
{
    //
    use MsgTrait;
    public function login_view()
    {
        // return 'user login';
        $data['page_name'] = trans('admin/home.login');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        return view('website.account.auth.login', $data);
    }

    public function login(LoginUserRequest $request){
        // return $request->remember;
        $remember = $request->filled('remember');
        if(auth()->guard('web')->attempt(['email'=>$request->input('email'),'password'=>$request->input('password')], $remember))
        {
            // $status = "success";
            // return view('admin.scanner')->with(['status'=>'success']);
            return redirect()->route('user.welcome');
        }else{
            $status = "error";
//            return view('admin.scanner')->with(['error_status'=>'error','error_message'=> $this->ErrorLogin()]);
            return redirect()->back()->with(['error_status'=>'error','error_message'=> $this->ErrorLogin()]);
        }
    }

    public function logout(Request $request)
    {
        // return 'user log';
        auth()->guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.logout'); // Log out only from the 'web' guard
        // 
    }

    public function forgetPassword(Request $request){
        $data['webDetails'] = Setting::first();
        // return view('user.login', $data);
        $data['page_name'] = trans('admin/home.home');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        return view('website.account.auth.forget', $data);
    }

    public function forgetPasswordPost(Request $request){
        
    }

    public function checkEmail(Request $request){
        $data = $request->all();
        $email = User::where('email', $data['email'])->first();
        if (!$email) {
            return "false";
        } else {
            return "true";
        }
    }

    public function resetPassword(Request $request){
        if ($request->ajax()) {
            
            $data = $request->all();
            $validator = Validator::make(
                $request->all(),
                [
                    'email' => 'required|email|exists:users',
                ],
                [
                    'email.exists' => trans('validation.exists'),
                ]
            );
            if ($validator->passes()) {
                // do
                $userDetail = User::where('email', $request->email)->first();
                //generate random password
                $random_password = Str::random(8);
                //encode secure password
                $new_password = bcrypt($random_password);
                //update password
                // User::where('email', $data['email'])->update(['password' => $new_password]);
                //get user name
                $userName = User::select('name')->where('email', $data['email'])->first();
                $email = $data['email'];
                $name = $userName->name;
                $webDetails = Setting::first();
                $tranP = __('admin/login.newpassword');
                $mailData = [
                    'title' => $webDetails->siteName,
                    'body' => $tranP,
                    'name' => $name,
                    'password' => $random_password,
                    'code' => $email
                ];
                // Mail::to($email)->send(new NewPassMail($mailData));
                return response()->json(['type' => 'success', 'message' => __('admin/login.checknewpassword')]);
            } else {
                return response()->json(['type' => 'error', 'errors' => $validator->messages()]);
            }
        }
    }

}
