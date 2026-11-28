@extends('layouts.app')
@section('title', 'Air Duct Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">ClearBreeze handles residential duct cleaning, commercial HVAC programs, dryer-vent add-ons, antimicrobial fogging, camera inspections, and register cleaning across Charlotte, NC.</p>
        <div class="grid-3">
            @foreach([
                ['residential-duct-cleaning','Residential Duct Cleaning', config('brand.images.residential')],
                ['commercial-hvac-duct-cleaning','Commercial HVAC Duct Cleaning', config('brand.images.commercial')],
                ['dryer-vent-addon','Dryer Vent Add-On', config('brand.images.dryer_vent')],
                ['sanitizing-antimicrobial-fogging','Sanitizing / Antimicrobial Fogging', config('brand.images.sanitizing')],
                ['camera-duct-inspection','Camera Duct Inspection', config('brand.images.camera')],
                ['register-return-cleaning','Register & Return Cleaning', config('brand.images.registers')],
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
