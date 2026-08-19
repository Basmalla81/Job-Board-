<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->jobApplications()->with('job')->get()
        );
    }

    public function store(Request $request, Job $job)
    {
        $exists = $request->user()->jobApplications()->where('job_id', $job->id)->exists();

        if ($exists) {
            return response()->json(['message' => 'You already applied for this job'], 409);
        }

        $application = JobApplication::create([
            'user_id' => $request->user()->id,
            'job_id' => $job->id,
            'status' => 'pending',
        ]);

        return response()->json($application, 201);
    }

    public function destroy(Request $request, JobApplication $application)
    {
        if ($application->user_id !== $request->user()->id) {
            abort(403);
        }

        $application->delete();

        return response()->json(['message' => 'Application cancelled successfully']);
    }
}