<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Support\Facades\Schema;

class PortfolioController extends Controller
{
    public function __invoke()
    {
        $p = config('portfolio');

        // Merge dynamic projects from database (if table exists)
        if (Schema::hasTable('projects')) {
            $dbProjects = Project::where('is_featured', true)->latest()->get()->map(fn ($proj) => [
                'title'    => $proj->title,
                'industry' => $proj->industry,
                'summary'  => $proj->summary,
                'modules'  => $proj->modules ?? [],
                'stack'    => $proj->stack ?? [],
            ])->toArray();

            if (!empty($dbProjects)) {
                $p['projects'] = array_merge($dbProjects, $p['projects']);
            }
        }

        $posts = Schema::hasTable('posts')
            ? Post::whereNotNull('published_at')->latest('published_at')->take(6)->get()
            : collect();

        $testimonials = collect(config('portfolio.testimonials'))
            ->reject(fn ($t) => ($t['sample'] ?? false) && app()->isProduction())
            ->values();

        return view('home', [
            'p'            => $p,
            'posts'        => $posts,
            'testimonials' => $testimonials,
        ]);
    }
}
