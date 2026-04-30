<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FavoritController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'post_id' => ['required', 'integer', 'min:1'],
        ]);

        $postId = $validated['post_id'];

        if (Favorit::where('post_id', $postId)->exists()) {
            return redirect()->back()->with('info', 'Aquest post ja era favorit.');
        }

        $response = Http::get("https://jsonplaceholder.typicode.com/posts/{$postId}");
        $post = $response->json();

        if ($response->failed() || empty($post)) {
            return redirect()->back()->with('error', "No s'ha trobat el post {$postId}.");
        }

        Favorit::create([
            'post_id' => $post['id'],
            'title' => $post['title'],
            'body' => $post['body'],
            'user_id' => $post['userId'],
        ]);

        return redirect()->back()->with('success', 'Post afegit a favorits.');
    }

    public function index()
    {
        return redirect()->route('posts.index');
    }

    public function destroy(int $postId)
    {
        $favorit = Favorit::where('post_id', $postId)->firstOrFail();
        $favorit->delete();

        return redirect()->back()->with('success', 'Favorit eliminat.');
    }
}