@extends('layouts.app')

@section('title', 'About WakeSprint Jet Rentals')
@section('meta_description', 'WakeSprint Jet Rentals offers hourly and half-day WaveRunner rentals, guided tours, and group packages on the Myrtle Beach oceanfront.')

@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Built for Grand Strand thrills</h2>
            <p class="lede">WakeSprint began as a two-ski dock cart for hotel guests. Today we run a Filament ERP fleet so units, waivers, and launch slots stay synchronized through summer peaks.</p>
            <p>We rent, brief, and recover WaveRunners for couples, bachelor parties, and family groups who want a clean coastal hour without hunting for a random beach stand.</p>
            <a class="btn btn-dark" href="{{ route('contact') }}" style="margin-top:1rem">Reserve a ski</a>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1621335829175-95f437384d7c?auto=format&fit=crop&w=1400&q=80" alt="WakeSprint Jet Rentals" style="width:100%;height:100%;min-height:320px;object-fit:cover;">
        </div>
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="wrap grid-3">
        <div class="panel"><h3>Service area</h3><p>Myrtle Beach, North Myrtle Beach, Surfside, and Grand Strand hotel docks.</p></div>
        <div class="panel"><h3>Fleet model</h3><p>Maintained WaveRunners with spare units, life jackets, and radio check-ins.</p></div>
        <div class="panel"><h3>Ops stack</h3><p>Filament ERP for customers, rentals, inventory, invoices, appointments, and AI assist.</p></div>
    </div>
</section>
@endsection