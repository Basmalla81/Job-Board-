<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('category')->latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function show(Job $job)
    {
        $hasApplied = auth()->user()->jobApplications()->where('job_id', $job->id)->exists();
        return view('jobs.show', compact('job', 'hasApplied'));
    }
}