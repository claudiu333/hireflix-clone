<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->isAdmin() || $user->isReviewer()) {
                $interviews = Interview::with('creator')->latest()->take(5)->get();
                $submissions = Submission::with(['candidate', 'interview', 'question'])->latest()->take(5)->get();
                
                return view('dashboard.admin', compact('interviews', 'submissions'));
            } else {
                $availableInterviews = Interview::where('is_active', true)
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->latest()
                    ->take(5)
                    ->get();
                
                $mySubmissions = Submission::where('candidate_id', $user->id)
                    ->with(['interview', 'question'])
                    ->latest()
                    ->take(5)
                    ->get();
                
                return view('dashboard.candidate', compact('availableInterviews', 'mySubmissions'));
            }
        }
        
        return view('welcome');
    }
}
