@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Admin Account Settings</h3>
        </div>

        <div class="wg-box">
            @if (session('status'))
                <div class="alert alert-success mb-4">{{ session('status') }}</div>
            @endif

            <form action="{{ route('admin.account.update') }}" method="POST" class="form-new-product form-style-1">
                @csrf
                @method('PUT')

                <fieldset class="name">
                    <div class="body-title">Name <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </fieldset>
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror

                <fieldset class="name">
                    <div class="body-title">Email <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </fieldset>
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror

                <fieldset class="name">
                    <div class="body-title">Nomor HP</div>
                    <input class="flex-grow" type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}">
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">New Password <small class="text-muted">(Kosongkan jika tidak diubah)</small></div>
                    <input class="flex-grow" type="password" name="password" placeholder="Minimal 8 karakter">
                </fieldset>
                @error('password') <span class="text-danger">{{ $message }}</span> @enderror

                <fieldset class="name">
                    <div class="body-title">Confirm New Password</div>
                    <input class="flex-grow" type="password" name="password_confirmation" placeholder="Ulangi password baru">
                </fieldset>

                <div class="bot">
                    <div></div>
                    <button class="tf-button w208" type="submit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
