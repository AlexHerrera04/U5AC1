<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PostController extends Controller
{
    private string $baseUrl = 'https://jsonplaceholder.typicode.com/posts';

    // ─── GET — llistar posts + favorits (Part 3: vista híbrida) ───────────
    public function index()
    {
        $response = Http::get($this->baseUrl);
        $posts    = array_slice($response->json(), 0, 10);
        $favorits = Favorit::all(); // de la BD pròpia

        return view('favorits.index', compact('posts', 'favorits'));
    }

    // ─── GET per ID ────────────────────────────────────────────────────────
    public function show(int $id)
    {
        $response = Http::get("{$this->baseUrl}/{$id}");
        $post = $response->json();

        return view('posts.show', compact('post'));
    }

    // ─── POST ───────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $response = Http::post($this->baseUrl, [
            'title'  => $request->input('title'),
            'body'   => $request->input('body'),
            'userId' => $request->input('userId', 1),
        ]);

        return response()->json([
            'status' => $response->status(),
            'data'   => $response->json(),
        ]);
    }

    // ─── PUT ────────────────────────────────────────────────────────────────
    public function update(Request $request, int $id)
    {
        $response = Http::put("{$this->baseUrl}/{$id}", [
            'id'     => $id,
            'title'  => $request->input('title'),
            'body'   => $request->input('body'),
            'userId' => $request->input('userId', 1),
        ]);

        return response()->json([
            'status' => $response->status(),
            'data'   => $response->json(),
        ]);
    }

    // ─── DELETE ─────────────────────────────────────────────────────────────
    public function destroy(int $id)
    {
        $response = Http::delete("{$this->baseUrl}/{$id}");

        return response()->json([
            'status'  => $response->status(),
            'message' => "Post {$id} eliminat",
        ]);
    }
}
