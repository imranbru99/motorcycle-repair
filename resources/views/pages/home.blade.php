@extends('layouts.app')

@section('title', 'Throttlebench Moto')
@section('meta_description', 'Austin motorcycle repair for street and adventure bikes — diagnostics, tires, valve services, and ERP-tracked parts from drop-off to ride-out.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Throttlebench<br>Moto</h1>
        <p>Austin motorcycle repair for street and adventure bikes — diagnostics, tires, valve services, and ERP-tracked parts from drop-off to ride-out.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a shop slot</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View moto services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Throttlebench handles diagnostics, scheduled maintenance, tire & wheel work, brake service, valve adjustments, and performance installs for Central Texas riders.</p>
        <div class="grid-3">
            @foreach([
                ['moto-diagnostics','Diagnostics','Written findings before parts orders.','https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1600&q=80'],
                ['tire-wheel-service','Tire & Wheel','Mount and balance with wear notes.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['scheduled-maintenance','Scheduled Maintenance','OEM-interval services tracked in ERP.','https://images.unsplash.com/photo-1449426468159-d96dbf08f19f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin rides Throttlebench</h2>
        <p class="lede">A bench that writes findings before wrenching — and keeps tire, chain, and valve jobs on one work order.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Diagnostics first</h3>
                <p>Fault notes and road-test results before parts are ordered.</p>
            </div>
            <div class="panel">
                <h3>Adventure-ready intervals</h3>
                <p>Valve, fluid, and tire work timed for real Texas miles.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bays</h3>
                <p>Parts, labor, and pickup windows share one job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Throttlebench ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open WOs</div>
                    <div class="metric"><strong>$38k</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Tire SKUs</div>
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
