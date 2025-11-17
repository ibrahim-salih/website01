<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Partner;
use App\Http\Requests\StorePartnerRequest;
use App\Http\Requests\UpdatePartnerRequest;
use App\Models\Admin;
use App\Models\Setting;
use App\Traits\MsgTrait;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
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

class PartnerController extends Controller
{
    use MsgTrait;
    function __construct()
    {
        $this->middleware('permission:partner-list|partner-create|partner-edit|partner-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:partner-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:partner-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:partner-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        Session::put('page', 'partners');
        $page_name = trans('admin/partners.partners');
        // return 'partners';
        $partners = Partner::paginate(15);
        $webDetails = Setting::first();
        return view('admin.partners.index')->with(compact('page_name','partners','webDetails'));
    }

    public function partnerStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Partner::where('id', $request->id)->update(['status' => 'active']);
            $active = 'active';
        } else {
            Partner::where('id', $request->id)->update(['status' => 'inactive']);
            $active = 'inactive';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        Session::put('page', 'partners');
        $page_name = trans('admin/partners.partners');
        $webDetails = Setting::first();
        return view('admin.partners.create')->with(compact('page_name','webDetails'));
    }

    public function store(StorePartnerRequest $request)
    {
        if ($request->hasFile('image')) {
            $file_tmp = $request->file('image');
            if ($file_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/partners/';
                $image->resize(700, 435);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/partners/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        // end image
        try {
            Partner::create([
                'fullname' => ['en' => $request->fullname_en, 'ar' => $request->fullname_ar],
                'job' => ['en' => $request->job_en, 'ar' => $request->job_ar],
                'image' => $image,
                'country' => ['en' => $request->country_en, 'ar' => $request->country_ar],
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'faceLink' => $request->faceLink,
                'twLink' => $request->twLink,
                'linLink' => $request->linLink,
                'mobile' => $request->mobile,
                'link' => $request->link,
                'status' => $request->status,
            ]);
            return redirect('dashboard/partners')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/partners')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Partner $partner)
    {
        //
    }

    public function edit(Partner $partner)
    {
         Session::put('page', 'partners');
        $page_name = trans('admin/partners.partners');
        $webDetails = Setting::first();
        return view('admin.partners.edit')->with(compact('page_name','partner','webDetails'));
    }

    public function update(UpdatePartnerRequest $request, Partner $partner)
    {
        $partner = Partner::findOrFail($request->id);
        $image = $partner->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($partner->image != null || $partner->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($partner->image))) {
                        //dd('File exists.');
                        unlink(public_path($partner->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/partners/';
                $image->resize(700, 435);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/partners/' . $iamgeName;
            }
        }
        try {
            $partner->update([
                'fullname' => ['en' => $request->fullname_en, 'ar' => $request->fullname_ar],
                'job' => ['en' => $request->job_en, 'ar' => $request->job_ar],
                'image' => $image,
                'country' => ['en' => $request->country_en, 'ar' => $request->country_ar],
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'faceLink' => $request->faceLink,
                'twLink' => $request->twLink,
                'linLink' => $request->linLink,
                'mobile' => $request->mobile,
                'link' => $request->link,
                'status' => $request->status,
            ]);
            return redirect('dashboard/partners')->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/partners')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Partner $partner, $id)
    {
        $partner = Partner::find($id);
        if ($partner->image != null || $partner->image != '') {
            // user doesn't exist
            if (File::exists(public_path($partner->image))) {
                //dd('File exists.');
                unlink(public_path($partner->image));
            }
            Partner::where('id', $id)->forceDelete();
        } else {
            Partner::where('id', $id)->forceDelete();
        }
        // other actions
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
    }

    public function trashed()
    {
        Session::put('page', 'partners-trashed');
        $webDetails = Setting::first();
        $partners = Partner::onlyTrashed()->select('*')->paginate(20);
        return view('admin.partners.trashed')->with(compact('partners','webDetails'));
    }
    public function softDelete(Request $request, $id)
    {
        Partner::where('id', $id)->delete();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
        // return redirect()->route('admin.services.trashed');
    }
    public function restore($id)
    {
        Partner::where('id', $id)->restore();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessRestoreMsg());
        // return redirect()->route('admin.services.index');
    }
    public function restoreAll()
    {
        Partner::onlyTrashed()->restore();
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
