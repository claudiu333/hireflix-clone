@extends('layouts.app')

@section('title', 'Welcome to Hireflix')

@section('content')
<div class="min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <!-- Logo/Brand -->
                <div class="mb-5">
                    <h1 class="display-3 fw-bold text-primary mb-3">
                        <i class="fas fa-video me-3"></i>Hireflix
                    </h1>
                    <p class="lead text-muted">
                        One-way video interviews made simple
                    </p>
                </div>

                <!-- Main CTA -->
                <div class="mb-5">
                    <h2 class="h4 mb-4">Get started in seconds</h2>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-user-plus me-2"></i>Sign Up
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </a>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-users text-primary fa-lg"></i>
                            </div>
                            <h6 class="fw-semibold">For Candidates</h6>
                            <p class="small text-muted">Record responses at your pace</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-clipboard-check text-success fa-lg"></i>
                            </div>
                            <h6 class="fw-semibold">For Reviewers</h6>
                            <p class="small text-muted">Score and provide feedback</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-cogs text-warning fa-lg"></i>
                            </div>
                            <h6 class="fw-semibold">For Admins</h6>
                            <p class="small text-muted">Manage interviews and questions</p>
                        </div>
                    </div>
                </div>

                <!-- Simple Process -->
                <div class="bg-light rounded p-4">
                    <h5 class="mb-3">How it works</h5>
                    <div class="row text-center">
                        <div class="col-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold">1</span>
                            </div>
                            <p class="small mb-0">Create</p>
                        </div>
                        <div class="col-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold">2</span>
                            </div>
                            <p class="small mb-0">Record</p>
                        </div>
                        <div class="col-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold">3</span>
                            </div>
                            <p class="small mb-0">Submit</p>
                        </div>
                        <div class="col-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold">4</span>
                            </div>
                            <p class="small mb-0">Review</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

