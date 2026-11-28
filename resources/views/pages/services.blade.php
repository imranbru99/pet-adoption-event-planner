@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pawfare plans adoption days, pop-up meet-and-greets, sponsor booths, volunteer staffing grids, venue permits, and post-event reporting across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['adoption-day-production','Adoption Day Production','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
                ['pop-up-meet-greet','Pop-up Meet & Greet','https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80'],
                ['sponsor-booth-package','Sponsor Booth Package','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['volunteer-shift-grid','Volunteer Shift Grid','https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1600&q=80'],
                ['venue-permit-coord','Venue & Permit Coord','https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80'],
                ['post-event-report','Post-Event Report','https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1600&q=80'],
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
