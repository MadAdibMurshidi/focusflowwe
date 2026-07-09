@extends('layouts.focus')

@section('content')
<style>
    .ff-stat-card {
        background-color: rgba(28, 37, 61, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        height: 100%;
    }
    .ff-stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    .ff-stat-label {
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .ff-banner-msg {
        background: linear-gradient(135deg, rgba(255, 140, 107, 0.15), rgba(255, 107, 107, 0.15));
        border: 1px solid rgba(255, 107, 107, 0.2);
        border-radius: 14px;
        padding: 16px;
        color: #ffb09c;
        font-weight: 600;
        font-size: 0.95rem;
    }
</style>

<div class="row justify-content-center text-center">
    <div class="col-md-7 col-lg-6">
        
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="ff-stat-card">
                    <div class="ff-stat-number" style="color: #ff8c6b;">0</div>
                    <div class="ff-stat-label">Sessions Done</div>
                </div>
            </div>
            <div class="col-6">
                <div class="ff-stat-card">
                    <div class="ff-stat-number" style="color: #ff6b8b;">{{ $pendingTasks }}</div>
                    <div class="ff-stat-label">Pending Objectives</div>
                </div>
            </div>
            <div class="col-6">
                <div class="ff-stat-card">
                    <div class="ff-stat-number" style="color: #10b981;">{{ $completedTasks }}</div>
                    <div class="ff-stat-label">Tasks Completed</div>
                </div>
            </div>
            <div class="col-6">
                <div class="ff-stat-card">
                    <div class="ff-stat-number" style="color: #eab308;">{{ $totalTasks }}</div>
                    <div class="ff-stat-label">Total Logs Created</div>
                </div>
            </div>
        </div>

        <div class="ff-banner-msg">
            Keep going! Every session builds your focus muscle 💪
        </div>

    </div>
</div>
@endsection