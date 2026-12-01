<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_presents_anubha_patel_branding_and_links_to_separate_pages(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Discover Your Inner Power')
            ->assertSee('Transform Your Mind. Transform Your Life.')
            ->assertSee('Welcome to a New Way of Living')
            ->assertSee('Transform Every Area of Your Life')
            ->assertSee('Meet Dr. Anubha Patel')
            ->assertSee('The Secret Code of Life Transformation')
            ->assertSee('The Conscious Living Journal')
            ->assertSee('Genuine participant reflections will appear here with consent.')
            ->assertSee('Book Your Personal Session')
            ->assertSee(route('about'), false)
            ->assertSee(route('programs'), false)
            ->assertSee(route('testimonials'), false)
            ->assertSee(route('blogs'), false)
            ->assertSee(route('gallery'), false)
            ->assertSee(route('contact'), false);
    }

    public function test_about_page_renders_its_content_and_shared_footer(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk()
            ->assertSee('About Dr. Anubha Patel')
            ->assertSee('My Personal Philosophy')
            ->assertSee('The BLEISS Philosophy')
            ->assertSee('You are not required to become someone else to experience a better life.')
            ->assertSee('Book a Session')
            ->assertSee('Transform Your Life. Redefine Your Success.')
            ->assertSee(route('contact'), false);
    }

    public function test_testimonials_page_renders_story_themes_and_permission_led_reflections(): void
    {
        $response = $this->get(route('testimonials'));

        $response->assertOk()
            ->assertSee('Real Experiences. Meaningful Transformations.')
            ->assertSee('Every individual has a')
            ->assertSee('different journey.')
            ->assertSee('Genuine stories, shared with care')
            ->assertSee('Participant reflections')
            ->assertSee('Coming soon')
            ->assertSee('Submit Your Testimonial')
            ->assertSee('Every meaningful transformation begins with a willingness to understand yourself.');
    }

    public function test_blogs_page_renders_featured_and_practical_articles(): void
    {
        $response = $this->get(route('blogs'));

        $response->assertOk()
            ->assertSee('The Conscious Living Journal')
            ->assertSee('Discover. Understand.')
            ->assertSee('Explore Our Blog Categories')
            ->assertSee('Keep Learning. Keep Growing.');
    }

    public function test_contact_page_renders_contact_options_form_and_starting_paths(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk()
            ->assertSee('Your Journey Towards Transformation')
            ->assertSee('Connect With Us For')
            ->assertSee('Send Us Your Enquiry')
            ->assertSee('Submit Enquiry')
            ->assertSee('Preferred Mode of Consultation')
            ->assertSee('maxlength="10"', false)
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('pattern="[0-9]{10}"', false)
            ->assertSee(route('programs'), false);
    }

    public function test_gallery_page_renders_reusable_photo_cards(): void
    {
        $response = $this->get(route('gallery'));

        $response->assertOk()
            ->assertSee('Moments of Learning, Growth and Transformation')
            ->assertSee('Mindfulness Workshops')
            ->assertSee('Photo moments will appear here soon.')
            ->assertSee(route('programs'), false);
    }

    #[DataProvider('pageRoutes')]
    public function test_navigation_destination_renders_its_own_page(
        string $routeName,
        string $pageTitle,
        string $ctaTitle,
        string $ctaButtonText,
        string $ctaRoute,
    ): void {
        $response = $this->get(route($routeName));

        $response->assertOk()
            ->assertSee($pageTitle)
            ->assertSee($ctaTitle)
            ->assertSee($ctaButtonText)
            ->assertSee(route($ctaRoute), false)
            ->assertSee('mind-training-cta-chip--focus', false)
            ->assertSee('mind-training-cta-satellite--outer', false)
            ->assertSee('mind-training-cta-satellite--inner', false)
            ->assertSee('Transform Your Life. Redefine Your Success.');
    }

    public static function pageRoutes(): array
    {
        return [
            'about' => [
                'about',
                'About Dr. Anubha Patel',
                'You are not required to become someone else to experience a better life.',
                'Book a Session',
                'contact',
            ],
            'testimonials' => [
                'testimonials',
                'Real Experiences. Meaningful Transformations.',
                'Every meaningful transformation begins with a willingness to understand yourself.',
                'Book a Session',
                'contact',
            ],
            'blogs' => [
                'blogs',
                'The Conscious Living Journal',
                'Stay connected with meaningful insights for your personal growth.',
                'Subscribe Now',
                'contact',
            ],
            'gallery' => [
                'gallery',
                'Moments of Learning, Growth and Transformation',
                'Join upcoming programs and discover new opportunities for learning and personal growth.',
                'Explore Upcoming Programs',
                'programs',
            ],
            'contact' => [
                'contact',
                'Your Journey Towards Transformation',
                'We look forward to connecting with you.',
                'Explore programs',
                'programs',
            ],
        ];
    }
}
