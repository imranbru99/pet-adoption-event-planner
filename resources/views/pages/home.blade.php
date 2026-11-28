@extends('layouts.app')

@section('title', 'Pawfare Event Studio')
@section('meta_description', 'Adoption days that run on time — venue layouts, volunteer shifts, sponsor booths, and animal flow tracked from first deposit to final invoice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pawfare<br>Event Studio</h1>
        <p>Adoption days that run on time — venue layouts, volunteer shifts, sponsor booths, and animal flow tracked from first deposit to final invoice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan an adoption day</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View event services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pawfare plans adoption days, pop-up meet-and-greets, sponsor booths, volunteer staffing grids, venue permits, and post-event reporting across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['adoption-day-production','Adoption Day Production','Animal flow, shade, and paperwork stations.','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
                ['volunteer-shift-grid','Volunteer Shift Grid','Role cards and heat-safe relief rotations.','https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80'],
                ['sponsor-booth-package','Sponsor Booth Package','Booth kits and clean sponsor reporting.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why rescues book Pawfare</h2>
        <p class="lede">Event producers who treat shade, water, and volunteer briefings as seriously as the Instagram flyer.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Flow-first layouts</h3>
                <p>Animal zones, paperwork tables, and exits planned so crowds do not bottleneck.</p>
            </div>
            <div class="panel">
                <h3>Volunteer shift grids</h3>
                <p>Briefings and role cards cut confusion on hot Texas mornings.</p>
            </div>
            <div class="panel">
                <h3>ERP-run events</h3>
                <p>Vendors, kits, and invoices live on one job so sponsors get clean reports.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pawfare ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Upcoming events</div>
                    <div class="metric"><strong>$86k</strong> Pipeline</div>
                    <div class="metric"><strong>54</strong> Booth kits</div>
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
