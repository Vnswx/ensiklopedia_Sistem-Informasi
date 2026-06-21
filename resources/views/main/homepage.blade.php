<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>
</head>

<body>
    @auth
        <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
        @if (Auth::user()->hasRole('admin'))
            <a href="{{ route('admin.panel') }}" style="color: red;">Masuk ke Panel Admin</a>
        @endif

        <div style="margin-top: 20px;">
                <a href="{{ route('profile.index') }}">Ke halaman profil</a>
                <a href="{{ route('article.index') }}">Buat Artikel</a> <br>
                <a href="{{ route('article.catalog') }}">Katalog article</a>

            <div style="padding: 15">
                <h1>Judul: {{ $profil->title ?? 'Belum ada data' }}</h1>
                <p>isi: {{ $profil->content ?? 'Belum ada data' }}</p> <br>
                <h2>Akademik: </h2>
                @foreach ($akademik as $a)
                    <p>{{ $a->title }}</p>
                    <p>{{ $a->content }}</p>
                @endforeach
            </div>
            </p>
        </div>

        <hr>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth
    @guest
        <div style="background: #f4f4f4; padding: 15px;">
            <p>Login dlu pls.</p>
            <a href="/login"><button>Login Sekarang</button></a>
            <a href="/register">Daftar Akun</a>
        </div>
    @endguest
    <hr>
    <p>Terbuka untuk umum</p>
</body>

</html>
