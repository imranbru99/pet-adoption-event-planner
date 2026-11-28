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

        return back()->with('success', 'Thanks! Pawfare will follow up within one business day.');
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
            'adoption-day-production' => [
                'title' => 'Adoption Day Production',
                'summary' => 'Full-day production with animal flow, shade, and paperwork stations.',
                'body' => 'Pawfare maps kennel zones, intake tables, and exit paths so adopters move without crowding animals.',
                'image' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80',
            ],
            'pop-up-meet-greet' => [
                'title' => 'Pop-up Meet & Greet',
                'summary' => 'Shorter retail or park activations for featured animals.',
                'body' => 'Pop-ups keep footprints light while still logging leads and follow-ups.',
                'image' => 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80',
            ],
            'sponsor-booth-package' => [
                'title' => 'Sponsor Booth Package',
                'summary' => 'Booth kits, branding placement, and sponsor thank-you notes.',
                'body' => 'Sponsor packages include inventory pulls for tents, tables, and signage.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
            'volunteer-shift-grid' => [
                'title' => 'Volunteer Shift Grid',
                'summary' => 'Role cards, briefing times, and relief rotations.',
                'body' => 'Shift grids prevent mid-day burnout when Texas heat peaks.',
                'image' => 'https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1600&q=80',
            ],
            'venue-permit-coord' => [
                'title' => 'Venue & Permit Coord',
                'summary' => 'Park permits, insurance certificates, and load-in windows.',
                'body' => 'We track permit deadlines on the event job so nothing is filed the night before.',
                'image' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-event-report' => [
                'title' => 'Post-Event Report',
                'summary' => 'Adoption counts, volunteer hours, and sponsor impressions.',
                'body' => 'Reports pull from the ERP so boards and donors get numbers that match the day.',
                'image' => 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
