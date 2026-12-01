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

        return back()->with('success', 'Thanks! Labspan will follow up within one business day.');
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
            'stem-admissions-tour' => [
                'title' => 'STEM Admissions Tour',
                'summary' => 'STEM Admissions Tour desk with pathway and eligibility Q&A.',
                'body' => 'Labspan stem admissions tour logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1532094349784-50391aa45dcc?auto=format&fit=crop&w=1600&q=80',
            ],
            'research-pathways' => [
                'title' => 'Research Pathways',
                'summary' => 'Research Pathways desk with pathway and eligibility Q&A.',
                'body' => 'Labspan research pathways logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1507413356057-f38fc35c57ac?auto=format&fit=crop&w=1600&q=80',
            ],
            'lab-practicum-block' => [
                'title' => 'Lab Practicum Block',
                'summary' => 'Lab Practicum Block desk with pathway and eligibility Q&A.',
                'body' => 'Labspan lab practicum block logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1579154392429-89e695b86f78?auto=format&fit=crop&w=1600&q=80',
            ],
            'science-fair-symposium' => [
                'title' => 'Science Fair & Symposium',
                'summary' => 'Science Fair desk with pathway and eligibility Q&A.',
                'body' => 'Labspan science fair & symposium logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80',
            ],
            'stem-counseling-session' => [
                'title' => 'STEM Counseling Session',
                'summary' => 'STEM Counseling Session desk with pathway and eligibility Q&A.',
                'body' => 'Labspan stem counseling session logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1582719478250-04aaf40c5a6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'transcript-research-log' => [
                'title' => 'Transcript & Research Log',
                'summary' => 'Transcript desk with pathway and eligibility Q&A.',
                'body' => 'Labspan transcript & research log logs prerequisites, counselor notes, and fee lines on one student record.',
                'image' => 'https://images.unsplash.com/photo-1507413356057-f38fc35c57ac?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
