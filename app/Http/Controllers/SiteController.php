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

        return back()->with('success', 'Thanks! Ledgerline Estimating will follow up within one business day.');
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
            'conceptual-schematic-estimates' => [
                'title' => 'Conceptual / Schematic Estimates',
                'summary' => 'Early-budget narratives from sketches, BIM LOD 200, or narrative specs before drawings are final.',
                'body' => 'Ledgerline turns incomplete information into defendable square-foot and assembly-level budgets for Metro Atlanta owners and GCs. We document assumptions, flag long-lead divisions, and deliver CSI-aligned summaries your team can carry into design development.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'detailed-quantity-takeoffs' => [
                'title' => 'Detailed Quantity Takeoffs',
                'summary' => 'Digital measurement on PDF plans with itemized sheets tied to your bid format.',
                'body' => 'We measure areas, lengths, counts, and volumes from construction drawings using structured takeoff workflows. Deliverables include division roll-ups, export-friendly spreadsheets, and notes on plan conflicts — ready for your pricing template or ours.',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80',
            ],
            'csi-division-bid-packages' => [
                'title' => 'CSI Division Bid Packages',
                'summary' => 'Trade-scoped quantity packages aligned to MasterFormat divisions for sub outreach.',
                'body' => 'Need Division 03 concrete only, or divisions 09–10 for a TI bid? Ledgerline packages measured quantities, clarifications, and scope boundaries so subs quote apples-to-apples. We align naming with CSI conventions your Atlanta subs already recognize.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'remodel-tenant-improvement-estimating' => [
                'title' => 'Remodel & Tenant Improvement Estimating',
                'summary' => 'Fast-turn estimates for office refresh, retail build-outs, and occupied remodels.',
                'body' => 'TI schedules compress fast. We prioritize phased takeoffs, alternates, and allowance tracking so you can negotiate with landlords and tenants without re-measuring every revision. Phasing and after-hours assumptions are spelled out on the cover sheet.',
                'image' => 'https://images.unsplash.com/photo-1504307652234-7c0a3cf23d2b?auto=format&fit=crop&w=1600&q=80',
            ],
            'change-order-pricing-support' => [
                'title' => 'Change Order Pricing Support',
                'summary' => 'Documented deltas when scope shifts mid-job — quantities, unit reasoning, and backup.',
                'body' => 'When RFIs rewrite the plan set, Ledgerline re-measures affected areas and produces change-order worksheets your PM can attach to T&M or lump-sum requests. We highlight what changed, not just the new total, so owners see the logic.',
                'image' => 'https://images.unsplash.com/photo-1565008576549-57569a493462?auto=format&fit=crop&w=1600&q=80',
            ],
            'bid-day-strategy-peer-review' => [
                'title' => 'Bid-Day Strategy & Peer Review',
                'summary' => 'Second-set eyes on spreadsheets, sub coverage, and division gaps before you hit send.',
                'body' => 'On bid morning, Ledgerline reviews your recap sheet against takeoff totals, spots missing scope, and suggests leveling notes when sub quotes diverge. Think of it as an estimating pit crew for high-stakes Atlanta lettings.',
                'image' => 'https://images.unsplash.com/photo-1521737716860-874791f901b2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}