<?php

namespace App\Http\Controllers;

use App\Support\ExpertiseCatalog;
use App\Support\InsightCatalog;
use App\Support\WorksCatalog;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function studio()
    {
        return view('pages.studio');
    }

    public function insight()
    {
        return view('pages.insight', [
            'insightPosts' => InsightCatalog::posts(),
            'featuredImages' => InsightCatalog::featuredImages(),
        ]);
    }

    public function insightShow(string $slug)
    {
        $post = InsightCatalog::findBySlug($slug);

        if ($post === null) {
            abort(404);
        }

        return view('pages.insight-detail', [
            'post' => $post,
            'prev' => InsightCatalog::previous($slug),
            'next' => InsightCatalog::next($slug),
        ]);
    }

    public function expertise()
    {
        return view('pages.expertise', [
            'heroImage' => ExpertiseCatalog::heroImage(),
            'services' => ExpertiseCatalog::services(),
            'sectors' => ExpertiseCatalog::sectors(),
        ]);
    }

    public function works()
    {
        return view('pages.works', [
            'worksCatalogTabs' => WorksCatalog::tabs(),
            'worksCatalogProjects' => WorksCatalog::projects(),
        ]);
    }

    public function workShow(string $slug)
    {
        $project = WorksCatalog::findBySlug($slug);

        if ($project === null) {
            abort(404);
        }

        return view('pages.work-detail', [
            'project' => $project,
            'prev' => WorksCatalog::previous($slug),
            'next' => WorksCatalog::next($slug),
        ]);
    }
}
