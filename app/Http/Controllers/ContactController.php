<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiryMail;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot check against bots
        if ($request->filled('website')) {
            return redirect()->to('/#contact')->with('success', 'Thanks! Your enquiry has been received.');
        }

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:120'],
            'email'        => ['required', 'email', 'max:150'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'budget'       => ['nullable', 'string', 'max:100'],
            'message'      => ['required', 'string', 'max:3000'],
        ]);

        $inquiry = Inquiry::create([
            ...$data,
            'ip_address' => $request->ip(),
        ]);

        try {
            $recipient = config('portfolio.contact.email', env('PORTFOLIO_EMAIL', 'deeprana2150@gmail.com'));
            if ($recipient) {
                Mail::to($recipient)->send(new NewInquiryMail($inquiry));
            }
        } catch (\Throwable $e) {
            Log::warning('Inquiry email failed to send: ' . $e->getMessage());
        }

        return redirect()->to('/#contact')->with('success', 'Thanks! Your enquiry has been received. I will reply within one working day.');
    }
}
