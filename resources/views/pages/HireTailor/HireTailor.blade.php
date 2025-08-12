@extends('layouts.dashboard')

@section('content')
  <style>
    .card-header {
      display: flex;
      align-items: center;
    }
    .card-header img {
      height: 15rem;
      width: 15rem;
      margin-right: 10px;

    }
    .card-header .info {
      display: flex;
      justify-content: space-between;
      width: 100%;
    }
    .rating-stars {
      color: #ffc107;
    }
    .top-bar {
      font-size: 14px;
      color: gray;
    }
    .contact-btn {
      margin-top: 10px;
    }
    .about-me {
      max-height: 50px;
      overflow: hidden;
    }
    .about-me.expanded {
      max-height: none;
    }
    .see-more {
      color: blue;
      cursor: pointer;
    }
    .profile {
        cursor: pointer;
        background-color: #282826
    }
  </style>

  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p>Results <span>{{ $users->count() }} found</span></p>
        <div>
            <label for="sort">Sort by:</label>
            <select id="sort" class="form-select d-inline-block w-auto" onchange="sortTailors()">
                <option value="">Default</option>
                <option value="highest_rating" {{ request('sort') == 'highest_rating' ? 'selected' : '' }}>Highest Rating</option>
                <option value="lowest_rating" {{ request('sort') == 'lowest_rating' ? 'selected' : '' }}>Lowest Rating</option>
                <option value="most_review" {{ request('sort') == 'most_review' ? 'selected' : '' }}>Most Review</option>
                <option value="least_review" {{ request('sort') == 'least_review' ? 'selected' : '' }}>Least Review</option>
            </select>
        </div>
    </div>

    @foreach($users as $user)
      @if($user->ProfileType == 'Tailor')
        <div class="card mb-3">
          <div class="card-header">
            <img src="{{ $user->profile_picture ? asset($user->profile_picture) : asset('uploads/profile_pictures/LOGO.png') }}"
                     alt="User's Avatar" class="profile">
            <div class="info">
              <div>
                <h4>{{ $user->FirstName }} {{ $user->LastName }}<a href="{{ route('users.ShowProfile', $user->id) }}" class="btn"><span class="glyphicon glyphicon-eye-open"></span></a></h4>
                <div class="top-bar">
                    <span class="rating-stars">
                        @for ($i = 0; $i < 5; $i++)
                            @if ($i < floor($user->average_rating))
                                &#9733;
                            @else
                                &#9734;
                            @endif
                        @endfor
                    </span>
                    {{ number_format($user->average_rating, 1) }} ({{ $user->review_count }} reviews)
                </div>
                <p class="about-me" id="about-{{ $user->id }}">{{ $user->About_Me }}</p>
                <span class="see-more" id="toggle-{{ $user->id }}" onclick="toggleAboutMe({{ $user->id }})">See more</span>
              </div>
              <div class="text-end">

                <a href="{{ route('chat.index', $user->id) }}" class="btn btn-primary contact-btn" style="width: 12rem"><span class="glyphicon glyphicon-envelope"></span> Message</a><br>
                <a href="{{ route('Appointment.index', $user->id) }}" class="btn btn-primary contact-btn"style="width: 12rem"><span class="	glyphicon glyphicon-pencil"></span> Appointment</a><br>

              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>

  <script>
    function sortTailors() {
        const sortValue = document.getElementById('sort').value;
        const url = new URL(window.location.href);
        url.searchParams.set('sort', sortValue);
        window.location.href = url.toString();
    }
    function toggleAboutMe(id) {
      var aboutMeElement = document.getElementById('about-' + id);
      var toggleElement = document.getElementById('toggle-' + id);

      if (aboutMeElement.classList.contains('expanded')) {
        aboutMeElement.classList.remove('expanded');
        aboutMeElement.textContent = aboutMeElement.dataset.short;
        toggleElement.textContent = 'See more';
      } else {
        aboutMeElement.classList.add('expanded');
        aboutMeElement.textContent = aboutMeElement.dataset.full;
        toggleElement.textContent = 'See less';
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.about-me').forEach(function(el) {
        var fullText = el.textContent;
        var shortText = fullText.substring(0, 100) + '...';

        el.dataset.full = fullText;
        el.dataset.short = shortText;

        if (fullText.length > 100) {
          el.textContent = shortText;
        }
      });
    });
  </script>
@endsection
