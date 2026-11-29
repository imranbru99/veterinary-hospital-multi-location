@extends('layouts.app')

@section('title', 'Northgrove Veterinary Hospitals')
@section('meta_description', 'Twin Cities multi-location veterinary care — wellness, surgery, and urgent triage with shared charts so your pet\'s record follows every campus visit.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northgrove<br>Veterinary Hospitals</h1>
        <p>Twin Cities multi-location veterinary care — wellness, surgery, and urgent triage with shared charts so your pet\'s record follows every campus visit.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a vet visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View hospital services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northgrove provides wellness exams, surgery, dental care, urgent triage, chronic disease management, and multi-location referral coordination across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['wellness-exam','Wellness Exam','Shared charts across Twin Cities campuses.','https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1600&q=80'],
                ['soft-tissue-surgery','Soft Tissue Surgery','OR boards with recovery campus notes.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['urgent-triage','Urgent Triage','Same-day acuity across open locations.','https://images.unsplash.com/photo-1576201836106-db1758fd1c97?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities chooses Northgrove</h2>
        <p class="lede">A hospital group that treats location transfers, surgery boards, and pharmacy stock as one system — not siloed paper charts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shared charts across campuses</h3>
                <p>Wellness and surgery notes follow the patient ID.</p>
            </div>
            <div class="panel">
                <h3>Surgery + urgent triage boards</h3>
                <p>OR slots and triage acuity live on one ops board.</p>
            </div>
            <div class="panel">
                <h3>ERP-run multi-site inventory</h3>
                <p>Meds, invoices, and appointments sync across locations.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Patients today</div>
                    <div class="metric"><strong>$185k</strong> Pipeline</div>
                    <div class="metric"><strong>3</strong> Campuses open</div>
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
