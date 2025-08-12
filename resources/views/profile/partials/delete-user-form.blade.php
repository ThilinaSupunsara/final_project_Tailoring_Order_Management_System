<section class="container mt-5">
    <header>
        <h2 class="h3 text-dark">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-2 text-muted">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </header>

                <form method="post" action="{{ route('profile.destroy') }}" class="p-4">
                    @csrf
                    @method('delete')
                    <div class="modal-body">
                        <p class="text-muted">
                            {{ __(' Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" name="password" type="password" class="form-control" placeholder="{{ __('Enter your password') }}" required>
                            @if($errors->userDeletion->has('password'))
                                <small class="text-danger">{{ $errors->userDeletion->first('password') }}</small>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">{{ __('Delete Account') }}</button>
                    </div>
                </form>

</section>
