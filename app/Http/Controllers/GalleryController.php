<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $photos = GalleryPhoto::query()->visible()->get();

        $themes = [
            [
                'slug' => 'mindfulness-workshops',
                'title' => 'Mindfulness Workshops',
                'description' => 'Explore moments of learning, reflection and mindful living.',
            ],
            [
                'slug' => 'corporate-training',
                'title' => 'Corporate Training Programs',
                'description' => 'Discover professional learning experiences focused on workplace wellness and emotional awareness.',
            ],
            [
                'slug' => 'educational-programs',
                'title' => 'Educational Programs',
                'description' => 'Explore sessions designed to support students, educators and lifelong learners.',
            ],
            [
                'slug' => 'social-empowerment',
                'title' => 'Social Empowerment Initiatives',
                'description' => 'Discover community activities that encourage awareness, compassion and responsible living.',
            ],
            [
                'slug' => 'awards-recognitions',
                'title' => 'Awards and Recognitions',
                'description' => 'Explore important professional achievements, recognitions and milestones.',
            ],
            [
                'slug' => 'media-appearances',
                'title' => 'Media and Public Appearances',
                'description' => 'Discover interviews, speaking engagements, public events and professional interactions.',
            ],
            [
                'slug' => 'book-launches',
                'title' => 'Book Launches and Author Events',
                'description' => 'Explore memorable moments connected with The Secret Code of Life Transformation.',
            ],
        ];

        return view('pages.gallery', compact('photos', 'themes'));
    }
}
