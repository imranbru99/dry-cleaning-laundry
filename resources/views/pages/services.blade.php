@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Presslane handles dry cleaning, shirt laundry, alterations, wedding gown care, leather & suede, and scheduled pickup routes across Greater Philadelphia.</p>
        <div class="grid-3">
            @foreach([
                ['dry-cleaning','Dry Cleaning','https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=1600&q=80'],
                ['shirt-laundry','Shirt Laundry','https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80'],
                ['alterations','Alterations','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['wedding-gown-care','Wedding Gown Care','https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=1600&q=80'],
                ['leather-suede','Leather & Suede','https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1600&q=80'],
                ['pickup-route','Pickup & Delivery Route','https://images.unsplash.com/photo-1441984904996-e0b6baae6e2d?auto=format&fit=crop&w=1600&q=80'],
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
