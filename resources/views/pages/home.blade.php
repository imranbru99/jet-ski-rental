@extends('layouts.app')

@section('title', 'WakeSprint Jet Rentals')
@section('meta_description', 'WakeSprint Jet Rentals offers hourly and half-day WaveRunner rentals, guided tours, and group packages on the Myrtle Beach oceanfront.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>WakeSprint<br>Jet Rentals</h1>
        <p>Ocean-ready WaveRunners, timed launch windows, and guided coastal runs for Myrtle Beach visitors who want salt spray — not paperwork chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a ski</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Rental services</h2>
        <p class="lede">Purpose-built WaveRunner experiences for first rides, half-day adventures, guided tours, and hotel groups along the Grand Strand.</p>
        <div class="grid-3">
            @foreach([
                ['hourly-jet-ski','Hourly Jet Ski','Timed WaveRunner slots with full briefing.','https://images.unsplash.com/photo-1600026453346-a76540c222bc?auto=format&fit=crop&w=1200&q=80'],
                ['guided-coastal-tour','Guided Coastal Tour','Led Grand Strand runs with radio contact.','https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1200&q=80'],
                ['half-day-package','Half-Day Package','Longer windows with fuel top-offs.','https://images.unsplash.com/photo-1621335829175-95f437384d7c?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why WakeSprint</h2>
        <p class="lede">Grand Strand launches with briefed safety, timed slots, and fleet telemetry so your ride starts on the water — not in a clipboard line.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Timed launch windows</h3>
                <p>You get a reserved slot, briefing, and a fueled ski — not an all-day maybe.</p>
            </div>
            <div class="panel">
                <h3>Tour + free-ride options</h3>
                <p>Ride solo along the coast or join a guided WakeSprint coastal run with photo stops.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fleet ops</h3>
                <p>Units, waivers, invoices, and AI assist live in one stack for peak Saturday volume.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the WakeSprint ERP used to schedule launches, track WaveRunners, and close rental invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Skis ready</div>
                    <div class="metric"><strong>$61k</strong> Week pipeline</div>
                    <div class="metric"><strong>9</strong> Tours booked</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-weight:800">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Rentals & launch scheduling</li>
                    <li>Fleet / gear inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the launch dock</h2>
        <p class="lede">Tips for Myrtle Beach riders on safety, timing, and getting the most from a WaveRunner window.</p>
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