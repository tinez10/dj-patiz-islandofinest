<?php

namespace App\Http\Controllers;

use App\Models\Mix;
use Inertia\Inertia;
use Inertia\Response;

class MixController extends Controller
{
    public function index(): Response
    {
        $mixes = Mix::query()->audio()->get();

        return Inertia::render('public/Mixes', [
            'mixes' => $mixes,
            'years' => $mixes->pluck('year')->unique()->sortDesc()->values(),
            'genres' => $mixes->pluck('genre')->unique()->sort()->values(),
        ]);
    }

    public function videos(): Response
    {
        $videos = Mix::query()->video()->get();

        return Inertia::render('public/Videos', [
            'videos' => $videos,
            'years' => $videos->pluck('year')->unique()->sortDesc()->values(),
            'genres' => $videos->pluck('genre')->unique()->sort()->values(),
        ]);
    }
}
