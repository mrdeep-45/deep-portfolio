<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function __invoke()
    {
        // Sample testimonials are only shown while developing.
        // In production, only real ones (without 'sample' => true) appear.
        $testimonials = collect(config('portfolio.testimonials'))
            ->reject(fn ($t) => ($t['sample'] ?? false) && app()->isProduction())
            ->values();

        return view('home', [
            'p'            => config('portfolio'),
            'testimonials' => $testimonials,
        ]);
    }
}
