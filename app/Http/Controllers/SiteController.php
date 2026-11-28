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

        return back()->with('success', 'Thanks! Throttlebench will follow up within one business day.');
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
        return [
            'moto-diagnostics' => [
                'title' => 'Diagnostics',
                'summary' => 'Electrical and mechanical fault finding with written notes.',
                'body' => 'Throttlebench road-tests and logs codes before recommending parts so you approve the real scope.',
                'image' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1600&q=80',
            ],
            'scheduled-maintenance' => [
                'title' => 'Scheduled Maintenance',
                'summary' => 'Interval services for street and adventure bikes.',
                'body' => 'Maintenance packages follow OEM intervals with fluids and filters tracked on the work order.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'tire-wheel-service' => [
                'title' => 'Tire & Wheel',
                'summary' => 'Mount, balance, and TPMS work for street and ADV rubber.',
                'body' => 'Tire jobs include pressure specs and wear notes so the next interval is not a guess.',
                'image' => 'https://images.unsplash.com/photo-1449426468159-d96dbf08f19f?auto=format&fit=crop&w=1600&q=80',
            ],
            'brake-service' => [
                'title' => 'Brake Service',
                'summary' => 'Pads, fluid flushes, and lever feel corrections.',
                'body' => 'Brake work documents pad thickness and fluid condition before the bike leaves the bay.',
                'image' => 'https://images.unsplash.com/photo-1609630875171-b1321377ee65?auto=format&fit=crop&w=1600&q=80',
            ],
            'valve-adjustment' => [
                'title' => 'Valve Adjustment',
                'summary' => 'Clearance checks and shim work for high-mile engines.',
                'body' => 'Valve services include measured clearances stored on the customer’s service history.',
                'image' => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=1600&q=80',
            ],
            'performance-install' => [
                'title' => 'Performance Install',
                'summary' => 'Exhaust, ECU, and accessory installs with dyno notes when needed.',
                'body' => 'Performance installs keep part numbers and tune notes on the same job as the labor.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
