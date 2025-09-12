@extends('layouts.app')

@section('title', 'Submit Interview Response')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Submit Interview Response</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5>{{ $interview->title }}</h5>
                        @if($interview->description)
                            <p class="text-muted">{{ $interview->description }}</p>
                        @endif
                    </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="candidate_name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('candidate_name') is-invalid @enderror" 
                                       id="candidate_name" 
                                       name="candidate_name" 
                                       value="{{ old('candidate_name') }}" 
                                       required>
                                @error('candidate_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="candidate_email" class="form-label">Your Email <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control @error('candidate_email') is-invalid @enderror" 
                                       id="candidate_email" 
                                       name="candidate_email" 
                                       value="{{ old('candidate_email') }}" 
                                       required>
                                @error('candidate_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="mb-3">Interview Questions</h6>
                            <div class="alert alert-info">Please record a response for each question below.</div>
                        </div>

                        <div id="guest-recorder" class="mb-4">
                            <div class="mb-3">
                                <video id="video-preview" autoplay muted class="w-100 rounded"></video>
                                <div id="recording-indicator" class="text-center" style="display:none;">
                                    <div class="spinner-border text-danger" role="status"></div>
                                    <p class="mt-2 text-danger mb-0">Recording in progress...</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 id="question-text" class="mb-0">{{ $interview->questions->first()->question_text }}</h5>
                                    <div>
                                        <small class="text-muted">Time limit: <span id="time-limit">{{ $interview->questions->first()->time_limit_formatted }}</span></small>
                                        <span id="timer" class="badge bg-warning ms-2"></span>
                                    </div>
                                </div>
                                <small id="q-counter" class="text-muted">Question 1 of {{ $interview->questions->count() }}</small>
                            </div>
                            <div class="text-center">
                                <button id="start-recording" class="btn btn-danger me-2"><i class="fas fa-video me-1"></i>Start Recording</button>
                                <button id="stop-recording" class="btn btn-outline-danger me-2" disabled><i class="fas fa-stop me-1"></i>Stop</button>
                                <button id="next-question" class="btn btn-primary" disabled><i class="fas fa-arrow-right me-1"></i>Next</button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('interviews.available') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Interviews
                            </a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const questions = @json($interview->questions->values());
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
    const timeLimit = document.getElementById('time-limit');
    const timer = document.getElementById('timer');
    const qCounter = document.getElementById('q-counter');
    const recordingIndicator = document.getElementById('recording-indicator');
    const candidateName = document.getElementById('candidate_name');
    const candidateEmail = document.getElementById('candidate_email');

    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
        .then(stream => { videoPreview.srcObject = stream; })
        .catch(err => { alert('Error accessing camera. Please allow camera & mic.'); console.error(err); });

    function updateQuestion() {
        const q = questions[currentQuestionIndex];
        questionText.textContent = q.question_text;
        timeLimit.textContent = formatTime(q.time_limit);
        qCounter.textContent = `Question ${currentQuestionIndex + 1} of ${questions.length}`;
        timeLeft = q.time_limit;
        startBtn.disabled = false;
        stopBtn.disabled = true;
        nextBtn.disabled = true;
    }

    function formatTime(seconds) {
        const m = Math.floor(seconds / 60); const s = seconds % 60;
        return `${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    }

    function startTimer() {
        timerInterval = setInterval(() => {
            timeLeft--; timer.textContent = formatTime(timeLeft);
            if (timeLeft <= 0) { clearInterval(timerInterval); stopRecording(); }
        }, 1000);
    }
    function stopTimer() { clearInterval(timerInterval); }

    startBtn.addEventListener('click', () => startRecording());
    stopBtn.addEventListener('click', () => stopRecording());
    nextBtn.addEventListener('click', () => {
        if (window.currentRecording) {
            submitRecording(window.currentRecording, questions[currentQuestionIndex].id);
        }
    });

    function startRecording() {
        recordedChunks = [];
        const stream = videoPreview.srcObject;
        mediaRecorder = new MediaRecorder(stream);
        mediaRecorder.ondataavailable = e => { if (e.data.size > 0) recordedChunks.push(e.data); };
        mediaRecorder.onstop = () => {
            const blob = new Blob(recordedChunks, { type: 'video/webm' });
            window.currentRecording = blob;
        };
        mediaRecorder.start();
        startBtn.disabled = true; stopBtn.disabled = false; recordingIndicator.style.display = 'block';
        startTimer();
    }
    function stopRecording() {
        if (mediaRecorder && mediaRecorder.state === 'recording') mediaRecorder.stop();
        startBtn.disabled = true; stopBtn.disabled = true; nextBtn.disabled = false; recordingIndicator.style.display = 'none';
        stopTimer();
    }

    function submitRecording(blob, questionId) {
        if (!candidateName.value || !candidateEmail.value) { alert('Please enter your name and email first.'); return; }
        const formData = new FormData();
        formData.append('video', blob, 'recording.webm');
        formData.append('question_id', questionId);
        formData.append('duration', Math.floor(blob.size / 1000));
        formData.append('candidate_name', candidateName.value);
        formData.append('candidate_email', candidateEmail.value);

        nextBtn.disabled = true; nextBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';

        fetch('{{ route('submissions.store-guest', $interview) }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message || 'Failed');
            currentQuestionIndex++;
            if (data.completed || currentQuestionIndex >= questions.length) {
                window.location.href = '{{ url('/submissions') }}/' + data.submission_id + '/success';
                return;
            }
            updateQuestion();
        })
        .catch(err => { console.error(err); alert('Error submitting response: ' + err.message); })
        .finally(() => { nextBtn.disabled = false; nextBtn.innerHTML = '<i class="fas fa-arrow-right me-1"></i>Next'; });
    }

    updateQuestion();
});
</script>
@endpush
