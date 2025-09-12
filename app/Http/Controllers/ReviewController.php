<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        if (!$user->isReviewer()) {
            return redirect()->route('home');
        }
        
        $reviews = Review::with(['submission.candidate', 'submission.interview', 'submission.question'])
            ->where('reviewer_id', $user->id)
            ->latest()
            ->paginate(10);
            
        return view('reviews.index', compact('reviews'));
    }

    public function create(Submission $submission)
    {
        $this->authorize('create', [Review::class, $submission]);
        
        $submission->load(['candidate', 'interview', 'question']);
        return view('reviews.create', compact('submission'));
    }

    public function store(Request $request, Submission $submission)
    {
        $this->authorize('create', [Review::class, $submission]);
        
        $request->validate([
            'score' => 'required|integer|min:1|max:10',
            'comments' => 'nullable|string|max:1000',
        ]);

        // Upsert review by (submission, reviewer) so editing updates the same record
        $review = Review::updateOrCreate(
            [
                'submission_id' => $submission->id,
                'reviewer_id' => Auth::id(),
            ],
            [
                'score' => $request->score,
                'comments' => $request->comments,
            ]
        );

        // Update submission status to reviewed
        $submission->update(['status' => 'reviewed']);

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Review submitted successfully!');
    }

    public function show(Review $review)
    {
        $this->authorize('view', $review);
        $review->load(['submission.candidate', 'submission.interview', 'submission.question', 'reviewer']);
        return view('reviews.show', compact('review'));
    }

    public function edit(Review $review)
    {
        $this->authorize('update', $review);
        $review->load(['submission.candidate', 'submission.interview', 'submission.question']);
        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $this->authorize('update', $review);
        
        $request->validate([
            'score' => 'required|integer|min:1|max:10',
            'comments' => 'nullable|string|max:1000',
        ]);

        $review->update($request->only(['score', 'comments']));

        return redirect()->route('reviews.show', $review)
            ->with('success', 'Review updated successfully!');
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        
        $submission = $review->submission;
        $review->delete();
        
        // Update submission status back to submitted if no more reviews
        if ($submission->reviews()->count() === 0) {
            $submission->update(['status' => 'submitted']);
        }

        return redirect()->back()->with('success', 'Review deleted successfully.');
    }
}
