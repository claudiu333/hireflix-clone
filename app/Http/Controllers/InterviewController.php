<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\Question;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterviewController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isReviewer()) {
            $interviews = Interview::with('creator')->latest()->paginate(10);
            return view('interviews.index', compact('interviews'));
        }
        
        return redirect()->route('interviews.available');
    }

    public function available()
    {
        $user = Auth::user();
        $attemptedIds = collect();
        
        if ($user && $user->isCandidate()) {
            // For logged-in candidates, show public interviews and invited interviews
            $interviews = Interview::where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                })
                ->where(function($query) use ($user) {
                    $query->where('is_public', true)
                          ->orWhereHas('invitations', function($q) use ($user) {
                              $q->where('candidate_email', $user->email)
                                ->whereIn('status', ['pending', 'accepted']);
                          });
                })
                ->with('questions')
                ->latest()
                ->paginate(10);

            // Determine interviews already attempted by this candidate
            $attemptedIds = Submission::where('candidate_id', $user->id)
                ->pluck('interview_id')
                ->unique();
        } else {
            // For guests, show only public interviews
            $interviews = Interview::where('is_active', true)
                ->where('is_public', true)
                ->where(function($query) {
                    $query->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                })
                ->with('questions')
                ->latest()
                ->paginate(10);
        }
        
        return view('interviews.available', [
            'interviews' => $interviews,
            'attemptedIds' => $attemptedIds,
        ]);
    }

    public function create()
    {
        $this->authorize('create', Interview::class);
        return view('interviews.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Interview::class);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'expires_at' => 'nullable|date|after:now',
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.time_limit' => 'required|integer|min:30|max:1800',
        ]);

        $interview = Interview::create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => Auth::id(),
            'is_public' => $request->has('is_public'),
            'expires_at' => $request->expires_at,
        ]);

        foreach ($request->questions as $index => $questionData) {
            Question::create([
                'interview_id' => $interview->id,
                'question_text' => $questionData['question_text'],
                'time_limit' => $questionData['time_limit'],
                'order' => $index + 1,
            ]);
        }

        return redirect()->route('interviews.show', $interview)
            ->with('success', 'Interview created successfully!');
    }

    public function show(Interview $interview)
    {
        $interview->load(['questions', 'creator']);
        return view('interviews.show', compact('interview'));
    }

    public function take(Interview $interview)
    {
        if (!$interview->isActive()) {
            return redirect()->back()->with('error', 'This interview is no longer available.');
        }
        
        $user = Auth::user();
        
        // Check if user can take this interview
        if ($user) {
            $this->authorize('view', $interview);

            // Prevent re-attempt for authenticated candidates
            if ($user->isCandidate()) {
                $alreadyAttempted = Submission::where('candidate_id', $user->id)
                    ->where('interview_id', $interview->id)
                    ->exists();
                if ($alreadyAttempted) {
                    return redirect()->route('interviews.available')
                        ->with('error', 'You have already attempted this interview.');
                }
            }
        } else {
            // For guests, check if interview is public
            if (!$interview->isPublic()) {
                return redirect()->route('login')
                    ->with('error', 'Please login to take this interview or contact the administrator for an invitation.');
            }
        }
        
        $interview->load('questions');
        return view('interviews.take', compact('interview'));
    }

    public function edit(Interview $interview)
    {
        $this->authorize('update', $interview);
        $interview->load('questions');
        return view('interviews.edit', compact('interview'));
    }

    public function update(Request $request, Interview $interview)
    {
        $this->authorize('update', $interview);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $interview->update($request->only(['title', 'description', 'is_active', 'expires_at']));

        return redirect()->route('interviews.show', $interview)
            ->with('success', 'Interview updated successfully!');
    }

    public function destroy(Interview $interview)
    {
        $this->authorize('delete', $interview);
        
        $interview->delete();
        
        return redirect()->route('interviews.index')
            ->with('success', 'Interview deleted successfully!');
    }
}
