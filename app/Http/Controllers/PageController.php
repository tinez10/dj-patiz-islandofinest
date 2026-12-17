<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\Mix;
use App\Models\Service;
use App\Models\SiteImage;
use App\Models\Testimonial;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('public/About', [
            'testimonials' => Testimonial::query()
                ->where('is_featured', true)
                ->limit(3)
                ->get(),
            'gallery' => GalleryImage::query()
                ->orderBy('sort_order')
                ->limit(4)
                ->get(),
            'mixesCount' => Mix::query()->count(),
            'eventsCount' => Event::query()->count(),
            'siteImages' => SiteImage::resolved(),
        ]);
    }

    public function services(): Response
    {
        return Inertia::render('public/Services', [
            'services' => Service::query()->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::query()
                ->where('is_featured', true)
                ->limit(2)
                ->get(),
        ]);
    }

    public function gallery(): Response
    {
        return Inertia::render('public/Gallery', [
            'images' => GalleryImage::query()->orderBy('sort_order')->get(),
            'categories' => GalleryImage::query()
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('public/Privacy');
    }
}
