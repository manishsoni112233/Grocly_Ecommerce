@extends('layouts.app')

@section('title', 'Edit Profile - Grocly')

@section('content')
<style>
    .edit-profile-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 40px;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .edit-header {
        margin-bottom: 32px;
        text-align: center;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 32px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: var(--text-dark);
    }

    .form-control {
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    .form-control:disabled {
        background: #F9FAFB;
        cursor: not-allowed;
        color: var(--text-light);
    }

    .error-msg {
        color: #EF4444;
        font-size: 13px;
        margin-top: 4px;
    }

    .actions-bar {
        display: flex;
        gap: 16px;
        border-top: 1px solid var(--border);
        padding-top: 32px;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .edit-profile-card {
            padding: 24px;
            margin: 0 16px;
            border-radius: 16px;
        }
        .actions-bar {
            flex-direction: column;
        }
    }
</style>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <div class="edit-profile-card">
        <div class="edit-header">
            <h1 style="font-family: 'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 32px; color: var(--text-dark); margin-bottom: 8px;">Edit Profile</h1>
            <p style="color: var(--text-light);">Update your personal information and contact details</p>
        </div>
        
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="firstname">First Name</label>
                    <input type="text" id="firstname" name="firstname" class="form-control" value="{{ old('firstname', $user->firstname) }}" required>
                    @error('firstname')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="lastname">Last Name</label>
                    <input type="text" id="lastname" name="lastname" class="form-control" value="{{ old('lastname', $user->lastname) }}" required>
                    @error('lastname')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled>
                    <p style="font-size:12px;color:var(--text-light);"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="margin-right:4px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>Email cannot be changed</p>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+1 (555) 000-0000">
                    @error('phone')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="actions-bar">
                <button type="submit" class="btn-primary" style="flex: 2; height: 52px; font-size: 16px;">
                    Update Profile
                </button>
                <a href="{{ route('profile.show') }}" style="flex: 1; height: 52px; display: flex; align-items: center; justify-content: center; text-decoration: none; color: var(--text-dark); background: #F3F4F6; border-radius: 12px; font-weight: 600; font-size: 16px; transition: background 0.2s;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
