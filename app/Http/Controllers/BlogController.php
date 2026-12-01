<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Support\BlogCategoryTheme;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::query()->published()->get();

        $categories = $posts
            ->pluck('category')
            ->filter()
            ->unique()
            ->values();

        if ($categories->isEmpty()) {
            $categories = collect([
                'Mindfulness and Meditation',
                'Emotional Wellness',
                'Health and Holistic Living',
                'Wealth and Financial Mindset',
                'Career and Personal Development',
                'Relationships and Communication',
                'Karma, Destiny and Spiritual Awareness',
                'Life Transformation',
            ]);
        }

        return view('pages.blogs', [
            'posts' => $posts,
            'featuredPost' => $posts->first(),
            'categories' => $categories,
        ]);
    }

    public function show(BlogPost $blog): View
    {
        abort_unless($blog->is_published, 404);

        $theme = BlogCategoryTheme::resolve($blog->category);

        $related = BlogPost::query()
            ->published()
            ->whereKeyNot($blog->getKey())
            ->when(
                filled($blog->category),
                fn ($query) => $query->where('category', $blog->category)
            )
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $extra = BlogPost::query()
                ->published()
                ->whereKeyNot($blog->getKey())
                ->whereNotIn('id', $related->modelKeys())
                ->take(3 - $related->count())
                ->get();

            $related = $related->concat($extra)->values();
        }

        return view('pages.blog-show', [
            'post' => $blog,
            'theme' => $theme,
            'related' => $related,
        ]);
    }
}
