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

        return back()->with('success', 'Thanks! Oakspan will follow up within one business day.');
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
            'emergency-intake-coord' => [
                'title' => 'Emergency Intake Coord',
                'summary' => 'ED capacity notes with transfer windows.',
                'body' => 'Oakspan logs bed status and triage windows on the intake board.',
                'image' => 'https://images.unsplash.com/photo-1586773860418-d37222d8acce?auto=format&fit=crop&w=1600&q=80',
            ],
            'elective-surgery-pathway' => [
                'title' => 'Elective Surgery Pathway',
                'summary' => 'Pre-op through discharge with kit inventory.',
                'body' => 'Elective jobs attach OR slots and supply packs.',
                'image' => 'https://images.unsplash.com/photo-1551076805-e1869033fa41?auto=format&fit=crop&w=1600&q=80',
            ],
            'specialty-clinic-visit' => [
                'title' => 'Specialty Clinic Visit',
                'summary' => 'Ambulatory specialty slots across campuses.',
                'body' => 'Specialty jobs store clinic location and follow-up.',
                'image' => 'https://images.unsplash.com/photo-1519494141951-1eabe3c7c0f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'maternal-care-pathway' => [
                'title' => 'Maternal Care Pathway',
                'summary' => 'Prenatal to postpartum pathway boards.',
                'body' => 'Maternal jobs attach visit series and bed holds.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
            'outpatient-diagnostics' => [
                'title' => 'Outpatient Diagnostics',
                'summary' => 'Lab and imaging tied to the pathway file.',
                'body' => 'Diagnostics jobs track draw times and report delivery.',
                'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80',
            ],
            'community-referral-desk' => [
                'title' => 'Community Referral Desk',
                'summary' => 'Outside provider referrals with status boards.',
                'body' => 'Referral desks attach documents and destination campus.',
                'image' => 'https://images.unsplash.com/photo-1587351021759-3e8481db3dce?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
