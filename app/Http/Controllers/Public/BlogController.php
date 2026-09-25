<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOMeta;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        SEOMeta::setTitle('Blog Construction & Bâtiment à Marrakech | TS Multi-Techniques', false);
        SEOMeta::setDescription('Conseils, actualités et informations sur la construction, le bâtiment, la rénovation, l’étanchéité et le suivi de chantier.');

        $query = Post::where('status', 'published')
            ->with('category')
            ->latest('published_at');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = Category::where('type', 'blog')->get();

        return view('public.blog', compact('posts', 'categories'));
    }

    public function show(string $slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->with(['category', 'user'])
            ->firstOrFail();

        $related = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.post-detail', compact('post', 'related'));
    }
}
