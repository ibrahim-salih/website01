<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Banner;
use App\Models\blog;
use App\Models\Contact;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\ContactUser;
use App\Models\skill;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    //
    public function index()
    {
        // return 'home';
        Session::put('page', 'index');
        $data['page_name'] = trans('site/home.main');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['sliders'] = Banner::with('admin')->where('status', 'active')->orderBy('id', 'Desc')->limit(1)->get();
        $data['lastServices'] = Service::with('section')->with('admin')->orderBy('id', 'Desc')->where('status', 'active')->limit(3)->get();
        $data['testimonials'] = Testimonial::where('status', 'active')->orderBy('id', 'Desc')->limit(10)->get();
        $data['teams'] = Team::where('status', 'active')->limit(6)->get();
        $data['skills'] = skill::where('status', 'active')->limit(6)->get();
        $data['blogs'] = blog::where('status', 'active')->limit(3)->get();
        $data['projects'] = Project::with('section')->where('status', 'active')->limit(4)->get();
        $data['partners'] = Partner::where('status', 'active')->get();
        return view('website.index', $data);
    }

    public function contactUs()
    {
        Session::put('page', 'contactUs');
        $data['page_name'] = trans('site/home.contact-us');
        //For Status online Or Offline//
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }

        return view('website.contact-us', $data);
    }

    public function aboutUS()
    {
        Session::put('page', 'aboutUS');
        $data['page_name'] = trans('site/home.about us');
        //For Status online Or Offline//
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        $data['teams'] = Team::where('status', 'active')->limit(6)->get();
        $data['services'] = Service::with('section')->with('admin')->orderBy('id', 'Desc')->where('status', 'active')->limit(3)->get();
        $data['partners'] = Partner::where('status', 'active')->get();
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }

        return view('website.about-us', $data);
    }

    public function videos()
    {
        Session::put('page', 'videos');
        $data['page_name'] = trans('site/home.videos');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['videos'] = Video::with('admin')->where('status', 'active')->paginate(15);
        return view('website.videos', $data);
    }

    public function team()
    {
        Session::put('page', 'team');
        $data['page_name'] = trans('site/home.team');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['teams'] = Team::where('status', 'active')->paginate(15);
        return view('website.team', $data);
    }

    public function testimonials()
    {
        Session::put('page', 'testimonials');
        $data['page_name'] = trans('site/home.testimonials');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['testimonials'] = Testimonial::where('status', 'active')->paginate(15);
        return view('website.testimonials', $data);
    }

    public function contactSend(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'name' => 'required|max:250',
                'email' => 'required|max:250|email',
                'phone' => 'required|max:15',
                'subject' => 'required|max:255',
                'message' => 'required',
            ], $messages = [
                'name.required' => 'الاسم مطلوب',
                'name.max' => 'يجب أن يحتوي :الاسم 250 حرف/حروف',
                'email.required' => 'البريد الالكترونى مطلوب',
                'email.max' => 'يجب أن يحتوي :البريد الالكترونى 250 حرف/حروف',
                'email.email' => 'البريد الالكترونى يجب ان يكون ايميل',
                'phone.required' => 'رقم التليفون مطلوب',
                'phone.max' => 'يجب أن يحتوي :رقم التليفون 20 رقم/ارقام',
                'subject.required' => 'الموضوع مطلوب',
                'subject.max' => 'يجب أن يحتوي :الموضوع 250 حرف/حروف',
                'message.required' => 'الرسالة مطلوبة',
            ]);

            if ($validator->fails()) {
                return response()->json(['code' => 400, 'type' => 'error', 'errors' => $validator->messages()]);
                // return redirect()->back()
                //     ->withErrors($validator)
                //     ->withInput();
            }

            if ($validator->passes()) {
                $user = new ContactUser;
                $user->email = $data['email'];
                $user->name = $data['name'];
                $user->phone = $data['phone'];
                $user->subject = $data['subject'];
                $user->message = $data['message'];
                $user->save();

                // $email = "abrahimovch199@gmail.com";
                // $messageData = [
                //     'name' => $data['name'],
                //     'phone' => $data['phone'],
                //     'email' => $data['email'],
                //     'subject' => $data['subject'],
                //     'comment' => $data['message']
                // ];
                // Mail::send('emails.enquiry',$messageData,function ($message) use($email){
                //     $message->to($email)->subject('Enquiry from MinySoft Website');
                // });
                return response()->json(['code' => 200, 'type' => 'success', 'message' => 'تم الارسال بنجاح']);
            }
        }
    }
    // 

    public function sections()
    {
        Session::put('page', 'sections');
        $data['page_name'] = trans('site/home.categories');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['sections'] = Section::where('status', 'active')->paginate(15);
        return view('website.sections', $data);
    }

    public function section($slug)
    {
        Session::put('page', 'section');
        $data['page_name'] = $slug;
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        if (app()->getLocale() === 'ar' ? 'ar' : '') {
            // return $lang = 'ar';
            $data['section'] = Section::with('services')->where('slug->ar', $slug)->first();

            if (!$data['section']) {
                // return 'error';
                return view('website.404', $data);
            } else {
                $data['services'] = Service::with('section')->with('admin')->where('section_id', $data['section']->id)->paginate(6);
            }
        } else {
            // return $lang = 'en';
            $data['section'] = Section::with('services')->where('slug->en', $slug)->first();
            if (!$data['section']) {
                // return 'error';
                return view('website.404', $data);
            } else {
                $data['services'] = Service::with('section')->with('admin')->where('section_id', $data['section']->id)->paginate(6);
            }
        }
        return view('website.section', $data);
    }

    public function serviceDetails($slug)
    {
        Session::put('page', 'service-details');
        $data['page_name'] = $slug;
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        if (app()->getLocale() === 'ar' ? 'ar' : '') {
            // return $lang = 'ar';
            $data['details'] = Service::with('section')->where('slug->ar', $slug)->first();
        } else {
            // return $lang = 'en';
            $data['details'] = Service::with('section')->where('slug->en', $slug)->first();
        }
        $data['sectionsCount'] = Section::where('status', 'active')->limit(7)->withCount('services')->get();
        if (!$data['details']) {
            // return 'error';
            return view('website.404', $data);
        } else {
            return view('website.serviceDetail', $data);
        }
    }

    public function projects()
    {
        Session::put('page', 'projects');
        $data['page_name'] = trans('site/home.projects');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['projects'] = Project::where('status', 'active')->paginate(3);
        return view('website.projects', $data);
    }

    public function projectDetails($slug)
    {
        Session::put('page', 'project-details');
        $data['page_name'] = trans('site/home.project-details');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        if (app()->getLocale() === 'ar' ? 'ar' : '') {
            // return $lang = 'ar';
            $data['detail'] = Project::with('section')->where('slug->ar', $slug)->first();
        } else {
            // return $lang = 'en';
            $data['detail'] = Project::with('section')->where('slug->en', $slug)->first();
        }
        if (!$data['detail']) {
            // return 'error';
            return view('website.404', $data);
        } else {
            return view('website.project-detail', $data);
        }
    }

    public function blogs()
    {
        Session::put('page', 'blogs');
        $data['page_name'] = trans('site/home.blogs');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        $data['blogs'] = Blog::where('status', 'active')->paginate(6);
        return view('website.blogs', $data);
    }

    public function blogDetails($slug)
    {
        Session::put('page', 'blog-details');
        $data['page_name'] = trans('site/home.blog-details');
        $data['webDetails'] = Setting::first();
        $data['contactDetails'] = Contact::first();
        $data['aboutDetails'] = About::first();
        $data['headerSections'] = Section::where('status', 'active')->limit(5)->get();
        $data['footerSections'] = Section::where('status', 'active')->limit(4)->get();
        //For Status online Or Offline//
        if ($data['webDetails']->status ==  'offline') {
            return view('website.comingsoon', $data);
        }
        if (app()->getLocale() === 'ar' ? 'ar' : '') {
            // return $lang = 'ar';
            $data['details'] = Blog::with('admin')->where('slug->ar', $slug)->first();
        } else {
            // return $lang = 'en';
            $data['details'] = Blog::with('admin')->where('slug->en', $slug)->first();
        }
        $data['sectionsCount'] = Section::where('status', 'active')->limit(7)->withCount('services')->get();
        $data['lastBlog'] = Blog::with('admin')->orderBy('id', 'Desc')->where('id', '!=', $data['details']['id'])->where('status', 'active')->limit(3)->get();
        if (!$data['details']) {
            // return 'error';
            return view('website.404', $data);
        } else {
            return view('website.blog-detail', $data);
        }
    }
}
