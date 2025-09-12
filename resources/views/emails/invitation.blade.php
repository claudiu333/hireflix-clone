<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interview Invitation - {{ $interview->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎥 Interview Invitation</h1>
        <h2>{{ $interview->title }}</h2>
    </div>
    
    <div class="content">
        <p>Hello{{ $invitation->candidate_name ? ' ' . $invitation->candidate_name : '' }},</p>
        
        <p>You have been invited to take a video interview: <strong>{{ $interview->title }}</strong></p>
        
        @if($interview->description)
            <p><strong>Interview Description:</strong><br>
            {{ $interview->description }}</p>
        @endif
        
        @if($invitation->message)
            <div style="background-color: #e3f2fd; padding: 15px; border-left: 4px solid #2196f3; margin: 20px 0;">
                <strong>Personal Message:</strong><br>
                {{ $invitation->message }}
            </div>
        @endif
        
        <p><strong>Interview Details:</strong></p>
        <ul>
            <li><strong>Invited by:</strong> {{ $invitation->sender->name }}</li>
            <li><strong>Expires on:</strong> {{ $invitation->expires_at->format('F j, Y \a\t g:i A') }}</li>
        </ul>
        
        <div style="text-align: center;">
            <a href="{{ $invitationUrl }}" class="button">Start Interview</a>
        </div>
        
        <p><strong>What to expect:</strong></p>
        <ol>
            <li>Click the "Start Interview" button above</li>
            <li>You'll be taken to the interview page</li>
            <li>Record your video responses to each question</li>
            <li>Submit your responses when complete</li>
        </ol>
        
        <p><strong>Important:</strong> This invitation will expire on {{ $invitation->expires_at->format('F j, Y \a\t g:i A') }}. Please complete the interview before then.</p>
        
        <p>If you have any questions, please contact {{ $invitation->sender->name }} directly.</p>
        
        <p>Good luck with your interview!</p>
    </div>
    
    <div class="footer">
        <p>This invitation was sent via Hireflix Interview System</p>
        <p>If you cannot click the button above, copy and paste this link into your browser:</p>
        <p style="word-break: break-all; color: #007bff;">{{ $invitationUrl }}</p>
    </div>
</body>
</html>
