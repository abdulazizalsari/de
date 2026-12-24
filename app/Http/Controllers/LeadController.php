<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\DemoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function demo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:3000'],
            'consent' => ['accepted'],
        ]);

        DemoRequest::create([
            'product_id' => $data['product_id'] ?? null,
            'name' => $data['name'],
            'company' => $data['company'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'country' => $data['country'] ?? null,
            'message' => $data['message'] ?? null,
        ]);

        return back()->with('success', __('site.demo_success'));
    }

    public function contact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'business_type' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'consent' => ['accepted'],
        ]);

        ContactMessage::create([
            'name' => $data['name'],
            'company' => $data['business_type'],
            'business_type' => $data['business_type'],
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'],
            'subject' => $data['business_type'],
            'message' => $data['message'],
        ]);

        return back()->with('success', __('site.contact_success'));
    }
}
