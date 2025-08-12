@extends('layouts.dashboard')
@section('content')
<style>

    .c {
      max-width: 600px;
      background-color: #f0f0f0;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      margin-top: 50px;
    }


    h2 {
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
      color: #343a40;
    }


    .star-rating {
      font-size: 5rem;
      display: flex;
      justify-content: center;
      gap: 0.5rem;
      margin-bottom: 20px;
    }
    .star-rating span {
      cursor: pointer;
      color: #ddd;
      transition: color 0.6s ease-in-out;
    }
    .star-rating span.checked {
      color: #ff6f00;
    }


    .feedback-form {
      background-color: #fff;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .feedback-form .form-label {
      font-weight: 600;
      color: #495057;
    }
    .feedback-form textarea {
      border-radius: 5px;
    }

  </style>


<div class="container c">
    <h2>Share Your Feedback</h2>


    <div class="star-rating">
        <span data-index="1">☆</span>
        <span data-index="2">☆</span>
        <span data-index="3">☆</span>
        <span data-index="4">☆</span>
        <span data-index="5">☆</span>
    </div>


    <div class="feedback-form">
        <form method="POST" action="{{ route('feedback.submit',$order->id) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="rating" id="rating" value="0">
            <div class="mb-3">
                <label for="feedbackText" class="form-label">Your Feedback</label>
                <textarea class="form-control" id="feedbackText" name="feedback" rows="4" placeholder="Let us know your thoughts..." required></textarea>
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Add a Photo (Optional)</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
            </div>
            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-pencil"></span> Submit Feedback</button>
            </div>
        </form>
    </div>
</div>
@if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
<script>
    
    let stars = document.querySelectorAll('.star-rating span');
    let ratingInput = document.getElementById('rating');

    stars.forEach((star, index) => {
        star.addEventListener('click', function () {
            ratingInput.value = index + 1;
            updateStarRating(index);
        });
    });

    function updateStarRating(selectedIndex) {
        stars.forEach((star, index) => {
            star.textContent = index <= selectedIndex ? '★' : '☆';
            star.classList.toggle('checked', index <= selectedIndex);
        });
    }
</script>

@endsection
