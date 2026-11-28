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

        return back()->with('success', 'Thanks! Presslane will follow up within one business day.');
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
            'dry-cleaning' => [
                'title' => 'Dry Cleaning',
                'summary' => 'Suits, dresses, and wool pieces cleaned with care tags and press finish.',
                'body' => 'Presslane inspects stains on intake, applies the right process, and presses for hang-ready delivery so you are not re-ironing at home.',
                'image' => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=1600&q=80',
            ],
            'shirt-laundry' => [
                'title' => 'Shirt Laundry',
                'summary' => 'Crisp laundered shirts with starch options and hang or fold finish.',
                'body' => 'Weekly shirt bags stay on a ticket cadence so office wardrobes never pile up on Sunday night.',
                'image' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80',
            ],
            'alterations' => [
                'title' => 'Alterations',
                'summary' => 'Hems, take-ins, and button work tied to the same garment ticket.',
                'body' => 'Alterations share the cleaning ticket so fittings and press dates stay aligned.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'wedding-gown-care' => [
                'title' => 'Wedding Gown Care',
                'summary' => 'Preservation cleaning and boxed storage prep for heirloom dresses.',
                'body' => 'Gowns get detailed intake photos and a preservation checklist before boxing.',
                'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=1600&q=80',
            ],
            'leather-suede' => [
                'title' => 'Leather & Suede',
                'summary' => 'Specialist cleaning for jackets, bags, and suede pieces.',
                'body' => 'We note dye risks and finish expectations before processing so surprises stay rare.',
                'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1600&q=80',
            ],
            'pickup-route' => [
                'title' => 'Pickup & Delivery Route',
                'summary' => 'Scheduled neighborhood stops with ticketed bags and ready alerts.',
                'body' => 'Route days keep bags, invoices, and ready notices on one stop record.',
                'image' => 'https://images.unsplash.com/photo-1441984904996-e0b6baae6e2d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
