@extends('layouts.app')

@section('title', config('brand.name'))
@section('meta_description', 'Air duct cleaning in Charlotte, NC — residential & commercial HVAC ducts, camera inspections, sanitizing fogging, and register cleaning by ClearBreeze Ductworks.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>ClearBreeze<br>Ductworks</h1>
        <p>Residential and commercial HVAC duct cleaning that restores airflow for Charlotte homes and workplaces — camera-verified, not guesswork.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a clean</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View duct services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Duct cleaning services</h2>
        <p class="lede">Purpose-built airflow restoration for homes, offices, and light commercial spaces — agitation, negative pressure, and documented results.</p>
        <div class="grid-3">
            @foreach([
                ['residential-duct-cleaning','Residential Duct Cleaning','Whole-home supply and return cleaning that pulls dust and debris from trunk lines.', config('brand.images.residential')],
                ['commercial-hvac-duct-cleaning','Commercial HVAC Ducts','After-hours programs for offices, retail, and clinics across Charlotte.', config('brand.images.commercial')],
                ['camera-duct-inspection','Camera Inspection','Video of trunk lines before and after so you see the contamination leave.', config('brand.images.camera')],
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
        <h2>Why ClearBreeze</h2>
        <p class="lede">Charlotte crews who treat camera proof and airflow balance as seriously as the vacuum — because clean ducts should feel different in every room.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Camera-first scopes</h3>
                <p>See trunk and branch conditions before you approve a clean — then get matching after stills in your completion packet.</p>
            </div>
            <div class="panel">
                <h3>Negative-pressure cleans</h3>
                <p>We seal registers, agitate runs, and pull debris into HEPA-equipped collectors so dust does not settle back into living space.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Jobs, inventory, invoices, and appointments live in one ops stack so homeowners and facilities managers get clear status.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the ClearBreeze ERP used to schedule crews, track negative-air machines, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Active duct jobs</div>
                    <div class="metric"><strong>$86k</strong> Pipeline</div>
                    <div class="metric"><strong>7</strong> Machines out</div>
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
                    <li>Duct jobs & scheduling</li>
                    <li>Negative-air inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the field</h2>
        <p class="lede">Guides for Charlotte homeowners and property managers on HVAC airflow and duct care.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
