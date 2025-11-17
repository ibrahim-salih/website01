<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Admin;
use App\Models\Setting;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Traits\MsgTrait;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Typography\FontFactory;

class AdminController extends Controller
{
    use MsgTrait;
    function __construct()
    {
        $this->middleware('permission:admin-list|admin-create|admin-edit|admin-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        Session::put('page', 'admins');
        $page_name = trans('admin/admins.admins');
        // return 'admins';
        $admins = Admin::where('id', '!=', Auth::guard('admin')->user()->id)->paginate(15);
        return view('admin.admins.index')->with(compact('admins'));
    }

    public function adminStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Admin::where('id', $request->id)->update(['status' => 'active']);
            $active = 'active';
        } else {
            Admin::where('id', $request->id)->update(['status' => 'inactive']);
            $active = 'inactive';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        //
        $roles = Role::pluck('name', 'name')->all();
        return view('admin.admins.create')->with(compact('roles'));
    }

    public function store(StoreAdminRequest $request)
    {
        //
        // $this->validate($request, [
        //     'name' => 'required',
        //     'email' => 'required|email|unique:users,email',
        //     'password' => 'required|same:confirm-password',
        //     'roles' => 'required'
        // ]);
        // $input = $request->all();
        // $input['password'] = Hash::make($input['password']);
        // $user = Admin::create($input);
        // $user->assignRole($request->input('roles'));
        if ($request->hasFile('image')) {
            $file_tmp = $request->file('image');
            if ($file_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/admins/';
                $image->resize(415, 561);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/sections/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/admins/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        // end image
        try {
            $admin = Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'image' => $image,
                'password' => bcrypt($request->password),
                'status' => $request->status,
            ]);
            $admin->assignRole($request->input('roles'));
            return redirect('dashboard/admins')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/admins')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Admin $admin)
    {
        //
    }

    public function edit(Request $request, Admin $admin)
    {
        //
        // $user = Admin::find($id);
        // $roles = Role::pluck('name', 'name')->all();
        // $userRole = $user->roles->pluck('name', 'name')->all();
        // return view('users.edit', compact('user', 'roles', 'userRole'));
        Session::put('page', 'admins');
        $page_name = trans('admin/admins.admins');
        // return $admin;
        $roles = Role::pluck('name', 'name')->all();
        $adminRole = $admin->roles->pluck('name', 'name')->all();
        return view('admin.admins.edit')->with(compact('roles', 'page_name','admin','adminRole'));
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        //
        // $this->validate($request, [
        //     'name' => 'required',
        //     'email' => 'required|email|unique:users,email,' . $id,
        //     'password' => 'same:confirm-password',
        //     'roles' => 'required'
        // ]);
        // $input = $request->all();
        // if (!empty($input['password'])) {
        //     $input['password'] = Hash::make($input['password']);
        // } else {
        //     $input = Arr::except($input, array('password'));
        // }
        // $user = Admin::find($id);
        // $user->update($input);
        // DB::table('model_has_roles')->where('model_id', $id)->delete();
        // $user->assignRole($request->input('roles'));
        // return redirect()->route('users.index')->with('success', 'User updated successfully');
        $admin = Admin::findOrFail($request->id);
        $image = $admin->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($admin->image != null || $admin->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($admin->image))) {
                        //dd('File exists.');
                        unlink(public_path($admin->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/admins/';
                $image->resize(415, 561);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/sections/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/admins/' . $iamgeName;
            }
        }
        try {
            $admin->update([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'image' => $image,
                // 'password' => bcrypt($request->password),
                'status' => $request->status,
            ]);
            DB::table('model_has_roles')->where('model_id', $request->id)->delete();
            $admin->assignRole($request->input('roles'));
            return redirect('dashboard/admins')->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/admins')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Admin $admin,$id)
    {
        //
        // Admin::find($id)->delete();
        $admin = Admin::find($id);
        if ($admin->image != null || $admin->image != '') {
            // user doesn't exist
            if (File::exists(public_path($admin->image))) {
                //dd('File exists.');
                unlink(public_path($admin->image));
            }
             DB::table('model_has_roles')->where('model_id', $id)->delete();
            Admin::where('id', $id)->forceDelete();
            // DB::table('model_has_roles')->where('model_id', $id)->delete();
        } else {
             DB::table('model_has_roles')->where('model_id', $id)->delete();
            Admin::where('id', $id)->forceDelete();
            // DB::table('model_has_roles')->where('model_id', $id)->delete();
        }
        // other actions
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
    }

    // 
    public function checkAdminPassword(Request $request)
    {
        $data = $request->all();
        //return $data;die;
        if (Hash::check($data['current_password'], Auth::guard('admin')->user()->password)) {
            return "true";
        } else {
            return "false";
        }
    }
    public function adminPassword(){
        Session::put('page','update-admin-password');
        $adminDetails = Admin::where('email', Auth::guard('admin')->user()->email)->first();
        $webDetails = Setting::first();
        //return $webDetails;
        //meta
        $metaDetails = Setting::first();
        $page_name = trans('admin/admins.admins');
        return view('admin.admins.password')->with(compact('adminDetails','webDetails','metaDetails','page_name'));
    }

    public function updateAdminPassword(Request $request)
    {
            $data = $request->all();
            if (Hash::check($data['current_password'], Auth::guard('admin')->user()->password)) {
                //return "true";
                if ($data['new_password'] == $data['confirm_password']) {
                    Admin::where('id', Auth::guard('admin')->user()->id)->update(['password' => bcrypt($data['new_password'])]);
                    return redirect()->back()->with('success_message', $this->upPassMsg());
                } else {
                    return redirect()->back()->with('error_message', $this->passNotMsg());
                }
            } else {
                return redirect()->back()->with('error_message', $this->curPassMsg());
            }

    }

    public function adminDetails(Request $request){
        Session::put('page', 'admins');
        $adminDetails = Admin::where('email', Auth::guard('admin')->user()->email)->first();
        $webDetails = Setting::first();
        //return $webDetails;
        //meta
        $metaDetails = Setting::first();
        $page_name = trans('admin/admins.admins');
        return view('admin.admins.details')->with(compact('adminDetails','webDetails','metaDetails','page_name'));
    }

    public function updateAdminDetails(Request $request){
        $admin = Admin::where('id', Auth::guard('admin')->user()->id)->first();
        //$data = $request->all();
        if ($request->hasFile('admin_image')) {
            $file_tmp = $request->file('admin_image');
            if ($file_tmp->isValid()) {
                if ($admin->image != null || $admin->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($admin->image))) {
                        //dd('File exists.');
                        unlink(public_path($admin->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('admin_image'));
                
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('admin_image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/admins/';
                // $image->resize(350, 200);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/posts/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $path = 'uploads/admins/' . $iamgeName;
            }
        } else {
            $path = $admin->image;
        }
        try {
            $admin->name = $request->admin_name;
            $admin->image =  $path;
            //$admin->email =  $request->email;
            $admin->mobile =  $request->admin_mobile;
            $admin->save();
            return redirect()->back()->with('success_message',  $this->upPassMsg());
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', $e->getMessage());
        }
    }
}
