<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SubmissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['storeGuest', 'createGuest', 'guestSuccess']);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isReviewer()) {
            // Group attempts by interview + (candidate_id OR candidate_email for guests)
            $attemptsQuery = DB::table('submissions as s')
                ->join('interviews as i', 'i.id', '=', 's.interview_id')
                ->leftJoin('users as u', 'u.id', '=', 's.candidate_id')
                ->leftJoin('reviews as r', 'r.submission_id', '=', 's.id')
                ->select(
                    's.interview_id',
                    DB::raw('MAX(i.title) as interview_title'),
                    DB::raw('MAX(COALESCE(u.name, s.candidate_name)) as candidate_name'),
                    DB::raw('MAX(COALESCE(u.email, s.candidate_email)) as candidate_email'),
                    DB::raw('MAX(s.created_at) as last_submitted_at'),
                    DB::raw('COUNT(*) as answers_count'),
                    DB::raw('COUNT(r.id) as reviewed_count'),
                    DB::raw('MIN(s.id) as submission_id'),
                    DB::raw('CASE WHEN s.candidate_id IS NULL THEN 1 ELSE 0 END as is_guest'),
                    's.candidate_id'
                )
                ->when($request->filled('interview'), function ($q) use ($request) {
                    $q->where('s.interview_id', $request->interview);
                })
                ->groupBy('s.interview_id', 's.candidate_id', 's.candidate_email')
                ->orderByDesc('last_submitted_at');

            $attempts = $attemptsQuery->paginate(10);

            return view('submissions.index', compact('attempts'));
        }
        
        return redirect()->route('submissions.my-submissions');
    }

    public function mySubmissions()
    {
        $submissions = Submission::where('candidate_id', Auth::id())
            ->with(['interview', 'question', 'reviews'])
            ->latest()
            ->paginate(10);
            
        return view('submissions.my-submissions', compact('submissions'));
    }

    public function show(Submission $submission)
    {
        $this->authorize('view', $submission);
        $submission->load(['candidate', 'interview.questions', 'question', 'reviews.reviewer']);

        // Load all answers for this attempt (guest grouped by email, candidate by id)
        $answersQuery = Submission::with(['question'])
            ->where('interview_id', $submission->interview_id);
        if ($submission->candidate_id) {
            $answersQuery->where('candidate_id', $submission->candidate_id);
        } else {
            $answersQuery->whereNull('candidate_id')->where('candidate_email', $submission->candidate_email);
        }
        $answers = $answersQuery->orderBy('question_id')->with('reviews.reviewer')->get();

        // Compute average score across this attempt and collect all reviews
        $allReviews = $answers->flatMap(function ($a) { return $a->reviews; });
        $avgScore = $allReviews->avg('score');
        $reviewCount = $allReviews->count();

        return view('submissions.show', compact('submission', 'answers', 'avgScore', 'allReviews', 'reviewCount'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Submission::class);
        
        $request->validate([
            'interview_id' => 'required|exists:interviews,id',
            'question_id' => 'required|exists:questions,id',
            'video' => 'required|file|mimes:mp4,webm,avi|max:102400', // 100MB max
            'duration' => 'required|integer|min:1',
        ]);

        $interview = Interview::findOrFail($request->interview_id);
        
        if (!$interview->isActive()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This interview is no longer available.'
                ], 400);
            }
            return redirect()->back()->with('error', 'This interview is no longer available.');
        }

        // Store the video file
        $videoPath = $request->file('video')->store('submissions', 'public');

        $submission = Submission::create([
            'interview_id' => $request->interview_id,
            'question_id' => $request->question_id,
            'candidate_id' => Auth::id(),
            'video_path' => $videoPath,
            'duration' => $request->duration,
            'status' => 'submitted',
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your response has been submitted successfully!',
                'submission_id' => $submission->id
            ]);
        }

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Your response has been submitted successfully!');
    }

    public function createGuest(Interview $interview)
    {
        if (!$interview->isPublic()) {
            return redirect()->route('interviews.available')
                ->with('error', 'This interview is not available for public access.');
        }

        $interview->load('questions');
        return view('submissions.create-guest', compact('interview'));
    }

    public function storeGuest(Request $request, Interview $interview)
    {
        if (!$interview->isPublic()) {
            return redirect()->route('interviews.available')
                ->with('error', 'This interview is not available for public access.');
        }

        $request->validate([
            'candidate_name' => 'required|string|max:255',
            'candidate_email' => 'required|email|max:255',
            'question_id' => 'required|exists:questions,id',
            'video' => 'required|file|mimes:mp4,webm,avi|max:102400', // 100MB max
            'duration' => 'required|integer|min:1',
        ]);

        if (!$interview->isActive()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This interview is no longer available.'
                ], 400);
            }
            return redirect()->back()->with('error', 'This interview is no longer available.');
        }

        // Prevent re-attempts once all questions are already answered by this guest email
        $answeredCount = Submission::where('interview_id', $interview->id)
            ->whereNull('candidate_id')
            ->where('candidate_email', $request->candidate_email)
            ->count();
        $totalQuestions = $interview->questions()->count();
        if ($answeredCount >= $totalQuestions) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already completed this interview.'
                ], 409);
            }
            return redirect()->route('interviews.available')->with('error', 'You have already completed this interview.');
        }

        // Store the video file
        $videoPath = $request->file('video')->store('submissions', 'public');

        $submission = Submission::create([
            'interview_id' => $interview->id,
            'question_id' => $request->question_id,
            'candidate_id' => null, // Guest submission
            'candidate_name' => $request->candidate_name,
            'candidate_email' => $request->candidate_email,
            'video_path' => $videoPath,
            'duration' => $request->duration,
            'status' => 'submitted',
        ]);

        // Calculate completed state
        $newAnsweredCount = $answeredCount + 1;
        $completed = $newAnsweredCount >= $totalQuestions;

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your response has been submitted successfully!',
                'submission_id' => $submission->id,
                'answered' => $newAnsweredCount,
                'total' => $totalQuestions,
                'completed' => $completed,
            ]);
        }

        if ($completed) {
            return redirect()->route('submissions.guest-success', $submission)
                ->with('success', 'Your interview has been submitted successfully!');
        }

        return redirect()->back()->with('success', 'Your response has been submitted successfully!');
    }

    public function guestSuccess(Submission $submission)
    {
        return view('submissions.guest-success', compact('submission'));
    }

    public function submitForReview(Submission $submission)
    {
        $this->authorize('update', $submission);
        
        $submission->update(['status' => 'submitted']);
        
        return redirect()->back()->with('success', 'Submission submitted for review.');
    }

    public function destroy(Submission $submission)
    {
        $this->authorize('delete', $submission);
        
        // Delete the video file
        Storage::disk('public')->delete($submission->video_path);
        
        $submission->delete();
        
        return redirect()->back()->with('success', 'Submission deleted successfully.');
    }
}
