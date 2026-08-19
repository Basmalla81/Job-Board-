<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        return response()->json(Job::with('category')->latest()->get());
    }

    public function show(Job $job)
    {
        return response()->json($job->load('category'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin($request);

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

        $job = Job::create($data);

        return response()->json($job, 201);
    }

    public function update(Request $request, Job $job)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'required_skills' => 'sometimes|required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'sometimes|required|string',
            'work_type' => 'sometimes|required|in:remote,on-site,hybrid',
            'salary' => 'nullable|numeric',
            'application_deadline' => 'sometimes|required|date',
        ]);

        $job->update($data);

        return response()->json($job);
    }

    public function destroy(Request $request, Job $job)
    {
        $this->authorizeAdmin($request);

        $job->delete();

        return response()->json(['message' => 'Job deleted successfully']);
    }

    private function authorizeAdmin(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admins only.');
        }
    }
}