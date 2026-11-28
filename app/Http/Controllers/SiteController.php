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

        return back()->with('success', 'Thanks! Cruxnest will follow up within one business day.');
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
            'day-pass' => [
                'title' => 'Day Pass',
                'summary' => 'Full-day bouldering access with orientation.',
                'body' => 'Cruxnest day passes include circuit maps for Portland visitors.',
                'image' => 'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1600&q=80',
            ],
            'membership' => [
                'title' => 'Membership',
                'summary' => 'Monthly access with guest passes and board hours.',
                'body' => 'Memberships track check-ins and retail chalk credits.',
                'image' => 'https://images.unsplash.com/photo-1522163182402-834f871fd8bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'board-training-block' => [
                'title' => 'Board Training Block',
                'summary' => 'Capacity-limited board sessions with timers.',
                'body' => 'Blocks keep boards from overcrowding during rain weeks.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
            'youth-clinic' => [
                'title' => 'Youth Clinic',
                'summary' => 'Coached sessions for ages 7–14.',
                'body' => 'Clinics include pad etiquette and progression notes.',
                'image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80',
            ],
            'community-night' => [
                'title' => 'Community Night',
                'summary' => 'Themed climbs, demos, and social hours.',
                'body' => 'Nights book setters and guest coaches on the calendar.',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a4?auto=format&fit=crop&w=1600&q=80',
            ],
            'shoe-rental' => [
                'title' => 'Shoe Rental',
                'summary' => 'Rental shoes scanned per visit.',
                'body' => 'Sizes are inventoried so peak nights stay stocked.',
                'image' => 'https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
