<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function store(Job $job)
    {
        $exists = auth()->user()->jobApplications()->where('job_id', $job->id)->exists();

        if ($exists) {
            return back()->with('error', 'You already applied for this job.');
        }

        JobApplication::create([
            'user_id' => auth()->id(),
            'job_id' => $job->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Application submitted successfully.');
    }

    public function destroy(JobApplication $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        $application->delete();

        return back()->with('success', 'Application cancelled.');
    }

    public function myApplications()
    {
    $applications = auth()->user()->jobApplications()->with('job')->get();
    return view('applications.index', compact('applications'));
    }
}