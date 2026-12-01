<?php

namespace Tests\Feature;

use Database\Seeders\WebsiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_anubha_patel_branding(): void
    {
        $this->seed(WebsiteContentSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dr. Anubha Patel')
            ->assertSee('Discover Your Inner Power')
            ->assertSee('Transform Every Area of Your Life');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Holistic Life Wellness Consultant')
            ->assertSee('The BLEISS Philosophy');

        $this->get(route('programs'))
            ->assertOk()
            ->assertSee('Mindfulness and Conscious Living')
            ->assertSee('Corporate Mindfulness and Workplace Wellness');

        $this->get(route('blogs'))
            ->assertOk()
            ->assertSee('The Conscious Living Journal')
            ->assertSee('How to Discover the Answers Hidden Within You');

        $this->get(route('testimonials'))
            ->assertOk()
            ->assertSee('Real Experiences. Meaningful Transformations.');

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Mindfulness Workshops')
            ->assertSee('Book Launches and Author Events');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Your Journey Towards Transformation')
            ->assertSee('Preferred Mode of Consultation');
    }
}
