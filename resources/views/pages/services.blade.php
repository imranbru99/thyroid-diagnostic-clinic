@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Isthmus runs thyroid ultrasound, lymph-node mapping, FNA prep pathways, TSH/free-T4 panels, nodule surveillance boards, and endocrinologist result reviews across Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['thyroid-ultrasound','Thyroid Ultrasound','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['lymph-node-mapping','Lymph-Node Mapping','https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1600&q=80'],
                ['fna-prep-pathway','FNA Prep Pathway','https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=1600&q=80'],
                ['tsh-free-t4-panel','TSH / Free-T4 Panel','https://images.unsplash.com/photo-1631049035182-249067d7618e?auto=format&fit=crop&w=1600&q=80'],
                ['nodule-surveillance-board','Nodule Surveillance Board','https://images.unsplash.com/photo-1638202993929-652e3e6e8e8e?auto=format&fit=crop&w=1600&q=80'],
                ['endocrinology-result-review','Endocrinology Result Review','https://images.unsplash.com/photo-1559757148-5c350daa9392?auto=format&fit=crop&w=1600&q=80'],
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
