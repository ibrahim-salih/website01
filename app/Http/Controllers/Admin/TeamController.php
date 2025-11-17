<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Team;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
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

class TeamController extends Controller
{
    use MsgTrait;
    function __construct()
    {
        $this->middleware('permission:team-list|team-create|team-edit|team-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:team-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:team-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:team-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        Session::put('page', 'ourTeam');
        $page_name = trans('admin/team.team');
        // return 'team';
        $allteam = Team::paginate(15);
        $webDetails = Setting::first();
        return view('admin.our_team.index')->with(compact('allteam','webDetails'));
    }

    public function teamStatus(Request $request)
    {
        if ($request->mode == 'true') {
            Team::where('id', $request->id)->update(['status' => 'active']);
            $active = 'active';
        } else {
            Team::where('id', $request->id)->update(['status' => 'inactive']);
            $active = 'inactive';
        }
        return response()->json(['msg' => $this->SuccessUpdateMsg(), 'active' => $this->activeMsg(), 'status' => true]);
    }

    public function create()
    {
        Session::put('page', 'ourTeam');
        $page_name = trans('admin/team.team');
        $webDetails = Setting::first();
        return view('admin.our_team.create')->with(compact('page_name','webDetails'));
    }

    public function store(StoreTeamRequest $request)
    {
        if ($request->hasFile('image')) {
            $file_tmp = $request->file('image');
            if ($file_tmp->isValid()) {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/our_team/';
                $image->resize(700, 435);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/our_team/' . $iamgeName;
            }
        } else {
            $image = NULL;
        }
        // end image
        try {
            Team::create([
                'fullname' => ['en' => $request->fullname_en, 'ar' => $request->fullname_ar],
                'job' => ['en' => $request->job_en, 'ar' => $request->job_ar],
                'image' => $image,
                'country' => ['en' => $request->country_en, 'ar' => $request->country_ar],
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'faceLink' => $request->faceLink,
                'twLink' => $request->twLink,
                'linLink' => $request->linLink,
                'mobile' => $request->mobile,
                'status' => $request->status,
            ]);
            return redirect('dashboard/teams')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/teams')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Team $team)
    {
        //
    }

    public function edit(Team $team)
    {
        Session::put('page', 'ourTeam');
        $page_name = trans('admin/team.team');
        $webDetails = Setting::first();
        return view('admin.our_team.edit')->with(compact('page_name','team','webDetails'));
    }

    public function update(UpdateTeamRequest $request, Team $team)
    {
        $team = Team::findOrFail($request->id);
        $image = $team->image;
        if ($request->hasFile('image')) {
            $image_tmp = $request->file('image');
            if ($image_tmp->isValid()) {
                if ($team->image != null || $team->image != '') {
                    // return $post->image;
                    // user doesn't exist
                    if (File::exists(public_path($team->image))) {
                        //dd('File exists.');
                        unlink(public_path($team->image));
                    }
                }
                $manager = new ImageManager(new Driver());
                $image = $manager->read($request->file('image'));
                // main image upload on folder code
                $iamgeName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $destinnationPath = 'uploads/our_team/';
                $image->resize(707, 938);
                $image->save($destinnationPath . $iamgeName);
                // thumbnail image upload on folder code
                // $destinnationPathThumbnail = 'uploads/services/thumbnail/';
                // $image->resize(110, 110);
                // $image->save($destinnationPathThumbnail.$iamgeName);
                $image = 'uploads/our_team/' . $iamgeName;
            }
        }
        try {
            $team->update([
                'fullname' => ['en' => $request->fullname_en, 'ar' => $request->fullname_ar],
                'job' => ['en' => $request->job_en, 'ar' => $request->job_ar],
                'image' => $image,
                'country' => ['en' => $request->country_en, 'ar' => $request->country_ar],
                'description' => ['en' => $request->description_en, 'ar' => $request->description_ar],
                'faceLink' => $request->faceLink,
                'twLink' => $request->twLink,
                'linLink' => $request->linLink,
                'mobile' => $request->mobile,
                'status' => $request->status,
            ]);
            return redirect('dashboard/teams')->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/teams')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Team $team, $id)
    {
        $team = Team::find($id);
        if ($team->image != null || $team->image != '') {
            // user doesn't exist
            if (File::exists(public_path($team->image))) {
                //dd('File exists.');
                unlink(public_path($team->image));
            }
            Team::where('id', $id)->forceDelete();
        } else {
            Team::where('id', $id)->forceDelete();
        }
        // other actions
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
    }

    public function trashed()
    {
        Session::put('page', 'teams-trashed');
        $webDetails = Setting::first();
        $teams = Team::onlyTrashed()->select('*')->paginate(20);
        return view('admin.our_team.trashed')->with(compact('teams','webDetails'));
    }
    public function softDelete(Request $request, $id)
    {
        Team::where('id', $id)->delete();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessDeleteMsg());
        // return redirect()->route('admin.services.trashed');
    }
    public function restore($id)
    {
        Team::where('id', $id)->restore();
        //        return back();
        return redirect()->back()->with('success_message', $this->SuccessRestoreMsg());
        // return redirect()->route('admin.services.index');
    }
    public function restoreAll()
    {
        Team::onlyTrashed()->restore();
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
