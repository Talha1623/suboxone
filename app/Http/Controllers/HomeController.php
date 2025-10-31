<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactSubmission;
use App\Models\TopbarSetting;
use App\Models\HeroSetting;
use App\Models\AboutUsSetting;
use App\Models\PricingSetting;
use App\Models\ContactSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $topbar = TopbarSetting::first();
        $hero = HeroSetting::first();
        $aboutUs = AboutUsSetting::first();
        $pricing = PricingSetting::first();
        $contact = ContactSetting::first();
        return view('home', compact('topbar', 'hero', 'aboutUs', 'pricing', 'contact'));
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function dashboard()
    {
        $submissions = ContactSubmission::latest()->paginate(20);
        return view('dashboard.index', compact('submissions'));
    }

    public function viewSubmission(ContactSubmission $submission)
    {
        return view('dashboard.view', compact('submission'));
    }

    public function deleteSubmission(ContactSubmission $submission)
    {
        $submission->delete();
        return redirect()->route('dashboard')->with('success', 'Submission deleted successfully.');
    }

    public function allForms()
    {
        $submissions = ContactSubmission::latest()->paginate(20);
        return view('dashboard.all-forms', compact('submissions'));
    }

    public function showTopbarSettings()
    {
        $topbar = TopbarSetting::first();
        return view('dashboard.topbar', compact('topbar'));
    }

    public function updateTopbarSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $topbar = TopbarSetting::firstOrNew([]);
        $topbar->email = $request->email;
        $topbar->phone = $request->phone;
        $topbar->save();

        return redirect()->route('dashboard.topbar')->with('success', 'Top bar settings updated successfully!');
    }

    public function showHeroSettings()
    {
        $hero = HeroSetting::first();
        return view('dashboard.hero', compact('hero'));
    }

    public function updateHeroSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:500',
            'phone' => 'required|string|max:50',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $hero = HeroSetting::firstOrNew([]);
        $hero->heading = $request->heading;
        $hero->phone = $request->phone;

        $finalFilename = $request->image; // from text field if provided
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $destination = public_path('images');
            if (!is_dir($destination)) {
                @mkdir($destination, 0755, true);
            }
            $file->move($destination, $safeName);
            $finalFilename = $safeName;
        }

        if (!empty($finalFilename)) {
            $hero->image = $finalFilename;
        }

        $hero->save();

        return redirect()->route('dashboard.hero')->with('success', 'Hero section settings updated successfully!');
    }

    public function showAboutUsSettings()
    {
        $aboutUs = AboutUsSetting::first();
        return view('dashboard.about-us', compact('aboutUs'));
    }

    public function updateAboutUsSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'card1_title' => 'required|string|max:255',
            'card1_content' => 'required|string|max:1000',
            'card2_title' => 'required|string|max:255',
            'card2_content' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $aboutUs = AboutUsSetting::firstOrNew([]);
        $aboutUs->card1_title = $request->card1_title;
        $aboutUs->card1_content = $request->card1_content;
        $aboutUs->card2_title = $request->card2_title;
        $aboutUs->card2_content = $request->card2_content;
        $aboutUs->save();

        return redirect()->route('dashboard.about-us')->with('success', 'About Us section settings updated successfully!');
    }

    public function showPricingSettings()
    {
        $pricing = PricingSetting::first();
        return view('dashboard.pricing', compact('pricing'));
    }

    public function updatePricingSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'consultation_fee' => 'required|string|max:50',
            'monthly_visit_fee' => 'required|string|max:50',
            'restart_fee' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $pricing = PricingSetting::firstOrNew([]);
        $pricing->consultation_fee = $request->consultation_fee;
        $pricing->monthly_visit_fee = $request->monthly_visit_fee;
        $pricing->restart_fee = $request->restart_fee;
        $pricing->save();

        return redirect()->route('dashboard.pricing')->with('success', 'Pricing settings updated successfully!');
    }

    public function showContactSettings()
    {
        $contact = ContactSetting::first();
        return view('dashboard.contact', compact('contact'));
    }

    public function updateContactSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => 'required|string|max:500',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'hours' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $contact = ContactSetting::firstOrNew([]);
        $contact->address = $request->address;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->hours = $request->hours;
        $contact->save();

        return redirect()->route('dashboard.contact')->with('success', 'Contact section settings updated successfully!');
    }

    public function submitContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        ContactSubmission::create([
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => null,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Thank you! Your message has been sent successfully. We will get back to you within 24 hours.');
    }
}
