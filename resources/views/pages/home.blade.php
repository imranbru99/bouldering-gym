@extends('layouts.app')

@section('title', 'Cruxnest Bouldering')
@section('meta_description', 'Portland bouldering with dense problem sets, board sessions, and community nights — crash pads and hold inventory tracked so resets stay on schedule.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cruxnest<br>Bouldering</h1>
        <p>Portland bouldering with dense problem sets, board sessions, and community nights — crash pads and hold inventory tracked so resets stay on schedule.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a day pass</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See training options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cruxnest offers day passes, memberships, board training blocks, youth clinics, community nights, and shoe rentals across Portland and the inner Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['day-pass','Day Pass','Circuits with orientation.','https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1600&q=80'],
                ['board-training-block','Board Training Block','Timed capacity sessions.','https://images.unsplash.com/photo-1522163182402-834f871fd8bf?auto=format&fit=crop&w=1600&q=80'],
                ['youth-clinic','Youth Clinic','Coached progression nights.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland climbs at Cruxnest</h2>
        <p class="lede">Setters who publish circuit themes and pad rotations before rainy-week rush hours.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Dense problem sets</h3>
                <p>Circuits rotate on a published calendar, not a surprise.</p>
            </div>
            <div class="panel">
                <h3>Board session blocks</h3>
                <p>Moonboard-style hours are capacity-limited.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Passes, chalk retail, and invoices live together.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cruxnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>185</strong> Active members</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>68</strong> Problems live</div>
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
