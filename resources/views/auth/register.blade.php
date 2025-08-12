
@extends('layouts.RegisterAndLogin')
@section('content')

<div class="container mt-1">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h3 class="text-left"><b>Sign Up</b></h3>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <div class="row">
                    <div class="col">
                        <label for="FirstName" class="form-label">First Name</label>
                        <x-text-input type="text" class="form-control" name="FirstName" id="FirstName" placeholder="Type your First Name" :value="old('FirstName')" required autofocus autocomplete="FirstName"/>
                        <x-input-error :messages="$errors->get('FirstName')" class="mt-2" />
                    </div>
                    <div class="col">
                        <label for="LastName" class="form-label">Last Name</label>
                        <x-text-input type="text" class="form-control" name="LastName" id="LastName" placeholder="Type your Last Name" :value="old('LastName')" required autofocus autocomplete="LastName"/>
                    </div>
                </div>
              </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <x-text-input id="email" class="form-control" type="email" name="email" placeholder="Type your Email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
          </div>

          <div class="mb-3">
            <label for="Phone_number" class="form-label">Phone_number</label>
            <x-text-input type="text" class="form-control" name="Phone_number" id="Phone_number" placeholder="Type your Phone_number" :value="old('Phone_number')" required autofocus autocomplete="Phone_number" required/>
            <x-input-error :messages="$errors->get('Phone_number')" class="mt-2" />
          </div>

          <div class="mb-3">
            <label for="Address" class="form-label">Address</label>
            <div class="row">
                <div class="col">
                    <label for="Street" class="form-label">Street</label>
                    <x-text-input type="text" class="form-control" name="Street" id="Street" placeholder="Type your Street" :value="old('Street')" required autofocus autocomplete="Street"/>
                </div>
                <div class="col">
                    <label for="City" class="form-label">City</label>
                    <x-text-input type="text" class="form-control" name="City" id="City" placeholder="Type your City" :value="old('City')" required autofocus autocomplete="City"/>
                </div>
                <div class="col">
                    <label for="State" class="form-label">State</label>
                    <x-text-input type="text" class="form-control" name="State" id="State" placeholder="Type your State" :value="old('State')" required autofocus autocomplete="State"/>
                </div>
                <div class="col">
                    <label for=" Postal_Code" class="form-label"> Postal_Code</label>
                    <x-text-input type="text" class="form-control" name="Postal_Code" id="Postal_Code" placeholder="Type your Postal_Code" :value="old('Postal_Code')" required autofocus autocomplete="Postal_Code"/>
                </div>
            </div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Type your password" required>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>
          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Type your Confirm Password" required>
          </div>

          <div class="mb-3">
            <label>Select your profile type:</label>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="ProfileType" id="Customer" value="Customer" checked>
              <label class="form-check-label" for="Customer">
                I'm a Customer
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="ProfileType" id="Tailor" value="Tailor">
              <label class="form-check-label" for="Tailor">
                I'm a Tailor
              </label>
            </div>
          </div>

          <div class="mb-3">
            <div class="row">
                <div class="col">
                </div>
                <div class="col">
                    <p><a href="{{ route('login') }}" class="link-dark"><u>Already registered?</u></a></p>
                </div>
                <div class="col">
                    <button type="submit" class="btn btn-dark w-75">Sign Up</button>
                </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>



@endsection
