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

        return back()->with('success', 'Thanks! WakeSprint will confirm your launch window shortly.');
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
            'hourly-jet-ski' => [
                'title' => 'Hourly Jet Ski Rental',
                'summary' => 'Single-hour WaveRunner slots with briefing, jacket, and fueled launch.',
                'body' => 'WakeSprint stages timed hourly rentals so you brief, launch, and ride a maintained ski along the Myrtle Beach coast. Perfect for first-timers who want a clean sixty minutes without all-day commitment.',
                'image' => 'https://images.unsplash.com/photo-1600026453346-a76540c222bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'half-day-package' => [
                'title' => 'Half-Day Package',
                'summary' => 'Extended ride windows with fuel top-offs and priority relaunch.',
                'body' => 'Half-day packages give groups more water time with scheduled fuel checks. Ideal for visitors who want morning or afternoon blocks instead of a single hour.',
                'image' => 'https://images.unsplash.com/photo-1621335829175-95f437384d7c?auto=format&fit=crop&w=1600&q=80',
            ],
            'guided-coastal-tour' => [
                'title' => 'Guided Coastal Tour',
                'summary' => 'Led runs with photo stops and radio contact along the Grand Strand.',
                'body' => 'Follow a WakeSprint guide on a paced coastal route. We brief hand signals, keep radios live, and choose calmer windows when afternoon chop builds.',
                'image' => 'https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1600&q=80',
            ],
            'beginner-lessons' => [
                'title' => 'Beginner Lessons',
                'summary' => 'Dockside instruction covering throttle, steering, and safe docking.',
                'body' => 'New riders get a structured lesson before free ride time. We cover start procedure, no-wake zones, and how to fall and remount safely.',
                'image' => 'https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-party-rentals' => [
                'title' => 'Group & Party Rentals',
                'summary' => 'Multi-ski blocks for bachelor parties, reunions, and hotel groups.',
                'body' => 'Reserve a pod of skis with staggered launches so your whole party gets water time. Waivers and invoices stay tied to one group record in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1600&q=80',
            ],
            'dock-delivery' => [
                'title' => 'Dock Delivery Service',
                'summary' => 'Deliver and recover units at participating Grand Strand docks.',
                'body' => 'Stay at a partner hotel or marina? WakeSprint can deliver fueled skis, brief on-site, and recover units after your window — subject to dock approval.',
                'image' => 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}