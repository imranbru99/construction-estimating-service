@extends('layouts.app')

@section('title', 'Ledgerline Estimating')
@section('meta_description', 'Conceptual budgets, detailed quantity takeoffs, CSI division bid packages, and bid-day support for contractors across Metro Atlanta by Ledgerline Estimating.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <span class="hero-kicker">Metro Atlanta · CSI-aligned</span>
        <h1>Numbers that <em>win</em> the bid.</h1>
        <p>Ledgerline Estimating delivers schematic budgets, digital takeoffs, and division bid packages — plus change-order and bid-day backup when Atlanta schedules tighten.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a takeoff</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View estimating services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Estimating services</h2>
        <p class="lede">Six core offers — from early conceptual budgets through bid-morning peer review — structured for GCs, subs, and developers.</p>
        <div class="grid-3">
            @foreach([
                ['conceptual-schematic-estimates','Conceptual / Schematic Estimates','Defensible early budgets with documented assumptions.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80'],
                ['detailed-quantity-takeoffs','Detailed Quantity Takeoffs','Itemized digital measurement on your plan set.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80'],
                ['csi-division-bid-packages','CSI Division Bid Packages','Trade-scoped packages subs can quote cleanly.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Ledgerline</h2>
        <p class="lede">An estimating desk that treats spreadsheets, CSI structure, and bid deadlines as one system — not three side gigs.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>CSI-first structure</h3>
                <p>Outputs align to MasterFormat divisions your Atlanta subs already price against.</p>
            </div>
            <div class="panel">
                <h3>Traceable quantities</h3>
                <p>Measured lines tie back to sheets so PMs can defend numbers in VE meetings and CO negotiations.</p>
            </div>
            <div class="panel">
                <h3>ERP-backed delivery</h3>
                <p>Jobs, products, invoices, and AI assist live in one Filament stack — same data your admin sees.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ledgerline ERP used to track takeoff jobs, service packages, and client billing.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open estimates</div>
                    <div class="metric"><strong>$242k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Bid this week</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-size:1.35rem;font-weight:800">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Estimate jobs & takeoff status</li>
                    <li>Takeoff / VE product catalog</li>
                    <li>Invoices & payments</li>
                    <li>AI content + estimating FAQ</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the desk</h2>
        <p class="lede">Guides and field notes for estimators, PMs, and precon teams.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection