<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'job_id' => 'required',
            'cv' => 'required|file|mimes:pdf|max:2048',
        ]);

        $cvPath = $request->file('cv')->store('cvs', 'public');

        $application = Application::create([
            'name' => $request->name,
            'email' => $request->email,
            'job_id' => $request->job_id,
            'cv_path' => $cvPath,
        ]);

        // Use `->text()` instead of `setBody()`
        Mail::send([], [], function ($message) use ($application, $cvPath) {
            $message->to('admin@example.com')
                ->subject('New Job Application Received')
                ->text("A new job application has been submitted:\n\n" .
                    "Name: {$application->name}\n" .
                    "Email: {$application->email}\n" .
                    "Job ID: {$application->job_id}")
                ->attach(storage_path("app/public/{$cvPath}"));
        });

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }
}
