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

        return back()->with('success', 'Thanks! Isthmus will follow up within one business day.');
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
            'thyroid-ultrasound' => [
                'title' => 'Thyroid Ultrasound',
                'summary' => 'Nodule mapping with TI-RADS boards.',
                'body' => 'Isthmus logs lobe maps on the study job.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'lymph-node-mapping' => [
                'title' => 'Lymph-Node Mapping',
                'summary' => 'Cervical node maps for complex cases.',
                'body' => 'Node jobs attach compartment notes beside the claim.',
                'image' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1600&q=80',
            ],
            'fna-prep-pathway' => [
                'title' => 'FNA Prep Pathway',
                'summary' => 'Consent and kit prep before aspiration.',
                'body' => 'FNA prep stores consent and scheduling boards.',
                'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=1600&q=80',
            ],
            'tsh-free-t4-panel' => [
                'title' => 'TSH / Free-T4 Panel',
                'summary' => 'Endocrine lab panels with result windows.',
                'body' => 'Lab jobs publish draw ETAs next to invoices.',
                'image' => 'https://images.unsplash.com/photo-1631049035182-249067d7618e?auto=format&fit=crop&w=1600&q=80',
            ],
            'nodule-surveillance-board' => [
                'title' => 'Nodule Surveillance Board',
                'summary' => 'Interval ultrasound with prior comparison.',
                'body' => 'Surveillance pathways document interval and priors.',
                'image' => 'https://images.unsplash.com/photo-1638202993929-652e3e6e8e8e?auto=format&fit=crop&w=1600&q=80',
            ],
            'endocrinology-result-review' => [
                'title' => 'Endocrinology Result Review',
                'summary' => 'Read review with therapy-planning notes.',
                'body' => 'Review slots publish result dates next to the claim.',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350daa9392?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
