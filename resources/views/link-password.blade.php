@extends('layouts.app')

@section('title', 'Protected Link — ToolHub')

@section('content')
<div style="max-width:420px;margin:60px auto;">
    <div class="qr-section" style="text-align:center">

        <div style="font-size:48px;margin-bottom:16px">🔒</div>
        <h2 style="font-family:var(--font-display);font-size:24px;letter-spacing:2px;color:var(--text-primary);margin-bottom:8px">
            PROTECTED LINK
        </h2>
        <p style="color:var(--text-3);font-size:13px;margin-bottom:24px">
            This short link is password protected.<br>Enter the password to continue.
        </p>

        <form action="{{ route('short.redirect.password', $link->slug) }}" method="POST">
            @csrf
            <div class="qr-field" style="margin-bottom:14px;text-align:left">
                <label class="qr-label-sm">Password</label>
                <input class="qr-input" type="password" name="password"
                    placeholder="Enter password" autofocus required
                    style="{{ $errors->has('password') ? 'border-color:#c81e1e' : '' }}">
                @error('password')
                    <small style="color:#c81e1e;font-family:var(--mono);font-size:11px;margin-top:4px;display:block">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <button type="submit" class="ls-shorten-btn" style="font-size:14px;letter-spacing:1px;padding:11px 20px">
                <i class="bi bi-unlock"></i> Access Link
            </button>
        </form>

        <p style="margin-top:16px;font-size:11px;color:var(--text-3);font-family:var(--mono)">
            Short link: <span style="color:var(--text-primary)">{{ $link->shortUrl() }}</span>
        </p>
    </div>
</div>
@endsection