<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Interview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class InvitationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $this->authorize('viewAny', Invitation::class);
        
        $invitations = Invitation::with(['interview', 'sender'])
            ->where('sent_by', Auth::id())
            ->latest()
            ->paginate(15);

        return view('invitations.index', compact('invitations'));
    }

    public function create(Interview $interview)
    {
        $this->authorize('create', [Invitation::class, $interview]);
        
        return view('invitations.create', compact('interview'));
    }

    public function store(Request $request, Interview $interview)
    {
        $this->authorize('create', [Invitation::class, $interview]);

        $validator = Validator::make($request->all(), [
            'candidate_email' => 'required|email|max:255',
            'candidate_name' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
            'expires_in_days' => 'required|integer|min:1|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if invitation already exists for this email and interview
        $existingInvitation = Invitation::where('interview_id', $interview->id)
            ->where('candidate_email', $request->candidate_email)
            ->whereIn('status', ['pending', 'accepted'])
            ->first();

        if ($existingInvitation) {
            return redirect()->back()
                ->withErrors(['candidate_email' => 'An invitation has already been sent to this email address for this interview.'])
                ->withInput();
        }

        $invitation = Invitation::create([
            'interview_id' => $interview->id,
            'candidate_email' => $request->candidate_email,
            'candidate_name' => $request->candidate_name,
            'message' => $request->message,
            'expires_at' => now()->addDays((int) $request->expires_in_days),
            'sent_by' => Auth::id(),
        ]);

        // Send invitation email
        $this->sendInvitationEmail($invitation);

        return redirect()->route('interviews.show', $interview)
            ->with('success', 'Invitation sent successfully!');
    }

    public function show(Invitation $invitation)
    {
        $this->authorize('view', $invitation);
        
        $invitation->load(['interview', 'sender']);
        
        return view('invitations.show', compact('invitation'));
    }

    public function accept(Request $request, $token)
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        if ($invitation->isExpired()) {
            $invitation->markAsExpired();
            return view('invitations.expired');
        }

        if ($invitation->isAccepted()) {
            return view('invitations.already-accepted');
        }

        if ($invitation->isCancelled()) {
            return view('invitations.cancelled');
        }

        // Check if user is logged in
        if (!Auth::check()) {
            // Store invitation token in session for after registration/login
            session(['invitation_token' => $token]);
            return redirect()->route('register')
                ->with('info', 'Please register or login to accept this invitation.');
        }

        // Check if the logged-in user's email matches the invitation
        if (Auth::user()->email !== $invitation->candidate_email) {
            return view('invitations.email-mismatch', compact('invitation'));
        }

        // Accept the invitation
        $invitation->accept();

        return redirect()->route('interviews.take', $invitation->interview)
            ->with('success', 'Invitation accepted! You can now take the interview.');
    }

    public function resend(Invitation $invitation)
    {
        $this->authorize('update', $invitation);

        if ($invitation->isAccepted()) {
            return redirect()->back()
                ->withErrors(['invitation' => 'Cannot resend an already accepted invitation.']);
        }

        $invitation->update([
            'expires_at' => now()->addDays(7), // Reset expiry
        ]);

        $this->sendInvitationEmail($invitation);

        return redirect()->back()
            ->with('success', 'Invitation resent successfully!');
    }

    public function cancel(Invitation $invitation)
    {
        $this->authorize('delete', $invitation);

        $invitation->cancel();

        return redirect()->back()
            ->with('success', 'Invitation cancelled successfully!');
    }

    private function sendInvitationEmail(Invitation $invitation)
    {
        try {
            Mail::send('emails.invitation', [
                'invitation' => $invitation,
                'interview' => $invitation->interview,
                'invitationUrl' => $invitation->getInvitationUrl(),
            ], function ($message) use ($invitation) {
                $message->to($invitation->candidate_email, $invitation->candidate_name)
                    ->subject('Interview Invitation: ' . $invitation->interview->title);
            });
        } catch (\Exception $e) {
            // Log error but don't fail the invitation creation
            \Log::error('Failed to send invitation email: ' . $e->getMessage());
        }
    }
}
