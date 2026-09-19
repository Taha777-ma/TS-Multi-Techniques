<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class PostController extends Controller
{
    public function index()
    {
        SEOMeta::setTitle('Blog Aménagement Paysager Marrakech | Atelier Hantiti');
        SEOMeta::setDescription('Conseils, tendances et inspirations en aménagement paysager à Marrakech. Blog de l\'Atelier Hantiti, architecte paysagiste.');
        SEOMeta::setKeywords(['blog paysagiste Marrakech', 'conseils jardin Marrakech', 'tendances jardins Marrakech', 'tarifs architecte paysagiste Marrakech']);
        OpenGraph::setTitle('Blog Aménagement Paysager Marrakech | Atelier Hantiti');
        OpenGraph::setDescription('Conseils et inspirations en aménagement paysager à Marrakech.');
        OpenGraph::setUrl(url('/blog'));
        OpenGraph::addProperty('type', 'website');

        $posts      = Post::published()->with('category')->latest('published_at')->paginate(6);
        $categories = Category::where('type', 'blog')->get();

        return view('public.blog', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        SEOMeta::setTitle($post->meta_title ?? $post->title . ' | Atelier Hantiti');
        SEOMeta::setDescription($post->meta_description ?? $post->excerpt ?? 'Article du blog Atelier Hantiti.');
        SEOMeta::setKeywords([$post->title, 'blog paysagiste Marrakech', 'Atelier Hantiti']);
        OpenGraph::setTitle($post->meta_title ?? $post->title);
        OpenGraph::setDescription($post->meta_description ?? $post->excerpt ?? '');
        OpenGraph::setUrl(url('/blog/' . $post->slug));
        OpenGraph::addProperty('type', 'article');
        if ($post->cover_image) {
            OpenGraph::addImage(asset('storage/' . $post->cover_image));
        }

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)->get();

        return view('public.post-detail', compact('post', 'related'));
    }
}
