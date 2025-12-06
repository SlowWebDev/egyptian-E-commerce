<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Setting;

class ContactController extends Controller
{
    public function index()
    {
        $contactSettings = [
            'contact_title' => Setting::get('contact_information_title', 'Contact Information'),
            'address_title' => Setting::get('contact_address_title', 'Our Address'),
            'address_content' => Setting::get('contact_address_content', ''),
            'email_title' => Setting::get('contact_email_title', 'Email Us'),
            'email_content' => Setting::get('contact_email_content', ''),
            'phone_title' => Setting::get('contact_phone_title', 'Call Us'),
            'phone_content' => Setting::get('contact_phone_content', ''),
            'map_embed_url' => Setting::get('contact_map_embed_url', ''),
        ];

        return view('pages.contact', compact('contactSettings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        // Rate limiting: Check submissions in last 10 minutes from same email or IP
        $cacheKey = 'contact_' . md5(strtolower($validated['email']) . $request->ip());

        if (cache()->has($cacheKey)) {
            $msg = 'انتظر بعض من الوقت وحاول مجددا';

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                ]);
            }

            return redirect()->back()->with('error', $msg);
        }

        cache()->put($cacheKey, true, now()->addMinutes(2));

        // Save to database
        Contact::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        $successMessage = 'شكرًا لتواصلك معنا، سيتم الرد عليك في أقرب وقت.';

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage
            ]);
        }

        return redirect()->back()->with('success', $successMessage);
    }
}