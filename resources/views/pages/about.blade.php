@extends('layouts.app')
@section('title', 'About ClearBreeze')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Airflow with discipline</h2>
            <p class="lede">ClearBreeze Ductworks is a Charlotte SME focused on residential and commercial HVAC duct cleaning, camera inspections, sanitizing fogging, and register care. We grew out of crews who refused to “spray and claim clean” — every job gets agitation, negative pressure, and photo proof.</p>
            <p class="lede">Field teams clean trunk lines and returns. The office runs dispatch, inventory, and invoicing in a unified ERP so homeowners, property managers, and facilities leads get honest timelines and clean paperwork.</p>
            <p class="lede">{{ config('brand.address') }}</p>
        </div>
        <div>
            <img src="{{ config('brand.images.about') }}" alt="HVAC technician inspecting airflow equipment" style="width:100%;height:360px;object-fit:cover;">
        </div>
    </div>
</section>
@endsection
