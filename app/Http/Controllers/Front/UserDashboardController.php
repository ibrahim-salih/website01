<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Calender;
use App\Models\Campaign;
use App\Models\Contact;
use App\Models\Post;
use App\Models\Report;
use App\Models\Section;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Traits\MsgTrait;
use Illuminate\Support\Facades\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Typography\FontFactory;

class UserDashboardController extends Controller
{
    //
    use MsgTrait;
    public function index()
    {
        // return 'user dash02';
        Session::put('page', 'dashboard');
        $admininfo = Auth::guard('web')->user();
        $setting = Setting::first();
        $webDetails = Setting::first();
        //return $webDetails;
        // Find the user by ID
        // $user = User::find($admininfo->id);
        // $campaignsnotifications = $user->unreadNotifications()->where('type','App\Notifications\NewCompaignCreate')->where('notifiable_id', $admininfo->id)->get();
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
        return view('website.account.welcome', $data);
    }

    public function userDetails()
    {
        Session::put('page', 'userDetails');
        $data['admininfo'] = Auth::guard('web')->user();
        $data['page_name'] = trans('admin/header.profile user');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        return view('website.account.profile', $data);
    }

    public function updateUserDetails(Request $request)
    {
        $user = User::where('id', Auth::guard('web')->user()->id)->first();
        //$data = $request->all();
        if ($request->hasFile('admin_image')) {
            $file_tmp = $request->file('admin_image');
            if ($file_tmp->isValid()) {
                if ($user->image != null || $user->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($user->image))) {
                        //dd('File exists.');
                        unlink(public_path($user->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('admin_image'));

                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('admin_image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/users/';
                // $image->resize(350, 200);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/posts/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $path = 'uploads/users/' . $iamgeName;
            }
        } else {
            $path = $user->image;
        }
        try {
            $user->name = $request->admin_name;
            $user->image =  $path;
            $user->email =  $request->admin_email;
            $user->mobile =  $request->admin_mobile;
            $user->save();
            return redirect()->back()->with('success_message',  $this->upPassMsg());
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', $e->getMessage());
        }
    }

    public function checUserPassword(Request $request)
    {
        $data = $request->all();
        //return $data;die;
        if (Hash::check($data['current_password'], Auth::guard('web')->user()->password)) {
            return "true";
        } else {
            return "false";
        }
    }

    public function userPassword()
    {
        Session::put('page', 'userPassword');
        $admininfo = Auth::guard('web')->user();
        $userDetails = User::where('email', Auth::guard('web')->user()->email)->first();
        $setting = Setting::first();
        $webDetails = Setting::first();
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
        return view('website.account.password', $data);
    }

    public function updateUserPassword(Request $request)
    {
        $data = $request->all();
        if (Hash::check($data['current_password'], Auth::guard('web')->user()->password)) {
            //return "true";
            if ($data['new_password'] == $data['confirm_password']) {
                User::where('id', Auth::guard('web')->user()->id)->update(['password' => bcrypt($data['new_password'])]);
                return redirect()->back()->with('success_message', $this->upPassMsg());
            } else {
                return redirect()->back()->with('error_message', $this->passNotMsg());
            }
        } else {
            return redirect()->back()->with('error_message', $this->curPassMsg());
        }
    }

    public function calenders(){
        Session::put('page', 'calenders');
        $data['page_name'] = trans('admin/home.calenders');
        $admininfo = Auth::guard('web')->user();
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['calenders'] = Calender::with('posts')->where('user_id', $admininfo->id)->paginate(15);
        return view('website.account.calenders', $data);
    }
    
    public function calender($calender){
        Session::put('page', 'calenders');
        $data['page_name'] = trans('admin/home.calenders');
        $admininfo = Auth::guard('web')->user();
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['calender'] = Calender::with('posts')->where('id', $calender)->first();
        $data['posts'] = Post::with('images')->where('calender_id', $calender)->paginate(15);
        $user = User::find($admininfo->id);
        $notification = $user->unreadNotifications()->where('type', 'App\Notifications\NewCompaignCreate')->where('data->campaign_id', $calender)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return view('website.account.posts', $data);
    }

    public function post($post){
        Session::put('page', 'calenders');
        $data['page_name'] = trans('admin/home.calenders');
        $admininfo = Auth::guard('web')->user();
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['post'] = Post::where('id', $post)->first();
        $data['calender'] = Calender::where('id', $data['post']->calender_id)->first();
        $user = User::find($admininfo->id);
        $notification = $user->unreadNotifications()->where('type', 'App\Notifications\NewCompaignCreate')->where('data->campaign_id', $post)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return view('website.account.post_details', $data);
    }

    public function campaigns()
    {
        Session::put('page', 'compaigns');
        $admininfo = Auth::guard('web')->user();
        $setting = Setting::first();
        //return $webDetails;
        // Find the user by ID
        // $user = User::find($admininfo->id);
        // $campaignsnotifications = $user->unreadNotifications()->where('type','App\Notifications\NewCompaignCreate')->where('notifiable_id', $admininfo->id)->get();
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
        $data['compaigns'] = Campaign::where('user_id', $admininfo->id)->paginate(15);
        return view('website.account.campaigns', $data);
    }

    public function campaign($campaign)
    {
        Session::put('page', 'compaigns');
        $admininfo = Auth::guard('web')->user();
        $setting = Setting::first();
        $webDetails = Setting::first();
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
        $data['campaign'] = Campaign::where('id', $campaign)->first();
        $user = User::find($admininfo->id);
        $notification = $user->unreadNotifications()->where('type', 'App\Notifications\NewCompaignCreate')->where('data->campaign_id', $campaign)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return view('website.account.campaign_details', $data);
    }

    public function reports()
    {
        Session::put('page', 'reports');
        $admininfo = Auth::guard('web')->user();
        $setting = Setting::first();
        $webDetails = Setting::first();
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
        $data['reports'] = Report::with('campaign')->where('user_id', $admininfo->id)->paginate(15);
        return view('website.account.reports', $data);
    }

    public function report($report)
    {
        Session::put('page', 'reports');
        $admininfo = Auth::guard('web')->user();
        $setting = Setting::first();
        $webDetails = Setting::first();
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
        $data['report'] = Report::with('campaign')->where('id', $report)->first();
        // return $data['report']->id;
        $user = User::find($admininfo->id);
        // return $report->id;
        $notification = $user->unreadNotifications()->where('type', 'App\Notifications\NewReportCreate')->where('data->report_id', $data['report']->id)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return view('website.account.report_details', $data);
    }
}
