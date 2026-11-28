<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! ClearBreeze will follow up within one business day to schedule your duct inspection.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        $images = config('brand.images');

        return [
            'residential-duct-cleaning' => [
                'title' => 'Residential Duct Cleaning',
                'summary' => 'Whole-home supply and return cleaning that pulls dust, pet dander, and debris out of your HVAC trunk lines.',
                'body' => 'ClearBreeze Ductworks seals registers, agitates trunk and branch runs, and vacuums with negative-pressure equipment so Charlotte homes breathe cleaner air. We finish with register wipe-downs and a post-clean airflow check so you can feel the difference in every room.',
                'image' => $images['residential'],
            ],
            'commercial-hvac-duct-cleaning' => [
                'title' => 'Commercial HVAC Duct Cleaning',
                'summary' => 'After-hours duct programs for offices, retail, clinics, and light industrial spaces across Charlotte.',
                'body' => 'We map your rooftop units, air handlers, and distribution runs, then stage crews around your operating hours. Documentation includes before/after photos and zone notes so facilities managers can show compliance and plan the next PM cycle.',
                'image' => $images['commercial'],
            ],
            'dryer-vent-addon' => [
                'title' => 'Dryer Vent Add-On',
                'summary' => 'Light dryer-vent clearing bundled with duct work — primary focus stays on HVAC airflow.',
                'body' => 'When we are already on site for duct cleaning, we can brush and vacuum accessible dryer vents to restore tumble time and reduce lint buildup. This is an optional add-on; our core specialty remains supply and return duct systems.',
                'image' => $images['dryer_vent'],
            ],
            'sanitizing-antimicrobial-fogging' => [
                'title' => 'Sanitizing / Antimicrobial Fogging',
                'summary' => 'EPA-registered fogging applied after mechanical cleaning to treat remaining biological residue in duct interiors.',
                'body' => 'Fogging is never a substitute for agitation and vacuum. After mechanical cleaning, ClearBreeze applies antimicrobial fog where appropriate, vents the system safely, and notes treated zones for your service record.',
                'image' => $images['sanitizing'],
            ],
            'camera-duct-inspection' => [
                'title' => 'Camera Duct Inspection',
                'summary' => 'Video inspection of trunk lines and key branches so you see contamination before and after the clean.',
                'body' => 'We snake inspection cameras through accessible runs, capture stills for your estimate, and revisit the same spots after cleaning. Homeowners and property managers get a clear visual story — not just a verbal claim that the ducts are clean.',
                'image' => $images['camera'],
            ],
            'register-return-cleaning' => [
                'title' => 'Register & Return Cleaning',
                'summary' => 'Supply registers, return grilles, and nearby boot cavities cleaned so visible vents match the duct work behind them.',
                'body' => 'Dusty vents undo the feel of a clean system. We remove, wash, and reinstall registers and returns, wipe boot cavities, and reseat covers so living spaces look finished when the crew leaves.',
                'image' => $images['registers'],
            ],
        ];
    }
}
