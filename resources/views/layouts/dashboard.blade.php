<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>𝓔𝓐𝓢𝓨𝓛𝓘𝓕𝓔 𝓢𝓞𝓛𝓤𝓣𝓘𝓞𝓝</title>
    @include('libraries\styles')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
    @include('components.nav')
    @include('components.sidebar')



    @include('components.footer')

    <style>
        body{
            background-color: #16171708
        }
    </style>
</body>
</html>
