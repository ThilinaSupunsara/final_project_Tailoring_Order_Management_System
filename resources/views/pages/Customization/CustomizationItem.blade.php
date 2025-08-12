@extends('layouts.dashboard')

@section('content')
<div class="container">
    <div style="text-align: right">
        <button type="submit" class="btn btn btn-outline-info mb-2" onclick="window.location.href='{{ route('Previous_customization.index') }}'"> <span class="glyphicon glyphicon-list"></span> Previous customization</button>
    </div>
<div class="d-flex justify-content-start flex-wrap">
    @foreach($customization_Item as $card)
        <div class="card me-3 ml-2 mb-3" style="width: 35rem;">
            <img src="{{ asset($card->photo) }}" class="card-img-top" alt="{{ $card->Item_Name }}" width="200" height="300">
            <div class="card-body" style="text-align: center" >

                <a href="{{ route('showCustomization',$card->id) }}" class="card-text" style="font-size: 16px">
                    {{ $card->Item_Name }}
                </a>
            </div>
        </div>
    @endforeach
</div>

</div>
@endsection
