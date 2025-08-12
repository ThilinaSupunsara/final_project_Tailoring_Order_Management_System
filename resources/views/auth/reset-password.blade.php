

@extends('layouts.RegisterAndLogin')
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center align-items-center" style="height: 80vh;">
      <div class="col-md-4">
        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">password</label>
            <x-text-input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>
          <div class="mb-3">
            <label for="password_confirmation" class="form-label">password confirmation</label>
            <x-text-input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
          </div>
          <div class="text-right justify-end mt-4">
            <x-primary-button class="btn btn-dark">
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
        </div>
        </form>
      </div>
    </div>
  </div>
  @endsection
