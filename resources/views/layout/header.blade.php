<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Manajemen Data Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Manajemen Data Buku</h1>
        @if (Auth::check)
        <p> Anda login sebagai: <strong>{{Auth::user()->email }}</strong>
            <form action="{{ route('logout')}}" method="post"></form>
            @csrf
            <button type="submit" class ="tombol">logout</button>
        </form>
            @endif
        <div class="nav">
            <ul>
                <li><a href="{{ url('/kategori') }}">Kategori</a></li>
                <li><a href="{{ url('/penerbit') }}">Penerbit</a></li>
                <li><a href="{{ url('/buku') }}">Buku</a></li>
            </ul>
        </div>