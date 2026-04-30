<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PostController extends Controller
{
    private string $baseUrl = 'https://jsonplaceholder.typicode.com/posts';

    public function index()
    {
        $response = Http::get($this->baseUrl);

        abort_if($response->failed(), 502, "No s'han pogut carregar els posts de l'API.");

        $posts = array_slice($response->json(), 0, 10);
        $favorits = Favorit::orderBy('created_at', 'desc')->get();
        $favoritIds = $favorits->pluck('post_id')->all();

        return view('favorits.index', compact('posts', 'favorits', 'favoritIds'));
    }

    public function show(int $id)
    {
        $response = Http::get("{$this->baseUrl}/{$id}");
        $post = $response->json();

        abort_if($response->failed() || empty($post), 404, 'Post no trobat.');

        $favorit = Favorit::where('post_id', $id)->first();

        return view('posts.show', compact('post', 'favorit'));
    }

    public function store(Request $request)
    {
        $response = Http::post($this->baseUrl, [
            'title' => $request->input('title'),
            'body' => $request->input('body'),
            'userId' => $request->input('userId', 1),
        ]);

        return response()->json([
            'status' => $response->status(),
            'data' => $response->json(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $response = Http::put("{$this->baseUrl}/{$id}", [
            'id' => $id,
            'title' => $request->input('title'),
            'body' => $request->input('body'),
            'userId' => $request->input('userId', 1),
        ]);

        return response()->json([
            'status' => $response->status(),
            'data' => $response->json(),
        ]);
    }

    public function destroy(int $id)
    {
        $response = Http::delete("{$this->baseUrl}/{$id}");

        return response()->json([
            'status' => $response->status(),
            'message' => "Post {$id} eliminat",
        ]);
    }
}