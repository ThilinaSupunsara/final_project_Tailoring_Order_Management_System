@extends('layouts.RegisterAndLogin')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center align-items-center" style="height: 80vh;">
      <div class="col-md-4">
        <h5 class="text-center">Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</h5>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <x-text-input id="email" class="form-control" type="email" name="email" placeholder="Enter your Email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>
          <div class="text-right justify-end mt-4">
            <x-primary-button class="btn btn-dark">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
        </div>
        </form>
      </div>
    </div>
  </div>


@endsection
