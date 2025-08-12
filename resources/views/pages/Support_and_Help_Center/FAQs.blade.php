@extends('layouts.dashboard')
@section('content')
<style>
    .faq-card {
        border: 2px solid #959595;
        border-radius: 8px;
        margin-bottom: 15px;
        padding: 15px;

        transition: box-shadow 0.3s;
    }
    .faq-card:hover {
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }
    .faq-question {
        font-weight: bold;
        cursor: pointer;
    }
    .faq-answer {
        margin-top: 10px;
        display: none;
    }
</style>
<div class="container mt-5">
    <h2 class="text-center mb-4">Support FAQs</h2>

    <div id="faq-list">
        @if($faqs->isEmpty())
            <p class="text-center">No FAQs available at the moment.</p>
        @else
            @foreach($faqs as $faq)
                <div class="faq-card">
                    <div class="faq-question">{{ $faq->question }}</div>
                    <div class="faq-answer">
                        <p>{{ $faq->answer }}</p>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>


<script>
    
    let faqCards = document.querySelectorAll('.faq-card');
    faqCards.forEach(function(card) {
        card.addEventListener('click', function() {
            let answer = this.querySelector('.faq-answer');
            answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
        });
    });
</script>
@endsection
