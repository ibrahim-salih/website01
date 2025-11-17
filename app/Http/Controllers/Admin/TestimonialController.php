<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Testimonial;
use App\Http\Requests\StoreTestimonialRequest;
use App\Http\Requests\UpdateTestimonialRequest;
use App\Models\Admin;
use App\Models\Setting;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Traits\MsgTrait;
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

class TestimonialController extends Controller
{
    use MsgTrait;
    function __construct()
    {
        $this->middleware('permission:testimonial-list|testimonial-create|testimonial-edit|testimonial-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:testimonial-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:testimonial-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:testimonial-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        Session::put('page', 'testimonials');
        $page_name = trans('admin/testimonials.testimonials');
        // return 'testimonials';
        $testimonials = Testimonial::paginate(15);
        $webDetails = Setting::first();
        return view('admin.testimonials.index')->with(compact('page_name','testimonials','webDetails'));
    }

    public function testimonialStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Testimonial::where('id', $request->id)->update(['status' => 'active']);
            $active = 'active';
        } else {
            Testimonial::where('id', $request->id)->update(['status' => 'inactive']);
            $active = 'inactive';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        Session::put('page', 'testimonials');
        $page_name = trans('admin/testimonials.testimonials');
        $webDetails = Setting::first();
        return view('admin.testimonials.create')->with(compact('page_name','webDetails'));
    }

    public function store(StoreTestimonialRequest $request)
    {
         if ($request->hasFile('image')) {
            $file_tmp = $request->file('image');
            if ($file_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/testimonials/';
                $image->resize(110, 110);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/testimonials/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        // end image
        try {
            Testimonial::create([
                'fullname' => ['en' => $request->fullname_en, 'ar' => $request->fullname_ar],
                'job' => ['en' => $request->job_en, 'ar' => $request->job_ar],
                'image' => $image,
                'country' => ['en' => $request->country_en, 'ar' => $request->country_ar],
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'faceLink' => $request->faceLink,
                'twLink' => $request->twLink,
                'linLink' => $request->linLink,
                'mobile' => $request->mobile,
                // 'link' => $request->link,
                'status' => $request->status,
            ]);
            return redirect('dashboard/testimonials')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/testimonials')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Testimonial $testimonial)
    {
        //
    }

    public function edit(Testimonial $testimonial)
    {
        Session::put('page', 'testimonials');
        $page_name = trans('admin/testimonials.testimonials');
        $webDetails = Setting::first();
        return view('admin.testimonials.edit')->with(compact('page_name','testimonial','webDetails'));
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial)
    {
        $testimonial = Testimonial::findOrFail($request->id);
        $image = $testimonial->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($testimonial->image != null || $testimonial->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($testimonial->image))) {
                        //dd('File exists.');
                        unlink(public_path($testimonial->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/testimonials/';
                $image->resize(110, 110);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/testimonials/' . $iamgeName;
            }
        }
        try {
            $testimonial->update([
                'fullname' => ['en' => $request->fullname_en, 'ar' => $request->fullname_ar],
                'job' => ['en' => $request->job_en, 'ar' => $request->job_ar],
                'image' => $image,
                'country' => ['en' => $request->country_en, 'ar' => $request->country_ar],
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'faceLink' => $request->faceLink,
                'twLink' => $request->twLink,
                'linLink' => $request->linLink,
                'mobile' => $request->mobile,
                // 'link' => $request->link,
                'status' => $request->status,
            ]);
            return redirect('dashboard/testimonials')->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/testimonials')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Testimonial $testimonial, $id)
    {
         $testimonial = Testimonial::find($id);
        if ($testimonial->image != null || $testimonial->image != '') {
            // user doesn't exist
            if (File::exists(public_path($testimonial->image))) {
                //dd('File exists.');
                unlink(public_path($testimonial->image));
            }
            Testimonial::where('id', $id)->forceDelete();
        } else {
            Testimonial::where('id', $id)->forceDelete();
        }
        // other actions
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
    }

    public function trashed()
    {
        Session::put('page', 'testimonials-trashed');
        $testimonials = Testimonial::onlyTrashed()->select('*')->paginate(20);
        $webDetails = Setting::first();
        return view('admin.testimonials.trashed')->with(compact('testimonials','webDetails'));
    }
    public function softDelete(Request $request, $id)
    {
        Testimonial::where('id', $id)->delete();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
        // return redirect()->route('admin.services.trashed');
    }
    public function restore($id)
    {
        Testimonial::where('id', $id)->restore();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessRestoreMsg());
        // return redirect()->route('admin.services.index');
    }
    public function restoreAll()
    {
        Testimonial::onlyTrashed()->restore();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessRestoreMsg());
        // return redirect()->route('admin.services.index');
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
