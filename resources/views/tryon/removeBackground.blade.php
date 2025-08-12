@extends('layouts.dashboard')
@section('content')

<style>
    :root {
        --primary-color: #000000;
        --primary-hover: #121212;
        --secondary-color: #f8f9fa;
        --text-color: #333;
        --light-gray: #e9ecef;
        --border-radius: 8px;
        --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    h2 {
        text-align: center;
        margin-bottom: 30px;

    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .upload-section {
        background-color: #fff;
        padding: 25px;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 30px;
        border-left: 4px solid var(--primary-color);
        transition: var(--transition);
    }

    .upload-section:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    h3 {
        color: var(--primary-color);
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 1.5rem;
        border-bottom: 1px solid var(--light-gray);
        padding-bottom: 10px;
    }



    .upload-section form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: center;
        width: 100%;
    }

    label {
        font-weight: 600;
        margin-right: 5px;
        color: var(--text-color);
    }

    select,
    button,
    input[type="file"] {
        padding: 10px 15px;
        border: 1px solid #ccc;
        border-radius: var(--border-radius);
        font-size: 16px;
        transition: var(--transition);
    }

    input[type="file"] {
        padding: 8px;
        background-color: var(--secondary-color);
        border: 1px dashed #ccc;
    }

    select:focus,
    button:focus,
    input[type="file"]:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    }

    button {
        background-color: var(--primary-color);
        color: white;
        border: none;
        font-weight: 500;
        padding: 10px 20px;
        cursor: pointer;
    }

    button:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
    }

    p {
        margin-bottom: 15px;
        color: #555;
        line-height: 1.6;
    }

    .error-message {
        color: #dc3545;
        background-color: #f8d7da;
        padding: 10px 15px;
        border-radius: var(--border-radius);
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }

    .instructions {
        background-color: var(--secondary-color);
        padding: 15px;
        border-radius: var(--border-radius);
        margin-bottom: 20px;
    }

    .step-number {
        display: inline-block;
        background-color: var(--primary-color);
        color: white;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        text-align: center;
        line-height: 25px;
        margin-right: 10px;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .upload-section form {
            flex-direction: column;
            align-items: flex-start;
        }

        input[type="file"],
        select,
        button {
            width: 100%;
        }
    }
</style>

<h2>Virtual Fitting Room</h2>

<div class="container">


    <div class="upload-section">
        <h3><span class="step-number">1</span> Remove Background from Your Clothes Image</h3>
        <div class="instructions">
            <ul>
                <li>Click "Choose File" under "Upload Clothes Image to Remove Background" to select your clothing image.</li>
                <li>Click "Remove Background" to process the image.</li>
            </ul>
        </div>

        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        <form action="{{ route('remove.bg') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="image" required accept="image/*">
            <button type="submit" class="btn btn-primary">Remove Background</button>
        </form>
    </div>

    
    <div class="upload-section">
        <h3><span class="step-number">2</span> Upload the Removed Background Cloth Image for Try-On</h3>

        <form action="{{ route('TryOn') }}" method="GET">
            <p>If you have already processed an image, click "Next" to continue.</p>
            <button type="submit" class="btn btn-primary">Next</button>
        </form>
    </div>

</div>

@endsection
