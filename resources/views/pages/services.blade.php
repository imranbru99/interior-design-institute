@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Interiocrest offers Interior Design Skills Diagnostic, Spatial Planning Coaching, Material Palette Literacy Block, Montenapoleone Studio Lab, Interior Design Cohort, and Principal Designer Progress Review across Milan, Brera, Navigli, Porta Nuova & Lombardy.</p>
        <div class="grid-3">
            @foreach([
                ['interior-design-skills-diagnostic','Interior Design Skills Diagnostic','https://images.unsplash.com/photo-1618221197406-362c718204b6?auto=format&fit=crop&w=1600&q=80'],
                ['spatial-planning-coaching','Spatial Planning Coaching','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
                ['material-palette-literacy-block','Material Palette Literacy Block','https://images.unsplash.com/photo-1615877275205-3573ed3f2712?auto=format&fit=crop&w=1600&q=80'],
                ['montenapoleone-studio-lab','Montenapoleone Studio Lab','https://images.unsplash.com/photo-1616486339434-48a655d3f0de?auto=format&fit=crop&w=1600&q=80'],
                ['interior-design-cohort','Interior Design Cohort','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
                ['principal-designer-progress-review','Principal Designer Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
