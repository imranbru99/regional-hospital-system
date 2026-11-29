@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakspan operates emergency intake coordination, elective surgery pathways, specialty clinics, maternal care, outpatient diagnostics, and community referral desks across Central Ohio campuses.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-intake-coord','Emergency Intake Coord','https://images.unsplash.com/photo-1586773860418-d37222d8acce?auto=format&fit=crop&w=1600&q=80'],
                ['elective-surgery-pathway','Elective Surgery Pathway','https://images.unsplash.com/photo-1551076805-e1869033fa41?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-clinic-visit','Specialty Clinic Visit','https://images.unsplash.com/photo-1519494141951-1eabe3c7c0f3?auto=format&fit=crop&w=1600&q=80'],
                ['maternal-care-pathway','Maternal Care Pathway','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['outpatient-diagnostics','Outpatient Diagnostics','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80'],
                ['community-referral-desk','Community Referral Desk','https://images.unsplash.com/photo-1587351021759-3e8481db3dce?auto=format&fit=crop&w=1600&q=80'],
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
