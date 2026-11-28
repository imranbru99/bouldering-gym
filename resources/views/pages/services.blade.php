@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cruxnest offers day passes, memberships, board training blocks, youth clinics, community nights, and shoe rentals across Portland and the inner Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['day-pass','Day Pass','https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1600&q=80'],
                ['membership','Membership','https://images.unsplash.com/photo-1522163182402-834f871fd8bf?auto=format&fit=crop&w=1600&q=80'],
                ['board-training-block','Board Training Block','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['youth-clinic','Youth Clinic','https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80'],
                ['community-night','Community Night','https://images.unsplash.com/photo-1544197150-b99a580bb7a4?auto=format&fit=crop&w=1600&q=80'],
                ['shoe-rental','Shoe Rental','https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=1600&q=80'],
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
