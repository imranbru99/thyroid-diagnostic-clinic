@extends('layouts.app')

@section('title', 'Isthmus Thyroid Diagnostics')
@section('meta_description', 'Columbus thyroid ultrasound, FNA prep, and endocrine lab panels with clear nodule boards — so every diagnostic file has an honest next step.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Isthmus<br>Thyroid Diagnostics</h1>
        <p>Columbus thyroid ultrasound, FNA prep, and endocrine lab panels with clear nodule boards — so every diagnostic file has an honest next step.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a thyroid workup</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse diagnostic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Isthmus runs thyroid ultrasound, lymph-node mapping, FNA prep pathways, TSH/free-T4 panels, nodule surveillance boards, and endocrinologist result reviews across Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['thyroid-ultrasound','Thyroid Ultrasound','Nodule mapping with TI-RADS boards.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['fna-prep-pathway','FNA Prep Pathway','Consent and kit prep before aspiration.','https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1600&q=80'],
                ['tsh-free-t4-panel','TSH / Free-T4 Panel','Endocrine lab panels with result windows.','https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio refers to Isthmus</h2>
        <p class="lede">A thyroid diagnostic clinic that treats ultrasound, FNA prep, and lab panels as one board — not three disconnected phone trees.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Nodule boards that stick</h3>
                <p>Ultrasound maps live on the study job.</p>
            </div>
            <div class="panel">
                <h3>FNA prep tracked</h3>
                <p>Consent and kit ETAs share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run thyroid ops</h3>
                <p>Referrals, labs, invoices, and reads stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Isthmus ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>29</strong> Thyroid US this week</div>
                    <div class="metric"><strong>$84k</strong> Pipeline</div>
                    <div class="metric"><strong>8</strong> FNA preps</div>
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
