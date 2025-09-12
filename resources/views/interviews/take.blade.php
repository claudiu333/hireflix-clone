@extends('layouts.app')

@section('title', 'Take Interview - ' . $interview->title)

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-video me-2"></i>{{ $interview->title }}
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div id="question-container">
                    <div class="text-center mb-4">
                        <h4 id="question-number">Question 1 of {{ $interview->questions->count() }}</h4>
                        <p class="text-muted">Get ready to record your response</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 id="question-text">{{ $interview->questions->first()->question_text }}</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>Time limit: <span id="time-limit">{{ $interview->questions->first()->time_limit_formatted }}</span>
                            </small>
                            <div id="timer" class="badge bg-warning fs-6"></div>
                        </div>
                    </div>

                    <div class="video-container mb-4">
                        <video id="video-preview" autoplay muted class="w-100 rounded"></video>
                        <div id="recording-indicator" class="text-center" style="display: none;">
                            <div class="spinner-border text-danger" role="status">
                                <span class="visually-hidden">Recording...</span>
                            </div>
                            <p class="mt-2 text-danger">Recording in progress...</p>
                        </div>
                    </div>

                    <div class="text-center">
                        <button id="start-recording" class="btn btn-danger btn-lg me-2">
                            <i class="fas fa-video me-1"></i>Start Recording
                        </button>
                        <button id="stop-recording" class="btn btn-outline-danger btn-lg me-2" disabled>
                            <i class="fas fa-stop me-1"></i>Stop Recording
                        </button>
                        <button id="next-question" class="btn btn-primary btn-lg" disabled>
                            <i class="fas fa-arrow-right me-1"></i>Next Question
                        </button>
                    </div>
                </div>

                <div id="completion-message" class="text-center" style="display: none;">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>Interview Completed!</h4>
                    <p class="text-muted">Thank you for completing the interview. Your responses have been submitted.</p>
                    <a href="{{ route('submissions.my-submissions') }}" class="btn btn-primary">
                        <i class="fas fa-video me-1"></i>View My Submissions
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Interview Progress</h5>
                <div class="progress mb-3" style="height: 20px;">
                    <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
                <p class="text-muted">Questions completed: <span id="completed-count">0</span> of {{ $interview->questions->count() }}</p>
                
                <h6 class="mt-4">Instructions:</h6>
                <ul class="small">
                    <li>Click "Start Recording" to begin your response</li>
                    <li>Speak clearly and look at the camera</li>
                    <li>Click "Stop Recording" when finished</li>
                    <li>Click "Next Question" to proceed</li>
                    <li>You can't go back to previous questions</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const questions = @json($interview->questions);
    let currentQuestionIndex = 0;
    let mediaRecorder;
    let recordedChunks = [];
    let timerInterval;
    let timeLeft;
    
    const videoPreview = document.getElementById('video-preview');
    const startBtn = document.getElementById('start-recording');
    const stopBtn = document.getElementById('stop-recording');
    const nextBtn = document.getElementById('next-question');
    const questionText = document.getElementById('question-text');
    const questionNumber = document.getElementById('question-number');
    const timeLimit = document.getElementById('time-limit');
    const timer = document.getElementById('timer');
    const progressBar = document.getElementById('progress-bar');
    const completedCount = document.getElementById('completed-count');
    const recordingIndicator = document.getElementById('recording-indicator');
    const questionContainer = document.getElementById('question-container');
    const completionMessage = document.getElementById('completion-message');
    
    // Initialize camera
    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
        .then(stream => {
            videoPreview.srcObject = stream;
        })
        .catch(err => {
            console.error('Error accessing camera:', err);
            alert('Error accessing camera. Please check your permissions.');
        });
    
    function updateQuestion() {
        const question = questions[currentQuestionIndex];
        questionText.textContent = question.question_text;
        questionNumber.textContent = `Question ${currentQuestionIndex + 1} of ${questions.length}`;
        timeLimit.textContent = formatTime(question.time_limit);
        timeLeft = question.time_limit;
        
        // Reset buttons
        startBtn.disabled = false;
        stopBtn.disabled = true;
        nextBtn.disabled = true;
        
        // Update progress
        const progress = (currentQuestionIndex / questions.length) * 100;
        progressBar.style.width = progress + '%';
        completedCount.textContent = currentQuestionIndex;
    }
    
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }
    
    function startTimer() {
        timerInterval = setInterval(() => {
            timeLeft--;
            timer.textContent = formatTime(timeLeft);
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                stopRecording();
            }
        }, 1000);
    }
    
    function stopTimer() {
        clearInterval(timerInterval);
    }
    
    startBtn.addEventListener('click', () => {
        startRecording();
    });
    
    stopBtn.addEventListener('click', () => {
        stopRecording();
    });
    
    nextBtn.addEventListener('click', () => {
        // Submit current recording if available
        if (window.currentRecording) {
            submitRecording(window.currentRecording, questions[currentQuestionIndex].id);
        }
        
        currentQuestionIndex++;
        if (currentQuestionIndex < questions.length) {
            updateQuestion();
        } else {
            // Interview completed
            questionContainer.style.display = 'none';
            completionMessage.style.display = 'block';
        }
    });
    
    function startRecording() {
        recordedChunks = [];
        
        const stream = videoPreview.srcObject;
        mediaRecorder = new MediaRecorder(stream);
        
        mediaRecorder.ondataavailable = (event) => {
            if (event.data.size > 0) {
                recordedChunks.push(event.data);
            }
        };
        
        mediaRecorder.onstop = () => {
            const blob = new Blob(recordedChunks, { type: 'video/webm' });
            console.log('Recording stopped, blob size:', blob.size);
            
            // Store the blob for submission
            window.currentRecording = blob;
        };
        
        mediaRecorder.start();
        
        startBtn.disabled = true;
        stopBtn.disabled = false;
        recordingIndicator.style.display = 'block';
        
        startTimer();
    }
    
    function stopRecording() {
        if (mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
        }
        
        startBtn.disabled = true;
        stopBtn.disabled = true;
        nextBtn.disabled = false;
        recordingIndicator.style.display = 'none';
        
        stopTimer();
    }
    
    function submitRecording(blob, questionId) {
        const formData = new FormData();
        formData.append('video', blob, 'recording.webm');
        formData.append('interview_id', {{ $interview->id }});
        formData.append('question_id', questionId);
        formData.append('duration', Math.floor(blob.size / 1000)); // Rough duration estimate
        
        console.log('Submitting recording:', {
            interview_id: {{ $interview->id }},
            question_id: questionId,
            duration: Math.floor(blob.size / 1000),
            blob_size: blob.size
        });
        
        // Show loading state
        nextBtn.disabled = true;
        nextBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';
        
        fetch('{{ route("submissions.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                console.log('Recording submitted successfully');
                // Show success message briefly
                showMessage('Response submitted successfully!', 'success');
            } else {
                console.error('Error submitting recording:', data.message);
                showMessage('Error submitting response: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error submitting recording:', error);
            showMessage('Error submitting response. Please try again.', 'error');
        })
        .finally(() => {
            // Reset button state
            nextBtn.disabled = false;
            nextBtn.innerHTML = '<i class="fas fa-arrow-right me-1"></i>Next Question';
        });
    }
    
    function showMessage(message, type) {
        // Create a temporary message element
        const messageDiv = document.createElement('div');
        messageDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        messageDiv.style.top = '20px';
        messageDiv.style.right = '20px';
        messageDiv.style.zIndex = '9999';
        messageDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(messageDiv);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            if (messageDiv.parentNode) {
                messageDiv.parentNode.removeChild(messageDiv);
            }
        }, 3000);
    }
    
    // Initialize first question
    updateQuestion();
});
</script>
@endpush
