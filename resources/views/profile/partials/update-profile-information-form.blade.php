<section class="container mt-5">
    <header>
        <h2 class="h3 text-dark">
            {{ __('Profile Information') }}
        </h2>
        <p class="mt-2 text-muted h5">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="mb-3 mr-3">
            <label for="FirstName" class="form-label h5">{{ __('First Name') }}</label>
            <input id="FirstName" name="FirstName" type="text" class="form-control" value="{{ old('FirstName', $user->FirstName) }}" required autofocus autocomplete="name">
            @if($errors->get('FirstName'))
                <small class="text-danger">{{ $errors->get('FirstName')[0] }}</small>
            @endif
        </div>
        <div class="mb-3 mr-3">
            <label for="LastName" class="form-label h5">{{ __('Last Name') }}</label>
            <input id="LastName" name="LastName" type="text" class="form-control" value="{{ old('LastName', $user->LastName) }}" required autofocus autocomplete="name">
            @if($errors->get('LastName'))
                <small class="text-danger">{{ $errors->get('LastName')[0] }}</small>
            @endif
        </div>

        <div class="mb-3 mr-3">
            <label for="email" class="form-label h5">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @if($errors->get('email'))
                <small class="text-danger">{{ $errors->get('email')[0] }}</small>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-dark h5">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="btn btn-link p-0 text-decoration-none text-primary">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-success">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="mb-3 mr-3">
            <label for="Phone_number" class="form-label h5">{{ __('Phone number ') }}</label>
            <input id="Phone_number" name="Phone_number" type="text" class="form-control" value="{{ old('Phone_number', $user->Phone_number) }}" required autofocus autocomplete="name">
            @if($errors->get('Phone_number'))
                <small class="text-danger">{{ $errors->get('Phone_number')[0] }}</small>
            @endif
        </div>

        <div class="mb-3 mr-3">
            <label for="Address" class="form-label">Address</label>
            <div class="row">
                <div class="col">
                    <label for="Street" class="form-label h5">{{ __('Street ') }}</label>
            <input id="Street" name="Street" type="text" class="form-control" value="{{ old('Street', $user->Street) }}" required autofocus autocomplete="name">
            @if($errors->get('Street'))
                <small class="text-danger">{{ $errors->get('Street')[0] }}</small>
            @endif
                </div>
                <div class="col">
                    <label for="City" class="form-label h5">{{ __('City ') }}</label>
            <input id="City" name="City" type="text" class="form-control" value="{{ old('City', $user->City) }}" required autofocus autocomplete="name">
            @if($errors->get('City'))
                <small class="text-danger">{{ $errors->get('City')[0] }}</small>
            @endif
                </div>
                <div class="col">
                    <label for="State" class="form-label h5">{{ __('State ') }}</label>
            <input id="State" name="State" type="text" class="form-control" value="{{ old('State', $user->State) }}" required autofocus autocomplete="name">
            @if($errors->get('State'))
                <small class="text-danger">{{ $errors->get('State')[0] }}</small>
            @endif
                </div>
                <div class="col mr-3">
                    <label for="Postal_Code" class="form-label h5">{{ __('Postal Code ') }}</label>
            <input id="Postal_Code" name="Postal_Code" type="text" class="form-control" value="{{ old('Postal_Code', $user->Postal_Code) }}" required autofocus autocomplete="name">
            @if($errors->get('Postal_Code'))
                <small class="text-danger">{{ $errors->get('Postal_Code')[0] }}</small>
            @endif
                </div>
            </div>
        </div>
        <div class="mb-3 mr-3">
            <label for="About_Me" class="form-label h5">{{ __('About Me ') }}</label>
            <textarea id="Phone_number" name="About_Me" class="form-control"  autofocus autocomplete="About_Me">{{ old('About_Me', $user->About_Me) }}</textarea>
            @if($errors->get('About_Me'))
                <small class="text-danger">{{ $errors->get('About_Me')[0] }}</small>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-muted h5 mb-0"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
