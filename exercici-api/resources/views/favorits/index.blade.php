<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Posts i favorits</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
            background: #f8fafc;
            color: #0f172a;
        }

        h1, h2 {
            margin-bottom: 0.75rem;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .summary {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .pill {
            background: #e2e8f0;
            border-radius: 999px;
            padding: 0.4rem 0.8rem;
            font-size: 0.95rem;
        }

        .alert {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success { background: #dcfce7; color: #166534; }
        .alert-info { background: #dbeafe; color: #1d4ed8; }
        .alert-error { background: #fee2e2; color: #b91c1c; }

        .grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .badge {
            display: inline-block;
            background: #2563eb;
            color: #ffffff;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.8rem;
            margin-bottom: 0.75rem;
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

        .btn-link {
            color: #2563eb;
            text-decoration: none;
        }

        .muted {
            color: #64748b;
            font-size: 0.95rem;
        }

        form {
            margin: 0;
        }

        @media (max-width: 800px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <h1>Posts de JSONPlaceholder</h1>
        <a class="btn-link" href="{{ route('posts.index') }}">Refrescar</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="summary">
        <div class="pill">Posts carregats: <strong>{{ count($posts) }}</strong></div>
        <div class="pill">Favorits guardats: <strong>{{ $favorits->count() }}</strong></div>
    </div>

    <div class="grid">
        <section>
            <h2>Tots els posts</h2>

            @foreach ($posts as $post)
                <div class="card">
                    <span class="badge">ID {{ $post['id'] }}</span>

                    @if (in_array($post['id'], $favoritIds, true))
                        <span class="badge badge-favorit">Favorit</span>
                    @endif

                    <h3>{{ $post['title'] }}</h3>
                    <p>{{ $post['body'] }}</p>

                    <div class="actions">
                        <a class="btn-link" href="{{ route('posts.show', $post['id']) }}">Veure detall</a>

                        @if (!in_array($post['id'], $favoritIds, true))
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
            @endforeach
        </section>

        <aside>
            <h2>Favorits</h2>

            @forelse ($favorits as $favorit)
                <div class="card">
                    <span class="badge badge-favorit">Post {{ $favorit->post_id }}</span>
                    <h3>{{ $favorit->title }}</h3>
                    <p class="muted">User {{ $favorit->user_id }}</p>

                    <div class="actions">
                        <a class="btn-link" href="{{ route('posts.show', $favorit->post_id) }}">Veure detall</a>

                        <form action="{{ route('favorits.destroy', $favorit->post_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card">
                    <p class="muted">Encara no tens cap favorit guardat.</p>
                </div>
            @endforelse
        </aside>
    </div>
</body>
</html>