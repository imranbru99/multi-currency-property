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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Multi Currency Property',
                'category' => 'Real estate',
                'blurb' => 'Property code, Address, Available, Property note, Asking price, Quantity',
                'body' => 'Timbertable records Multi Currency Property for Multi Currency Property in Accra.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Multi Currency Property',
                'category' => 'Real estate',
                'blurb' => 'Account, Contact, Credit ok, Account note, Due, Window end',
                'body' => 'Timbertable records Accounts · Multi Currency Property for Multi Currency Property in Accra.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Timbertable',
                'category' => 'Real estate',
                'blurb' => 'Reference, Chase on, Receipt sent, Late fee, Paid, Method',
                'body' => 'Timbertable records Money · Timbertable for Multi Currency Property in Accra.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Accra',
                'category' => 'Real estate',
                'blurb' => 'Station, Badge, Crew note, Emergency contact, Language, Active',
                'body' => 'Timbertable records Crew · Accra for Multi Currency Property in Accra.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Multi Currency Property',
                'category' => 'Real estate',
                'blurb' => 'Supplier, Item, Supplier SKU, Last cost, Next delivery, Ships from',
                'body' => 'Timbertable records Suppliers · Multi Currency Property for Multi Currency Property in Accra.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Timbertable',
                'category' => 'Real estate',
                'blurb' => 'Entry, Happened, Time, What happened, Witness, Visible to the team',
                'body' => 'Timbertable records Diary · Timbertable for Multi Currency Property in Accra.',
                'image' => '',
            ],
        ];
    }
}
