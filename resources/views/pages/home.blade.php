@extends('layouts.app')

@section('title', 'Twistmeadow Balloon Studio')
@section('meta_description', 'Arches, garlands, and sculpted characters with color decks Chicago hosts can approve once — helium, latex, and install hours tracked so weekend launches stay on schedule.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Twistmeadow<br>Balloon Studio</h1>
        <p>Arches, garlands, and sculpted characters with color decks Chicago hosts can approve once — helium, latex, and install hours tracked so weekend launches stay on schedule.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a balloon install</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See install styles</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Twistmeadow designs balloon arches, organic garlands, columns, sculpted characters, brand color decks, and on-site installs across Chicago and the North Shore.</p>
        <div class="grid-3">
            @foreach([
                ['balloon-arch','Balloon Arch','Door and stage spans with wind notes.','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['organic-garland','Organic Garland','Tables, mantels, and photo walls.','https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1600&q=80'],
                ['sculpted-character','Sculpted Character','Twists and mascots for photo ops.','https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago books Twistmeadow</h2>
        <p class="lede">Artists who publish color decks and install windows before trucks leave Lincoln Park.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Color-deck approvals</h3>
                <p>Palette boards lock before inflate day so venue lighting does not surprise anyone.</p>
            </div>
            <div class="panel">
                <h3>Helium & latex counts</h3>
                <p>Tank and bag inventory sit on the job before the crew rolls.</p>
            </div>
            <div class="panel">
                <h3>ERP-run installs</h3>
                <p>Quotes, deposits, and strike times live next to the design brief.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Twistmeadow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Weekend installs</div>
                    <div class="metric"><strong>$72k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Tank sets</div>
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
