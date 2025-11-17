<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Admin;
use App\Models\Section;
use App\Models\Setting;
use App\Traits\MsgTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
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

class ServiceController extends Controller
{
    use MsgTrait;
    function __construct()
    {
        $this->middleware('permission:service-list|service-create|service-edit|service-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:service-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:service-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:service-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        Session::put('page', 'services');
        $page_name = trans('admin/services.services');
        // return 'services';
        $services = Service::paginate(15);
        $webDetails = Setting::first();
        return view('admin.services.index')->with(compact('services','webDetails'));
    }

    public function serviceStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Service::where('id', $request->id)->update(['status' => 'active']);
            $active = 'active';
        } else {
            Service::where('id', $request->id)->update(['status' => 'inactive']);
            $active = 'inactive';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        Session::put('page', 'services');
        $page_name = trans('admin/services.services');
        $webDetails = Setting::first();
        return view('admin.services.create')->with(compact('page_name','webDetails'));
    }

    public function store(StoreServiceRequest $request)
    {
        if ($request->hasFile('image')) {
            $file_tmp = $request->file('image');
            if ($file_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/services/';
                $image->resize(700, 435);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/services/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        // end image
        if ($request->hasFile('file')) {}
        //end file
        try {
            Service::create([
                'admin_id' => Auth::guard('admin')->user()->id,
                'title' => ['en' => $request->title_en, 'ar' => $request->title_ar],
                'slug' => ['en' => $this->Slug($request->title_en), 'ar' => $this->Slug($request->title_ar)],
                'image' => $image,
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'status' => $request->status,
                'meta_description' => ['en' => $request->meta_description_en, 'ar' => $request->meta_description_ar],
                'meta_keywords' => ['en' => $request->meta_keywords_en, 'ar' => $request->meta_keywords_ar],
            ]);
            return redirect('dashboard/services')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/services')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Service $service)
    {
        //
    }

    public function edit(Service $service)
    {
        Session::put('page', 'services');
        $page_name = trans('admin/services.services');
        $webDetails = Setting::first();
        return view('admin.services.edit')->with(compact('service','page_name','webDetails'));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $service = Service::findOrFail($request->id);
        $image = $service->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($service->image != null || $service->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($service->image))) {
                        //dd('File exists.');
                        unlink(public_path($service->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/services/';
                $image->resize(700, 435);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/services/' . $iamgeName;
            }
        }
        try {
            $service->update([
                'admin_id' => Auth::guard('admin')->user()->id,
                'title' => ['en' => $request->title_en, 'ar' => $request->title_ar],
                'slug' => ['en' => $this->Slug($request->title_en), 'ar' => $this->Slug($request->title_ar)],
                'image' => $image,
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'status' => $request->status,
                'meta_description' => ['en' => $request->meta_description_en, 'ar' => $request->meta_description_ar],
                'meta_keywords' => ['en' => $request->meta_keywords_en, 'ar' => $request->meta_keywords_ar],
            ]);
            return redirect('dashboard/services')->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/services')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Service $service, $id)
    {
        Session::put('page', 'services');
        $service = Service::find('id', $id);
        if ($service->image != null || $service->image != '') {
            // user doesn't exist
            if (File::exists(public_path($service->image))) {
                //dd('File exists.');
                unlink(public_path($service->image));
            }
            Service::where('id', $id)->forceDelete();
        } else {
            Service::where('id', $id)->forceDelete();
        }
        // other actions
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
    }

    public function trashed()
    {
        Session::put('page', 'services-trashed');
        $webDetails = Setting::first();
        $services = Service::onlyTrashed()->select('*')->paginate(20);
        return view('admin.services.trashed')->with(compact('services','webDetails'));
    }
    public function softDelete(Request $request, $id)
    {
        Service::where('id', $id)->delete();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
        // return redirect()->route('admin.services.trashed');
    }
    public function restore($id)
    {
        Service::where('id', $id)->restore();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessRestoreMsg());
        // return redirect()->route('admin.services.index');
    }
    public function restoreAll()
    {
        Service::onlyTrashed()->restore();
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
