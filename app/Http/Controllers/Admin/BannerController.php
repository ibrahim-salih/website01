<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Banner;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use App\Traits\MsgTrait;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Admin;
use App\Models\Setting;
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

class BannerController extends Controller
{
    use MsgTrait;
    function __construct()
    {
        $this->middleware('permission:banner-list|banner-create|banner-edit|banner-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:banner-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:banner-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:banner-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        Session::put('page', 'banners');
        $page_name = trans('admin/banners.Banners');
        // return 'banners';
        $fdjj = 'ban';
        $banners = Banner::paginate(15);
        $webDetails = Setting::first();
        return view('admin.banners.index')->with(compact('banners', 'webDetails'));
    }

    public function bannerStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Banner::where('id', $request->id)->update(['status' => 'active']);
            $active = 'active';
        } else {
            Banner::where('id', $request->id)->update(['status' => 'inactive']);
            $active = 'inactive';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        Session::put('page', 'banners');
        $page_name = trans('admin/banners.Banners');
        $webDetails = Setting::first();
        return view('admin.banners.create')->with(compact('page_name', 'webDetails'));
    }

    public function store(StoreBannerRequest $request)
    {
        if ($request->hasFile('image')) {
            $file_tmp = $request->file('image');
            if ($file_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/banners/';
                $image->resize(4096, 2302);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/banners/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        try {
            Banner::create([
                'admin_id' => Auth::guard('admin')->user()->id,
                'title' => ['en' => $request->title_en, 'ar' => $request->title_ar],
                'slug' => ['en' => $this->Slug($request->title_en), 'ar' => $this->Slug($request->title_ar)],
                'image' => $image,
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'link' => $request->link,
                'status' => $request->status,
            ]);
            return redirect('dashboard/banners')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/banners')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Banner $banner)
    {
        Session::put('page', 'banners');
        $webDetails = Setting::first();
        $page_name = trans('admin/banners.Banners');
    }

    public function edit(Banner $banner)
    {
        Session::put('page', 'banners');
        $page_name = trans('admin/banners.Banners');
        $webDetails = Setting::first();
        return view('admin.banners.edit')->with(compact('banner', 'page_name', 'webDetails'));
    }

    public function update(UpdateBannerRequest $request, Banner $banner)
    {
        $banner = Banner::findOrFail($request->id);
        $image = $banner->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($banner->image != null || $banner->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($banner->image))) {
                        //dd('File exists.');
                        unlink(public_path($banner->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/banners/';
                $image->resize(4096, 2302);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/banners/' . $iamgeName;
            }
        }
        try {
            $banner->update([
                'admin_id' => Auth::guard('admin')->user()->id,
                'title' => ['en' => $request->title_en, 'ar' => $request->title_ar],
                'slug' => ['en' => $this->Slug($request->title_en), 'ar' => $this->Slug($request->title_ar)],
                'image' => $image,
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'link' => $request->link,
                'status' => $request->status,
            ]);
            return redirect('dashboard/banners')->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/banners')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Banner $banner, $id)
    {
        Session::put('page', 'banners');
        $banner = Banner::find('id', $id);
        if ($banner->image != null || $banner->image != '') {
            // user doesn't exist
            if (File::exists(public_path($banner->image))) {
                //dd('File exists.');
                unlink(public_path($banner->image));
            }
            Banner::where('id', $id)->forceDelete();
        } else {
            Banner::where('id', $id)->forceDelete();
        }
        // other actions
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
    }

    public function trashed()
    {
        Session::put('page', 'banners');
        $services = Banner::onlyTrashed()->select('*')->paginate(20);
        $webDetails = Setting::first();
        return view('admin.services.trashed')->with(compact('services', 'webDetails'));
    }
    public function softDelete(Request $request, $id)
    {
        Banner::where('id', $id)->delete();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
        // return redirect()->route('admin.services.trashed');
    }
    public function restore($id)
    {
        Banner::where('id', $id)->restore();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessRestoreMsg());
        // return redirect()->route('admin.services.index');
    }
    public function restoreAll()
    {
        Banner::onlyTrashed()->restore();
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
