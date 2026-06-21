<!DOCTYPE html>
<html>
<head>
    <title>Catalog Artikel</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; }
        .container { padding:40px; }
        .search-box { margin-bottom:20px; }
        input { padding:10px; width:300px; }
        .grid {
            display:grid;
            grid-template-columns: repeat(4,1fr);
            gap:20px;
        }
        .card {
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 3px 8px rgba(0,0,0,0.2);
        }
        .card img {
            width:100%;
            height:150px;
            object-fit:cover;
        }
        .card-body {
            padding:10px;
        }
        .code {
            font-size:12px;
            color:gray;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Catalog Artikel</h2>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Cari berdasarkan kode..."
               value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <div class="grid">
        @forelse($article as $article)
            <div class="card">
                <img src="{{ asset('storage/'.$article->image) }}">

                <div class="card-body">
                    <div class="code">{{ $article->code }}</div>
                    <h4>{{ $article->title }}</h4>

                    <p>{{ Str::limit($article->content, 60) }}</p>

                    <small>By: {{ $article->user->name }}</small><br>
                    <small>Kategori: {{ $article->categories->title }}</small>
                </div>
            </div>
        @empty
            <p>Tidak ada artikel</p>
        @endforelse
    </div>

    {{-- {{ $article->links() }} --}}

</div>

</body>
</html>