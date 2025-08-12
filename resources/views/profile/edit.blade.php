
@extends('layouts.dashboard')
@section('content')

<div class="py-5">
    <div class="container mx-auto px-3 lg:px-5">
        <div class="row g-4">
            <div class="col-12">
                <div class="p-4 bg-white shadow-sm rounded-lg">
                    <div class="w-100">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="p-4 bg-white shadow-sm rounded-lg">
                    <div class="w-100">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="p-4 bg-white shadow-sm rounded-lg">
                    <div class="w-100">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



    @endsection
