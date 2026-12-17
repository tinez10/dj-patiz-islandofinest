<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\Mix;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteImage;
use App\Models\Testimonial;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('public/Home', [
            'events' => Event::query()->upcoming()->limit(4)->get(),
            'featuredMixes' => Mix::query()
                ->audio()
                ->where('is_featured', true)
                ->limit(3)
                ->get(),
            'latestVideo' => Mix::query()->video()->first(),
            'gallery' => GalleryImage::query()
                ->orderBy('sort_order')
                ->limit(8)
                ->get(),
            'products' => Product::query()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->limit(4)
                ->get(),
            'services' => Service::query()->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::query()
                ->where('is_featured', true)
                ->limit(3)
                ->get(),
            'siteImages' => SiteImage::resolved(),
        ]);
    }
}
