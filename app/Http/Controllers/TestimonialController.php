<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::query()
            ->published()
            ->get()
            ->unique('id')
            ->values();

        return view('pages.testimonials', compact('testimonials'));
    }
}
