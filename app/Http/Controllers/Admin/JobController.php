<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('category')->latest()->get();
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.jobs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'required_skills' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'required|string',
            'work_type' => 'required|in:remote,on-site,hybrid',
            'salary' => 'nullable|numeric',
            'application_deadline' => 'required|date',
        ]);

        Job::create($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job created.');
    }

    public function edit(Job $job)
    {
        $categories = Category::all();
        return view('admin.jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'required_skills' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'required|string',
            'work_type' => 'required|in:remote,on-site,hybrid',
            'salary' => 'nullable|numeric',
            'application_deadline' => 'required|date',
        ]);

        $job->update($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated.');
    }

    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted.');
    }

    public function candidates()
    {
        $candidates = User::where('role', 'candidate')->get();
        return view('admin.candidates', compact('candidates'));
    }

    public function applications()
    {
        $applications = JobApplication::with('user', 'job')->get();
        return view('admin.applications', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, JobApplication $application)
    {
    $request->validate([
        'status' => 'required|in:accepted,rejected',
    ]);

    $application->update(['status' => $request->status]);

    return back()->with('success', 'Application status updated.');
    }
}