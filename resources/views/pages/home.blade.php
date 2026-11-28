@extends('layouts.app')

@section('title', 'Presslane Cleaners')
@section('meta_description', 'Ticketed dry cleaning, crisp shirt laundry, and same-day rush lanes for Philadelphia wardrobes — every garment tracked from drop-off to press.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Presslane<br>Cleaners</h1>
        <p>Ticketed dry cleaning, crisp shirt laundry, and same-day rush lanes for Philadelphia wardrobes — every garment tracked from drop-off to press.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a pickup</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View cleaning services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Presslane handles dry cleaning, shirt laundry, alterations, wedding gown care, leather & suede, and scheduled pickup routes across Greater Philadelphia.</p>
        <div class="grid-3">
            @foreach([
                ['dry-cleaning','Dry Cleaning','Suits and wool pieces with press finish.','https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=1600&q=80'],
                ['shirt-laundry','Shirt Laundry','Weekly shirts with starch options.','https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80'],
                ['pickup-route','Pickup Route','Ticketed bags on a neighborhood loop.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Philly chooses Presslane</h2>
        <p class="lede">A cleaner that treats tickets, stain notes, and route windows as seriously as the press — so suits come back right and on time.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Ticketed garments</h3>
                <p>Every piece gets a barcode and care note so rush orders do not get mixed with weekly laundry.</p>
            </div>
            <div class="panel">
                <h3>Route pickups</h3>
                <p>Center City and University City stops keep office wards on a predictable loop.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tickets</h3>
                <p>Orders, solvents inventory, and invoices live on one record for staff and customers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Presslane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Open tickets</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Route stops</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
