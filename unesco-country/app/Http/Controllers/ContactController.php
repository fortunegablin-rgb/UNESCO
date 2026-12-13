<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\ContactNotifications;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $content = Site::content();

        return view('contact', [
            'contact' => $content['contact'],
            'org' => $content['org'],
            'sectors' => Site::sectors(),
        ]);
    }

    /**
     * Receive an enquiry from the public.
     *
     * Enquiries are persisted for the Secretariat to action. No email address
     * is invented: routing of stored enquiries is an operational decision.
     */
    public function store(Request $request): RedirectResponse
    {
        $sectorSlugs = array_keys(Site::sectors());

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'organisation' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'enquiry_area' => ['required', 'string', Rule::in(array_merge(['general'], $sectorSlugs))],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => __('Please confirm that the Commission may use your details to respond to this enquiry.'),
            'message.min' => __('Please provide a little more detail (at least 20 characters).'),
        ]);

        $enquiry = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organisation' => $validated['organisation'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'enquiry_area' => $validated['enquiry_area'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        app(ContactNotifications::class)->dispatch($enquiry);

        return redirect()
            ->route('contact', ['language' => app()->getLocale()])
            ->with('contact_status', __('Thank you. Your enquiry has been received by the ZIMNATCOM Secretariat and will be directed to the relevant programme area.'));
    }
}
