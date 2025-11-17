<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Setting;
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

class ContactController extends Controller
{
    use MsgTrait;
    public function index()
    {
        Session::put('page', 'contacts');
        // return Section::all();
        $contacts = Contact::first();
        if (is_null($contacts)) {
            // Table is empty.
            return to_route('dashboard.contacts.create');
        } else {
            // Table is not empty.
            return to_route('contacts.edit', ['id' => 1]);
        }
    }

    public function create()
    {
        Session::put('page', 'contacts');
        $contacts = Contact::first();
        if (!is_null($contacts)) {
            // Table is not empty.
            return to_route('contacts.edit');
        }
        return view('admin.contacts.create');
    }

    public function store(StoreContactRequest $request)
    {
        try {
            Contact::create([
                'mobile' => $request->mobile,
                'address' => ['en' => $request->address_en, 'ar' => $request->address_ar],
                'watsapp' => $request->watsapp,
                'location' => $request->location,
                'email' => $request->email,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'linkdn' => $request->linkdn,
                'google' => $request->google,
                'youtube' => $request->youtube,
                'instagram' => $request->instagram,
            ]);
            return redirect('dashboard/contacts')->with('success_message', $this->SuccessSaveMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/contacts')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function show(Contact $contact)
    {
        //
    }

    public function edit(Contact $contact)
    {
        Session::put('page', 'contacts');
        $contacts = Contact::first();
        if (is_null($contacts)) {
            // Table is empty.
            return to_route('contacts.create');
        }
        $webDetails = Setting::first();
        return view('admin.contacts.edit')->with(compact('contacts','webDetails'));
    }

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $contact = Contact::findOrFail($request->id);
        try {
            $contact->update([
                'mobile' => $request->mobile,
                'address' => ['en' => $request->address_en, 'ar' => $request->address_ar],
                'location' => $request->location,
                'watsapp' => $request->watsapp,
                'email' => $request->email,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'linkdn' => $request->linkdn,
                'google' => $request->google,
                'youtube' => $request->youtube,
                'instagram' => $request->instagram,
            ]);
            return redirect()->back()->with('success_message', $this->SuccessUpdateMsg());
        } catch (\Exception $e) {
            return redirect('dashboard/contacts')->withErrors(['error_message' => $e->getMessage()]);
        }
    }

    public function destroy(Contact $contact)
    {
        //
    }
}
