@extends('layouts.app')

@section('title', 'Oakspan Regional Health')
@section('meta_description', 'Columbus regional hospital campuses with bed boards, referral windows, and service-line inventory — so every admission file is ready before day of care.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oakspan<br>Regional Health</h1>
        <p>Columbus regional hospital campuses with bed boards, referral windows, and service-line inventory — so every admission file is ready before day of care.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Find a campus service</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse care pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakspan operates emergency intake coordination, elective surgery pathways, specialty clinics, maternal care, outpatient diagnostics, and community referral desks across Central Ohio campuses.</p>
        <div class="grid-3">
            @foreach([
                ['elective-surgery-pathway','Elective Surgery Pathway','OR slots with clear status.','https://images.unsplash.com/photo-1586773860418-d37222d8acce?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-clinic-visit','Specialty Clinic Visit','Campus boards that stick.','https://images.unsplash.com/photo-1551076805-e1869033fa41?auto=format&fit=crop&w=1600&q=80'],
                ['community-referral-desk','Community Referral Desk','Referrals with document tracking.','https://images.unsplash.com/photo-1519494141951-1eabe3c7c0f3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio trusts Oakspan</h2>
        <p class="lede">A regional hospital system that treats beds, referrals, and supply kits as one ops board — not campus silos.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Bed boards you can follow</h3>
                <p>Capacity status lives on the admission job.</p>
            </div>
            <div class="panel">
                <h3>Service kits on inventory</h3>
                <p>Supply SKUs decrement across campuses.</p>
            </div>
            <div class="panel">
                <h3>ERP-run specialty lines</h3>
                <p>Electives, invoices, and referrals share one system.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oakspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>3</strong> Campuses</div>
                    <div class="metric"><strong>$1.2M</strong> Weekly ops</div>
                    <div class="metric"><strong>92%</strong> Bed occupancy</div>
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
