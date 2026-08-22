<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        $user = auth()->user();
        $context = $this->buildContext($user);

        $reply = $this->askGroq($request->input('message'), $context, $user);

        return response()->json(['reply' => $reply]);
    }

    private function buildContext(User $user): string
    {
        if ($user->role === 'admin') {
            $totalCandidates = User::where('role', 'candidate')->count();
            $totalJobs = Job::count();
            $totalApplications = JobApplication::count();

            $jobLines = [];
            foreach (Job::with('category')->get() as $j) {
                $categoryName = $j->category ? $j->category->name : 'General';
                $salary = $j->salary ? number_format($j->salary) : 'not specified';
                $jobLines[] = '- ' . $j->title . ' (' . $categoryName . ', ' . $j->location . ', ' . $j->work_type . '), salary: ' . $salary;
            }
            $jobsList = implode("\n", $jobLines);

            $text = "You are an assistant for the admin of a job board platform. Current data:\n";
            $text .= "Total candidates: " . $totalCandidates . "\n";
            $text .= "Total jobs: " . $totalJobs . "\n";
            $text .= "Total applications: " . $totalApplications . "\n";
            $text .= "Jobs list:\n" . $jobsList . "\n\n";
            $text .= "Answer the admin's questions using this data when relevant. Be concise and helpful.";

            return $text;
        }

        $jobLines = [];
        foreach (Job::with('category')->get() as $j) {
            $categoryName = $j->category ? $j->category->name : 'General';
            $salary = $j->salary ? number_format($j->salary) : 'not specified';
            $jobLines[] = '- ' . $j->title . ' (' . $categoryName . '), skills needed: ' . $j->required_skills . ', location: ' . $j->location . ', type: ' . $j->work_type . ', salary: ' . $salary;
        }
        $jobsList = implode("\n", $jobLines);

        $skills = $user->skills ? $user->skills : 'not set';
        $jobTitle = $user->job_title ? $user->job_title : 'not set';
        $bio = $user->bio ? $user->bio : 'not set';

        $text = "You are a career assistant for a candidate on a job board platform.\n";
        $text .= "Candidate profile: Name: " . $user->name . ", Job Title: " . $jobTitle . ", Skills: " . $skills . ", Bio: " . $bio . "\n\n";
        $text .= "Available jobs:\n" . $jobsList . "\n\n";
        $text .= "Answer the candidate's questions using this data when relevant (e.g. recommend jobs matching their skills, suggest skills to learn). You can also answer general career-related questions. Be concise and friendly.";

        return $text;
    }

    private function askGroq(string $message, string $context, User $user): string
    {
        try {
            $response = Http::withToken(config('services.groq.key'))
                ->timeout(20)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'openai/gpt-oss-120b',
                    'messages' => [
                        ['role' => 'system', 'content' => $context],
                        ['role' => 'user', 'content' => $message],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 500,
                ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content') ?? 'Sorry, I could not generate a response.';
            }

            return 'DEBUG ERROR: ' . $response->status() . ' - ' . $response->body();
        } catch (\Exception $e) {
            return 'DEBUG ERROR: ' . $e->getMessage();
        }
    }
}