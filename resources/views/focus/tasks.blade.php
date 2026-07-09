@extends('layouts.focus')

@section('content')
<style>
    .ff-input-row {
        background-color: rgba(28, 37, 61, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 4px 6px 4px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ff-input-field {
        background: transparent;
        border: none;
        color: #ffffff;
        width: 100%;
        outline: none;
        padding: 12px 0;
    }
    .ff-input-field::placeholder { color: #64748b; }
    .ff-add-btn {
        background: linear-gradient(135deg, #ff8c6b, #ff6b6b);
        border: none;
        color: white;
        width: 44px;
        height: 44px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 1.2rem;
    }
    .ff-task-item {
        background-color: rgba(28, 37, 61, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.03);
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ff-task-checkbox {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .ff-task-checkbox.completed {
        border-color: #10b981;
        background-color: #10b981;
        color: white;
    }
    .ff-task-text.completed {
        color: #64748b;
        text-decoration: line-through;
    }
    .ff-delete-icon {
        color: #475569;
        cursor: pointer;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        
        <form action="{{ route('focus.tasks.store') }}" method="POST" class="ff-input-row mb-4">
            @csrf
            <input type="text" name="title" class="ff-input-field" placeholder="What do you need to study?" required autocomplete="off">
            <button type="submit" class="ff-add-btn">+</button>
        </form>

        <div class="ff-task-list">
            @foreach($tasks as $task)
                <div class="ff-task-item">
                    <div class="d-flex align-items-center gap-3">
                        <form action="{{ route('focus.tasks.toggle', $task->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @if($task->is_completed)
                                <button type="submit" class="ff-task-checkbox completed" style="background: #10b981; border: none; padding: 0;">
                                    <i class="bi bi-check-lg" style="font-size: 0.8rem; color: white;"></i>
                                </button>
                            @else
                                <button type="submit" class="ff-task-checkbox" style="background: transparent; padding: 0;"></button>
                            @endif
                        </form>

                        <span class="ff-task-text {{ $task->is_completed ? 'completed' : '' }}">
                            {{ $task->title }}
                        </span>
                    </div>

                    <form action="{{ route('focus.tasks.delete', $task->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: transparent; border: none; padding: 0;">
                            <i class="bi bi-x-lg ff-delete-icon"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection