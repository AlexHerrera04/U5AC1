<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Post #{{ $post['id'] }}</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 700px;
            margin: 2rem auto;
            padding: 0 1rem;
            background: #f8fafc;
            color: #0f172a;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1.5rem;
            background: #ffffff;
        }

        .badge {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .badge-favorit {
            background: #16a34a;
        }

        .actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 0.55rem 0.9rem;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-danger {
            background: #dc2626;
            color: #ffffff;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        form {
            margin: 0;
        }
    </style>
</head>
<body>
    <a href="{{ route('posts.index') }}">← Tornar a la llista</a>

    <div class="card" style="margin-top: 1rem;">
        <span class="badge">ID {{ $post['id'] }}</span>

        @if ($favorit)
            <span class="badge badge-favorit">Ja és favorit</span>
        @endif

        <p><strong>User ID:</strong> {{ $post['userId'] }}</p>
        <h2>{{ $post['title'] }}</h2>
        <p>{{ $post['body'] }}</p>

        <div class="actions">
            @if (!$favorit)
                <form action="{{ route('favorits.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="post_id" value="{{ $post['id'] }}">
                    <button class="btn btn-primary" type="submit">Afegir a favorits</button>
                </form>
            @else
                <form action="{{ route('favorits.destroy', $post['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Treure de favorits</button>
                </form>
            @endif
        </div>
    </div>
</body>
</html>