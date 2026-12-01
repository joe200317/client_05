<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Database\Seeders\WebsiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogShowPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_blog_article_page_opens_from_slug(): void
    {
        $this->seed(WebsiteContentSeeder::class);

        $post = BlogPost::query()->published()->firstOrFail();

        $this->get(route('blogs'))
            ->assertOk()
            ->assertSee(route('blogs.show', $post), false)
            ->assertSee('Continue reading');

        $this->get(route('blogs.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee($post->excerpt)
            ->assertSee('Back to journal')
            ->assertSee('Begin with awareness', false);
    }

    public function test_unpublished_blog_article_returns_not_found(): void
    {
        $post = BlogPost::query()->create([
            'category' => 'Mindfulness and Meditation',
            'title' => 'Hidden Draft Insight',
            'slug' => 'hidden-draft-insight',
            'excerpt' => 'This draft should stay private.',
            'content' => 'Private draft content.',
            'reading_time' => '2 min read',
            'published_at' => now()->toDateString(),
            'is_published' => false,
        ]);

        $this->get(route('blogs.show', $post))->assertNotFound();
    }
}
