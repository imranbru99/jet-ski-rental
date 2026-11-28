@extends('layouts.app')
@section('title', 'Services — WakeSprint Jet Rentals')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hourly rentals, half-day packages, guided tours, lessons, group parties, and dock delivery across the Grand Strand.</p>
        <div class="grid-3">
            @foreach([
                ['hourly-jet-ski','Hourly Jet Ski Rental','https://images.unsplash.com/photo-1600026453346-a76540c222bc?auto=format&fit=crop&w=1600&q=80'],
                ['half-day-package','Half-Day Package','https://images.unsplash.com/photo-1621335829175-95f437384d7c?auto=format&fit=crop&w=1600&q=80'],
                ['guided-coastal-tour','Guided Coastal Tour','https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1600&q=80'],
                ['beginner-lessons','Beginner Lessons','https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=1600&q=80'],
                ['group-party-rentals','Group & Party Rentals','https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1600&q=80'],
                ['dock-delivery','Dock Delivery Service','https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?auto=format&fit=crop&w=1600&q=80'],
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