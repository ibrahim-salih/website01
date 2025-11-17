<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Setting;
use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\ContactUser;
use Image;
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

class SettingsController extends Controller
{
    use MsgTrait;
    public function index()
    {
        Session::put('page', 'settings');
        // return Section::all();
        $setting = Setting::first();
        if (is_null($setting)) {
            // Table is empty.
            return to_route('settings.create');
        } else {
            // Table is not empty.
            return to_route('settings.edit', ['id' => 1]);
        }
    }

    public function settingStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Setting::where('id', $request->id)->update(['status' => 'online']);
            $active = 'online';
        } else {
            Setting::where('id', $request->id)->update(['status' => 'offline']);
            $active = 'offline';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        Session::put('page', 'settings');
        $setting = Setting::first();
        if (!is_null($setting)) {
            // Table is not empty.
            return to_route('settings.edit');
        }
        return view('admin.settings.create');
    }

    public function store(StoreSettingRequest $request)
    {
        if ($request->hasFile('logo')) {
            $file_tmp2 = $request->file('logo');
            if ($file_tmp2->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('logo'));
                // main image upload on folder code
                $iamgeName = time().'.'.$request->file('logo')->getClientOriginalExtension();
                $destinnationPath = 'uploads/settings/';
                $image->resize(191, 106);
                $image->save($destinnationPath.$iamgeName);
                $image = 'uploads/settings/' . $iamgeName;
                // $image = $imagePath;
                // $extension = $file_tmp2->getClientOriginalExtension();
                // $fileName = rand(111, 99999) . '.' . $extension;
                // $filePath = 'uploads/settings/';
                // $file_tmp2->move($filePath, $fileName);
                // $logo = 'uploads/settings/' . $fileName;
            }
        } else {
            $logo = NULL;
        }
        if ($request->hasFile('favicon')) {
            $file_tmp2 = $request->file('favicon');
            if ($file_tmp2->isValid()) {
                // $manager = new ImageManager(new Driver());
                // $image = $manager->read($request->file('logo'));
                // // main image upload on folder code
                // $iamgeName = time().'.'.$request->file('logo')->getClientOriginalExtension();
                // $destinnationPath = 'uploads/settings/';
                // $image->resize(32,32);
                // $image->save($destinnationPath.$iamgeName);
                // $image = 'uploads/settings/' . $iamgeName;
                $extension = time().'.'.$request->file('favicon')->getClientOriginalExtension();
                $fileName = rand(111, 99999) . '.' . $extension;
                $filePath = 'uploads/settings/';
                $file_tmp2->move($filePath, $fileName);
                // //insert file name in table
                $favicon = 'uploads/settings/' . $fileName;
            }
        } else {
            $favicon = NULL;
        }
        try {
            Setting::create([
                'siteName' => ['en' => $request->name_en, 'ar' => $request->name_ar],
                'favicon' => $favicon,
                'logo' => $logo,
                'address' => ['en' => $request->address_en, 'ar' => $request->address_ar],
                'meta_description' => ['en' => $request->meta_description_en, 'ar' => $request->meta_description_ar],
                'meta_keywords' => ['en' => $request->meta_keywords_en, 'ar' => $request->meta_keywords_ar],
                'status' => $request->status,
            ]);
            return redirect('dashboard/settings')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/settings')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Setting $setting)
    {
        //
    }

    public function edit(Setting $setting)
    {
        Session::put('page', 'settings');
        $setting = Setting::first();
        if (is_null($setting)) {
            // Table is empty.
            return to_route('settings.create');
        }
        $webDetails = Setting::first();
        return view('admin.settings.edit')->with(compact('setting','webDetails'));
    }

    public function update(UpdateSettingRequest $request, Setting $setting)
    {
        $setting = Setting::findOrFail($request->id);
        $logo = $setting->logo;
        if ($request->hasFile('logo')) {
            $image_tmp = $request->file('logo');
            if ($image_tmp->isValid()) {
                if ($setting->logo != null || $setting->logo != '') {
                    // user doesn't exist
                    if (File::exists(public_path($setting->logo))) {
                        //dd('File exists.');
                        unlink(public_path($setting->logo));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('logo'));
                // main image upload on folder code
                $iamgeName = time().'.'.$request->file('logo')->getClientOriginalExtension();
                $destinnationPath = 'uploads/settings/';
                $image->resize(191, 106);
                $image->save($destinnationPath.$iamgeName);
                $logo = 'uploads/settings/' . $iamgeName;
            }
        }
        $favicon = $setting->favicon;
        if ($request->hasFile('favicon')) {
            $image_tmp2 = $request->file('favicon');
            if ($image_tmp2->isValid()) {
                if ($setting->favicon != null || $setting->favicon != '') {
                    // user doesn't exist
                    if (File::exists(public_path($setting->favicon))) {
                        //dd('File exists.');
                        unlink(public_path($setting->favicon));
                    }
                }
                // $manager = new ImageManager(new Driver());
                // $image = $manager->read($request->file('favicon'));
                // main image upload on folder code
                // $iamgeName = time().'.'.$request->file('favicon')->getClientOriginalExtension();
                // $destinnationPath = 'uploads/settings/';
                // $image->resize(32,32);
                // $image->save($destinnationPath.$iamgeName);
                // $favicon = 'uploads/settings/' . $iamgeName;
                //old
                $extension = time().'.'.$request->file('favicon')->getClientOriginalExtension();
                $fileName = rand(111, 99999) . '.' . $extension;
                $filePath = 'uploads/settings/';
                $image_tmp2->move($filePath, $fileName);
                // //insert file name in table
                $favicon = 'uploads/settings/' . $fileName;
            }
        }
        try {
            $setting->update([
                'siteName' => ['en' => $request->name_en, 'ar' => $request->name_ar],
                'favicon' => $favicon,
                'logo' => $logo,
                'address' => ['en' => $request->address_en, 'ar' => $request->address_ar],
                'meta_description' => ['en' => $request->meta_description_en, 'ar' => $request->meta_description_ar],
                'meta_keywords' => ['en' => $request->meta_keywords_en, 'ar' => $request->meta_keywords_ar],
                'soondate' => $request->soondate,
                'status' => $request->status,
            ]);
            return redirect()->back()->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/settings')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Setting $setting)
    {
        //
    }

     public function contacts()
    {
        Session::put('page', 'userContacts');
        // return Section::all();
        $userContacts = ContactUser::select('*')->paginate(10);
        return view('admin.settings.contacts')->with(compact('userContacts'));
    }

    public function subscribers()
    {
        Session::put('page', 'subscribers');
        // return Section::all();
        // $subscribers = Subscriber::select('*')->paginate(10);
        // return view('dashboard.settings.subscribers')->with(compact('subscribers'));
    }

    public function destroySubscribers($id){
        Session::put('page', 'posts');
        // $post = Subscriber::where('id', $id)->first();
        // Subscriber::where('id', $id)->forceDelete();

        // return redirect()->back()->with('success_message', 'تم الحذف ');
    }

    public function destroyContacts($id){
        Session::put('page', 'userContacts');
        ContactUser::where('id', $id)->forceDelete();

        return redirect()->back()->with('success_message', 'تم الحذف ');
    }

}
