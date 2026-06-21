<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Profile</title>
</head>

<body>
    @auth
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    <a href="{{ route('homepage') }}">Kembali ke homepage</a>
        <div style="margin-top: 20px;">
            <h3>Foto Profil:</h3>
            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Foto {{ Auth::user()->name }}"
                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">

            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>

            <p><strong>Role km:</strong>
                @foreach (Auth::user()->roles as $role)
                    <span>{{ $role->name }}{{ !$loop->last ? ',' : '' }}</span>
                @endforeach
                <br>
                <a href="{{ route('profile.edit') }}">Edit Profil</a>
            </p>
            <div style="padding: 15">
                <h2>Artikel saya: </h2>
                @forelse( $article as $a )
                <div>
                    <h3>{{ $a->title }}</h3>
                    <p>Status: {{ $a->status }}</p>
                </div>
                <p>Status:
                    @if($a->status == 'pending')
                        ⏳ Menunggu Review
                    @elseif($a->status == 'approved')
                        ✅ Disetujui
                    @else
                        ❌ Ditolak
                    @endif
                </p>
                <p>Reviewer: {{ $a->approver->name ?? 'Belum direview' }}</p>
                @empty
                <p>Belum ada artikel</p>
                @endforelse
            </div>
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
</body>

</html>
