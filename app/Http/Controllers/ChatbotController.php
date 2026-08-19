<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        $message = strtolower($request->input('message'));
        $user = auth()->user();

        if ($user->role === 'admin') {
            $reply = $this->handleAdminQuestion($message);
        } else {
            $reply = $this->handleCandidateQuestion($message, $user);
        }

        return response()->json(['reply' => $reply]);
    }

    private function handleCandidateQuestion(string $message, User $user): string
    {
        if (Str::contains($message, ['best job', 'suitable', 'recommend'])) {
            return $this->recommendJobs($user);
        }

        if (Str::contains($message, ['match my skill', 'skills match'])) {
            return $this->matchSkills($user);
        }

        if (Str::contains($message, ['what skills', 'should i learn', 'learn'])) {
            return $this->suggestSkillsToLearn($user);
        }

        return "I can help you with: best jobs for you, jobs matching your skills, or skills you should learn. Try asking one of these!";
    }

    private function handleAdminQuestion(string $message): string
    {
        if (Str::contains($message, ['how many candidate', 'number of candidate'])) {
            $count = User::where('role', 'candidate')->count();
            return "There are {$count} registered candidates.";
        }

        if (Str::contains($message, ['most application', 'most applied'])) {
            $job = Job::withCount('applications')->orderByDesc('applications_count')->first();
            if (!$job) {
                return "No applications found yet.";
            }
            return "The job with the most applications is \"{$job->title}\" with {$job->applications_count} applications.";
        }

        if (Str::contains($message, ['list all', 'available jobs', 'all jobs'])) {
            $jobs = Job::pluck('title')->take(10);
            if ($jobs->isEmpty()) {
                return "There are no jobs available right now.";
            }
            return "Available jobs: " . $jobs->implode(', ');
        }

        if (Str::contains($message, ['programming category', 'category'])) {
            $categoryName = 'Programming';
            $jobs = Job::whereHas('category', fn ($q) => $q->where('name', 'like', "%{$categoryName}%"))->pluck('title');
            if ($jobs->isEmpty()) {
                return "No jobs found in the {$categoryName} category.";
            }
            return "Jobs in {$categoryName}: " . $jobs->implode(', ');
        }

        return "I can help you with: number of registered candidates, job with most applications, list of all jobs, or jobs in a specific category.";
    }

    private function recommendJobs(User $user): string
    {
        if (empty($user->skills) && empty($user->job_title)) {
            return "Please complete your profile (skills and job title) so I can recommend jobs for you.";
        }

        $skills = collect(explode(',', $user->skills ?? ''))->map(fn ($s) => trim(strtolower($s)))->filter();

        $jobs = Job::all()->filter(function ($job) use ($skills, $user) {
            $jobSkills = strtolower($job->required_skills);
            $matchesSkill = $skills->contains(fn ($skill) => Str::contains($jobSkills, $skill));
            $matchesTitle = $user->job_title && Str::contains(strtolower($job->title), strtolower($user->job_title));
            return $matchesSkill || $matchesTitle;
        })->take(5);

        if ($jobs->isEmpty()) {
            return "I couldn't find jobs matching your profile yet. Try browsing all available jobs.";
        }

        return "Based on your profile, here are jobs for you: " . $jobs->pluck('title')->implode(', ');
    }

    private function matchSkills(User $user): string
    {
        return $this->recommendJobs($user);
    }

    private function suggestSkillsToLearn(User $user): string
    {
        $allSkills = Job::pluck('required_skills')
            ->flatMap(fn ($s) => explode(',', $s))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->unique();

        $userSkills = collect(explode(',', $user->skills ?? ''))->map(fn ($s) => trim(strtolower($s)));

        $missing = $allSkills->filter(fn ($skill) => !$userSkills->contains(strtolower($skill)))->take(5);

        if ($missing->isEmpty()) {
            return "You already have a great skill set covering most available jobs!";
        }

        return "Consider learning these skills to unlock more opportunities: " . $missing->implode(', ');
    }
}