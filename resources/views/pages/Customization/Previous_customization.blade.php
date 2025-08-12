@extends('layouts.dashboard')
@section('content')
@if ($customization_Item->isNotEmpty())
<div class="container">
<div class="d-flex justify-content-start flex-wrap">
    @foreach($customization_Item as $card)
        <div class="card me-3 ml-2 mb-3" style="width: 35rem;">
            <img src="{{ asset($card->photo) }}" class="card-img-top" alt="{{ $card->Item_Name }}" width="200" height="300">
            <div class="card-body" style="text-align: center" >

                <a href="{{ route('showPreviousCustomization',$card->id) }}" class="card-text" style="font-size: 16px">
                    {{ $card->Item_Name }}
                </a>
                <form action="{{ route('DELETEPreviousCustomizationItem',$card->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <div>
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Customization Item?');">
                            <span class="glyphicon glyphicon-trash"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>
</div>
         @else
        <h3 class="mt-3 ml-4">
            No customization Item set yet. Please add your Item.
        </h3>
        @endif
@endsection
