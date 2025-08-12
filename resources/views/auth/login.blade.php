@extends('layouts.RegisterAndLogin')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center align-items-center" style="height: 80vh;">
      <div class="col-md-4">
        <h3 class="text-left"><b>Log In</b></h3>
        <form method="POST" action="{{ route('login') }}">
            @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <x-text-input id="email" class="form-control" type="email" name="email" placeholder="Enter your Email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <x-text-input id="password" class="form-control" type="password" name="password" placeholder="Enter your Password" />

        <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>

          <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                
            </label>
        </div>

          <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
            <a class="underline text-sm text-black hover:text-black rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
            <label class="w-25"></label>
            <x-primary-button class="btn btn-dark w-25 ">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
        </form>
      </div>
    </div>
  </div>

@endsection
