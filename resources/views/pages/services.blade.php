@extends('layouts.app')
@section('title', 'Construction Estimating Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ledgerline supports conceptual budgets through bid-day review for GCs, specialty contractors, and developers across Atlanta and Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['conceptual-schematic-estimates','Conceptual / Schematic Estimates','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80'],
                ['detailed-quantity-takeoffs','Detailed Quantity Takeoffs','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80'],
                ['csi-division-bid-packages','CSI Division Bid Packages','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
                ['remodel-tenant-improvement-estimating','Remodel & Tenant Improvement Estimating','https://images.unsplash.com/photo-1504307652234-7c0a3cf23d2b?auto=format&fit=crop&w=1200&q=80'],
                ['change-order-pricing-support','Change Order Pricing Support','https://images.unsplash.com/photo-1565008576549-57569a493462?auto=format&fit=crop&w=1200&q=80'],
                ['bid-day-strategy-peer-review','Bid-Day Strategy & Peer Review','https://images.unsplash.com/photo-1521737716860-874791f901b2?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection