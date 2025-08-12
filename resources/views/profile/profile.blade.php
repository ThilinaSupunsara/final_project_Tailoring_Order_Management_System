@extends('layouts.dashboard')
@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<style>
    .profile-cover {
        width: 100%;
        height: auto;
        max-height: 300px;
        position: relative;
        cursor: pointer;
        overflow: hidden;
        border-radius: 10px;
    }

    .profile-cover img {
        width: 100%;
        height: auto;
        display: block;
    }

    .profile-pic {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid white;
        position: relative;
        top: -75px;
        left: 20px;
        cursor: pointer;
        background-color: #282826
    }

    .profile-info {
        position: relative;
        top: -50px;
        text-align: center;
    }


    .star-rating {
        font-size: 1.5rem;
         color: #ffc107;
    }
    .star-rating .fa-star.checked {
         color: #ff6f00;
    }
    .feedback-item {
        border: 1px solid #ddd;
        padding: 20px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .profile-photo {
        width: 200px;
        height: 200px;
        margin-right: 15px;
    }
</style>

<div class="container">

    <form action="{{ route('profile.update_photo') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')


        <label for="cover_photo_input">
            <div class="profile-cover">
                <img src="{{ Auth::user()->cover_photo ? asset(Auth::user()->cover_photo) : asset('uploads/cover_photos/cover.jpg') }}"
                     alt="Cover Photo">
            </div>
        </label>
        <input type="file" name="cover_photo" id="cover_photo_input" style="display: none;" onchange="this.form.submit()">


        <div class="text-center profile-info">
            <label for="profile_photo_input">
                <img src="{{ Auth::user()->profile_picture ? asset(Auth::user()->profile_picture) : asset('uploads/profile_pictures/LOGO.png') }}"
                     alt="User's Avatar" class="profile-pic">
            </label>
            <input type="file" name="profile_picture" id="profile_photo_input" style="display: none;" onchange="this.form.submit()">

            <h1 style="margin-top: 0%">{{ Auth::user()->FirstName }} {{ Auth::user()->LastName }}</h1>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Joined: {{ Auth::user()->created_at->format('F j, Y') }}</p>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary ">Edit Profile</a>
        </div>
    </form>

    @if(Auth::user()->City)
    <div class="card mb-4 p-3">
        <h3>Address</h3>
        <p><b>Street : </b>{{ Auth::user()->Street }}</p>
        <p><b>City : </b>{{ Auth::user()->City }}</p>
        <p><b>State : </b>{{ Auth::user()->State }}</p>
        <p><b>Postal Code : </b>{{ Auth::user()->Postal_Code }}</p>

    </div>
    @endif

    @if(Auth::user()->About_Me)
    <div class="mt-4">
        <h3>About Me</h3>
        <pre style="border: 0px"><h5>{{ Auth::user()->About_Me }}</h5></pre>
    </div>
    @endif



    @if(Auth::user()->ProfileType === 'Tailor')
    <div class="mt-4">
        <div class="container">
            <h3>Customer Feedback & Ratings</h3>
            @foreach($feedbacks as $feedback)
                <div class="feedback-item">
                    <div class="d-flex justify-content-between">

                        <div class="star-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="fa fa-star {{ $i <= $feedback->rating ? 'checked' : '' }}"></span>
                            @endfor
                        </div>
                        <small class="text-muted">{{ $feedback->created_at->format('F d, Y') }}</small>
                    </div>


                    <p><strong>{{ $feedback->customer->FirstName ?? 'Anonymous' }} {{ $feedback->customer->LastName ?? '' }}</strong></p>


                    <p>{{ $feedback->feedback }}</p>


                    @if(!empty($feedback->photo))
                        <div class="d-flex align-items-center">
                            <img src="{{ asset($feedback->photo) }}" alt="User Photo" class="profile-photo">
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>


    <div class="mt-4">
        <h3>Portfolio
            <a href="{{ route('Tailor.AddPortfolio') }}" class="btn btn-primary">Add Portfolio</a>
        </h3>
        <div class="row mt-5">
            @foreach($Portfolio as $portfolio)
                <div class="col-md-4 mb-4">
                    <div class="card">

                        <img src="{{ asset($portfolio->PortfolioPhoto) }}" class="card-img-top img-fluid" alt="Portfolio item">
                        <div class="card-body">
                            <h5 class="card-text">{{ $portfolio->Title }}</h5>
                            <p class="card-text">{{ $portfolio->Description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

</div>


@endsection
