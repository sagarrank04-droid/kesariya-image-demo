@extends('layouts.app')

@section('title', 'Admin Profile - Kesaria Textile Company Admin Panel')

@section('content')
<div style="width: 100%; max-width: 100%; margin: 0;">
    <div class="glass-panel" style="padding: 28px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border-glass);">
            <div style="width: 56px; height: 56px; border-radius: 14px; background: var(--gold-gradient); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; font-family: 'Outfit', sans-serif;">
                {{ strtoupper(substr($user->name ?? 'K', 0, 1)) }}
            </div>
            <div>
                <h2 style="font-size: 22px; font-weight: 700; color: var(--text-primary);">{{ $user->name }}</h2>
            </div>
        </div>

        @if (session('status'))
            <div style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35); color: #059669; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 20px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label style="display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-secondary); margin-bottom:8px;">
                    Admin Name
                </label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       style="width:100%; padding:12px 16px; border-radius:12px; background:#f8fafc; border:1px solid var(--border-glass); color:var(--text-primary); font-size:14px; outline:none;" />
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-secondary); margin-bottom:8px;">
                    Admin Email
                </label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       style="width:100%; padding:12px 16px; border-radius:12px; background:#f8fafc; border:1px solid var(--border-glass); color:var(--text-primary); font-size:14px; outline:none;" />
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-secondary); margin-bottom:8px;">
                    New Password <span style="color:var(--text-muted); font-weight:400; text-transform:none;">(Leave blank to keep current)</span>
                </label>
                <input type="password" name="password" placeholder="Enter new password"
                       style="width:100%; padding:12px 16px; border-radius:12px; background:#f8fafc; border:1px solid var(--border-glass); color:var(--text-primary); font-size:14px; outline:none;" />
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-secondary); margin-bottom:8px;">
                    Confirm New Password
                </label>
                <input type="password" name="password_confirmation" placeholder="Confirm new password"
                       style="width:100%; padding:12px 16px; border-radius:12px; background:#f8fafc; border:1px solid var(--border-glass); color:var(--text-primary); font-size:14px; outline:none;" />
            </div>

            <button type="submit" class="btn btn-gold" style="width:100%; padding:13px;">
                <i class="fa-solid fa-floppy-disk"></i> Save Profile Changes
            </button>
        </form>
    </div>
</div>
@endsection
