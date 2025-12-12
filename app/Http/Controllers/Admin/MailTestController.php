<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailTestController extends Controller
{
    public function index()
    {
        $config = [
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'from' => config('mail.from.address'),
        ];
        return view('admin.mail-test.index', compact('config'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'to' => ['required','email'],
            'subject' => ['required','string','max:150'],
            'message' => ['required','string','max:1000'],
        ]);

        Mail::raw($validated['message'], function($m) use ($validated) {
            $m->to($validated['to'])->subject($validated['subject']);
        });

        return back()->with('status', 'Email uji berhasil dikirim (cek inbox).');
    }
}

