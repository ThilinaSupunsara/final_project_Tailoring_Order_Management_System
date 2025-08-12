@extends('layouts.RegisterAndLogin')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center align-items-center" style="height: 80vh;">
      <div class="col-md-4">
        <h5 class="text-center">Thanks for signing up! Please verify your email by clicking the link we just sent. Didn’t get it? We can send another!</h5>

        @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
        @endif
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div class="row">
                <div class="col">

                        <x-primary-button class="btn btn-dark">
                            {{ __('Resend Verification Email') }}
                        </x-primary-button>
                </div>

            </div>
        </form>
        </div>
      </div>
    </div>
  </div>

@endsection
