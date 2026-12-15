@extends('admin.layouts.admin')
@section('title', 'Akun administrator')
@section('content')
<section class="panel club-editor" style="max-width: 680px">
    <form method="POST" action="{{ route('admin.profile.update') }}" class="data-form">
        @csrf
        @method('PUT')
        <div class="field wide">
            <label for="username">Username</label>
            <input id="username" name="username" value="{{ old('username', auth('web')->user()->username) }}" autocomplete="username" minlength="4" maxlength="50" placeholder="Contoh: admin.timore">
            <small>Email {{ auth('web')->user()->email }} tetap bisa digunakan untuk masuk.</small>
            @error('username')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="field wide">
            <label for="current_password">Kata sandi saat ini</label>
            <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
            @error('current_password')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi baru</label>
            <input id="password" type="password" name="password" autocomplete="new-password" minlength="12" maxlength="72">
            <small>Minimal 12 karakter. Kosongkan jika tidak diubah.</small>
            @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
        </div>
        <div class="wide actions">
            <button class="btn primary" type="submit">Simpan perubahan</button>
            <a class="btn" href="{{ route('admin.dashboard') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
