@extends('layouts.dashboard')

@section('content')

<style>

    .customization-menu {
        position: absolute;
        top: 15%;
        left: 31%;
        background: white;
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        display: none;
    }
    .customization-menu.show {
        display: block;
    }
    .option-item {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 10px;
        padding: 10px;
        cursor: pointer;
    }
    .option-item:hover {
        background-color: #f9f9f9;
    }
    .option-item input[type="radio"] {
        display: none;
    }
    .option-item img {
        width: 50px;
        height: auto;
        margin-right: 15px;
    }
    .option-item label {
        margin: 0;
        font-size: 14px;
        font-weight: bold;
    }
    .option-item.selected {
        background-color: #d9f1d6;
        border-color: #7cf748;
    }
    .customization-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .customization-header h6 {
        margin: 0;
    }
    .reset-choice {
        font-size: 12px;
        color: #007bff;
        text-decoration: none;
        cursor: pointer;
    }
    .reset-choice:hover {
        text-decoration: underline;
    }
    .sidebar {
        background-color: #fff;
        border-right: 1px solid #ddd;
        height: 100vh;
        padding: 15px;
    }
    .sidebar .nav-link {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        color: #333;
    }
    .sidebar .nav-link img {
        width: 40px;
        height: 40px;
        margin-right: 10px;
    }
    .product-view {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;

    }
</style>

<div class="container-fluid">
    <div class="row">

        <div class="col-2 sidebar">
            <h5 class="text-uppercase">customization item</h5>
            <nav class="nav flex-column ">
                @foreach ($customization_Categories as $customization_Category)
                    <a href="#" class="nav-link mt-4" onclick="toggleMenu('Menu{{ $customization_Category->id }}')">
                        <img src="{{ asset($customization_Category->photo) }}" alt="{{ $customization_Category->Category_Name }}">
                        {{ $customization_Category->Category_Name }}
                    </a>
                @endforeach
            </nav>
        </div>


        <div class="col-10 product-view">
            <img src="{{ asset($customization_Item->photo) }}" alt="Product" class="img-fluid" width="550px" height="300px">
        </div>
    </div>
</div>

<form action="{{ route('customizations.store',$ID) }}" method="POST">
    @csrf
    <input type="hidden" name="product_id" value="{{ $customization_Item->id }}">

    @foreach ($customization_Categories as $customization_Category)
        <div id="Menu{{ $customization_Category->id }}" class="customization-menu">
            <div class="customization-header">
                <h6>{{ $customization_Category->Category_Name }}</h6>
                <a href="#" class="reset-choice" onclick="resetChoice('{{ $customization_Category->id }}')">. RESET CHOICE</a>
                <button class="btn-close" onclick="toggleMenu('Menu{{ $customization_Category->id }}')"></button>
            </div>

            @foreach ($customization_Category->parts as $Customization__Part)
                <div class="option-item" onclick="selectOption(this)">
                    <input type="radio" value="{{ $Customization__Part->id }}" name="part{{ $customization_Category->id }}">
                    <img src="{{ asset($Customization__Part->Preview_photo) }}" alt="{{ $Customization__Part->parts_Name }}" hidden>
                    <img src="{{ asset($Customization__Part->photo) }}" alt="{{ $Customization__Part->parts_Name }}">
                    <label for="normal">{{ $Customization__Part->parts_Name }}</label>
                </div>
            @endforeach
        </div>
    @endforeach

    <button type="submit" class="btn btn-success mt-3 ml-4 mb-3"> <span class="glyphicon glyphicon-save"></span> Save Customization</button>
</form>


<script>
    function toggleMenu(menuId) {

        const menus = document.querySelectorAll('.customization-menu');


        menus.forEach(menu => {
            if (menu.id !== menuId) {
                menu.classList.remove('show');
            }
        });


        const menu = document.getElementById(menuId);
        if (menu) {
            menu.classList.toggle('show');
        }
    }

    function selectOption(option) {

    const categoryMenu = option.closest('.customization-menu');
    const categoryOptions = categoryMenu.querySelectorAll('.option-item');


    categoryOptions.forEach(item => item.classList.remove('selected'));


    option.classList.add('selected');


    option.querySelector('input[type="radio"]').checked = true;


    const newPhoto = option.querySelector('img').src;


    const productViewImage = document.querySelector('.product-view img');
    if (productViewImage) {
        productViewImage.src = newPhoto;
    }
}

    function resetChoice(categoryId) {
        console.log("Resetting choices for category: ", categoryId);
        const options = document.querySelectorAll('[name="part' + categoryId + '"]');
        options.forEach(item => item.checked = false);
        const selectedItems = document.querySelectorAll('.option-item.selected');
        selectedItems.forEach(item => item.classList.remove('selected'));
    }
</script>


@endsection
