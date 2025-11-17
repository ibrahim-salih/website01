<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\About;
use App\Http\Requests\StoreAboutRequest;
use App\Http\Requests\UpdateAboutRequest;
use App\Models\Contact;
use App\Models\Setting;
use App\Traits\MsgTrait;
// use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Typography\FontFactory;

class AboutController extends Controller
{
    use MsgTrait;
    public function index()
    {
        Session::put('page', 'abouts');
        // return Section::all();
        $abouts = About::first();
        if (is_null($abouts)) {
            // Table is empty.
            return to_route('aboutus.create');
        } else {
            // Table is not empty.
            return to_route('aboutus.edit', ['id' => 1]);
        }
    }

    public function create()
    {
        Session::put('page', 'abouts');
        $abouts = About::first();
        if (!is_null($abouts)) {
            // Table is not empty.
            return to_route('aboutus.edit');
        }
        $webDetails = Setting::first();
        return view('admin.abouts.create')->with(compact('webDetails'));
    }

    public function store(StoreAboutRequest $request)
    {
        if ($request->hasFile('image')) {
            $file_tmp2 = $request->file('image');
            if ($file_tmp2->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/settings/';
                $image->resize(540, 458);
                $image->save($destinnationPath . $iamgeName);
                $image = 'uploads/settings/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        try {
            About::create([
                'about_title' => ['en' => $request->about_title_en, 'ar' => $request->about_title_ar],
                'about_slug' => ['en' => $this->Slug($request->about_title_en), 'ar' => $this->Slug($request->about_title_ar)],
                'about_description' => ['en' => $request->about_description_en, 'ar' => $request->about_description_ar],
                'why_title' => ['en' => $request->why_title_en, 'ar' => $request->why_title_ar],
                'image' => $image,
                'why_description' => ['en' => $request->why_description_en, 'ar' => $request->why_description_ar],
                'goals_title' => ['en' => $request->goals_title_en, 'ar' => $request->goals_title_ar],
                'goals_description' => ['en' => $request->goals_description_en, 'ar' => $request->goals_description_ar],
                'meta_description' => ['en' => $request->meta_description_en, 'ar' => $request->meta_description_ar],
                'meta_keywords' => ['en' => $request->meta_keywords_en, 'ar' => $request->meta_keywords_ar],
            ]);
            return redirect('dashboard/abouts')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/abouts')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(About $about)
    {
        //
    }

    public function edit(About $about)
    {
        Session::put('page', 'abouts');
        $about = About::first();
        if (is_null($about)) {
            // Table is empty.
            return to_route('aboutus.create');
        }
        $webDetails = Setting::first();
        return view('admin.abouts.edit')->with(compact('about','webDetails'));
    }

    public function update(UpdateAboutRequest $request, About $about)
    {
        $about = About::findOrFail($request->id);
        $image = $about->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($about->image != null || $about->image != '') {
                    // user doesn't exist
                    if (File::exists(public_path($about->image))) {
                        //dd('File exists.');
                        unlink(public_path($about->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time().'.'.$request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/settings/';
                $image->resize(540,458);
                $image->save($destinnationPath.$iamgeName);
                $image = 'uploads/settings/' . $iamgeName;
                // $image = Image::make($request->file('image'));
                // $imageName = time() . '-' . $request->file('image')->getClientOriginalExtension();
                // $destinationPath = public_path('uploads/settings/');
                // $image->save($destinationPath . $imageName);
                // $image->resize(540,458);
                // $image = 'uploads/settings/' . $imageName;
            }
        }
        $image2 = $about->image2;
        if ($request->hasFile('image2')) {
            $image_tmp2 = $request->file('image2');
            if ($image_tmp2->isValid()) {
                if ($about->image2 != null || $about->image2 != '') {
                    // user doesn't exist
                    if (File::exists(public_path($about->image2))) {
                        //dd('File exists.');
                        unlink(public_path($about->image2));
                    }
                }
                $manager2 = new ImageManager(new Driver());
                $image2 = $manager2->read($request->file('image2'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image2')->getClientOriginalExtension();
                $destinnationPath = 'uploads/settings/';
                $image2->resize(322, 269);
                $image2->save($destinnationPath . $iamgeName);
                $image2 = 'uploads/settings/' . $iamgeName;
                
                // $image2 = Image::make($request->file('image2'));
                // $imageName2 = time() . '-' . $request->file('image2')->getClientOriginalExtension();
                // $destinationPath2 = public_path('uploads/settings/');
                // $image2->save($destinationPath2 . $imageName2);
                // $image2->resize(540,458);
                // $image2 = 'uploads/settings/' . $imageName2;
            }
        }
        $image3 = $about->image3;
        if ($request->hasFile('image3')) {
            $image_tmp3 = $request->file('image3');
            if ($image_tmp3->isValid()) {
                if ($about->image3 != null || $about->image3 != '') {
                    // user doesn't exist
                    if (File::exists(public_path($about->image3))) {
                        //dd('File exists.');
                        unlink(public_path($about->image3));
                    }
                }
                $manager3 = new ImageManager(new Driver());
                $image3 = $manager3->read($request->file('image3'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image3')->getClientOriginalExtension();
                $destinnationPath = 'uploads/settings/';
                $image3->resize(322, 269);
                $image3->save($destinnationPath . $iamgeName);
                $image3 = 'uploads/settings/' . $iamgeName;
                // $image3 = Image::make($request->file('image3'));
                // $imageName3 = time() . '-' . $request->file('image3')->getClientOriginalExtension();
                // $destinationPath3 = public_path('uploads/settings/');
                // $image3->save($destinationPath3 . $imageName3);
                // $image3->resize(540,458);
                // $image3 = 'uploads/settings/' . $imageName3;
            }
        }

        try {
            $about->update([
                'about_title' => ['en' => $request->about_title_en, 'ar' => $request->about_title_ar],
                'about_title2' => ['en' => $request->about_title2_en, 'ar' => $request->about_title2_ar],
                'about_slug' => ['en' => $this->Slug($request->about_title_en), 'ar' => $this->Slug($request->about_title_ar)],
                'about_description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                // 'why_title' => ['en' => $request->why_title_en, 'ar' => $request->why_title_ar],
                'image' => $image,
                'image2' => $image2,
                'image3' => $image3,
                'vurl' => $request->vurl,
                'workfrom' => $request->workfrom,
                'endprojects' => $request->endprojects,
                'newprojects' => $request->newprojects,
                'staf' => $request->staf,
                // 'why_description' => ['en' => $request->why_description_en, 'ar' => $request->why_description_ar],
                // 'goals_title' => ['en' => $request->goals_title_en, 'ar' => $request->goals_title_ar],
                // 'goals_description' => ['en' => $request->goals_description_en, 'ar' => $request->goals_description_ar],
                'meta_description' => ['en' => $request->meta_description_en, 'ar' => $request->meta_description_ar],
                'meta_keywords' => ['en' => $request->meta_keywords_en, 'ar' => $request->meta_keywords_ar],
            ]);
            return redirect()->back()->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/aboutus')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(About $about)
    {
        //
    }

    public function Slug($string, $separator = '-')
    {
        if (is_null($string)) {
            return "";
        }
        $string = trim($string);
        $string = mb_strtolower($string, "UTF-8");;
        $string = preg_replace("/[^a-z0-9_\sءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]#u/", "", $string);
        $string = preg_replace("/[\s-]+/", " ", $string);
        $string = preg_replace("/[\s_]/", $separator, $string);
        return $string;
    }
}
