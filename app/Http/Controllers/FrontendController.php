<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Page;
use App\Models\PortfolioItem;
use App\Models\Service;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    private function locale(): string
    {
        return app()->getLocale();
    }

    private function pageByKey(string $key): ?Page
    {
        return Page::query()
            ->where('key', $key)
            ->where('locale', $this->locale())
            ->where('is_published', true)
            ->first();
    }

    public function home()
    {
        return view('frontend.home', [
            'page' => $this->pageByKey('home'),
            'services' => Service::query()->where('locale', $this->locale())->where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function about()
    {
        return view('frontend.about', ['page' => $this->pageByKey('about')]);
    }

    public function services()
    {
        return view('frontend.services', [
            'page' => $this->pageByKey('services'),
            'services' => Service::query()->where('locale', $this->locale())->where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function portfolio()
    {
        return view('frontend.portfolio', [
            'page' => $this->pageByKey('portfolio'),
            'items' => PortfolioItem::query()->where('locale', $this->locale())->where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function blog()
    {
        return view('frontend.blog', [
            'page' => $this->pageByKey('blog'),
            'posts' => BlogPost::query()->where('locale', $this->locale())->where('is_published', true)->latest('published_at')->paginate(6),
        ]);
    }

    public function blogShow(string $slug)
    {
        $post = BlogPost::query()->where('locale', $this->locale())->where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('frontend.blog-show', compact('post'));
    }

    public function contact()
    {
        return view('frontend.contact', ['page' => $this->pageByKey('contact')]);
    }
}
