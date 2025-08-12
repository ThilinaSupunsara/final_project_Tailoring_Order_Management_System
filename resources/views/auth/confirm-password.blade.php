@extends('layouts.RegisterAndLogin')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center align-items-center" style="height: 80vh;">
      <div class="col-md-4">
        <h5 class="text-center">Please confirm your password before continuing.</h5>
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <x-text-input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>
          <div class="text-right justify-end mt-4">
            <x-primary-button class="btn btn-dark">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
        </div>
        </form>
      </div>
    </div>
  </div>

@endsection
