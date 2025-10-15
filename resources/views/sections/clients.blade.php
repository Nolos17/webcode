@if($section->enabled)
<section class="page-section @if(!$section->background_image) @endif" 
    id="{{ $section->slug }}"
    @if($section->background_image)
        style="background-image: url('{{ asset('storage/private/'.$section->background_image) }}'); 
               background-size: cover; 
               background-position: center;"
    @endif
>
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase">{{ $section->title }}</h2>
            <h3 class="section-subheading text-muted">{{ $section->description }}</h3>
        </div>

        <div class="py-5 client-slider">
        <div class="container">
            <div class="client-track">
                @foreach($clients as $client)
                <div class="client-item">
                    <img src="{{$client->name}}" alt="{{ $client->slug }}" />
                </div>
                @endforeach
                {{-- Repetimos para animación infinita --}}
                                @foreach($clients as $client)
                <div class="client-item">
                    <img src="{{$client->name}}" alt="{{ $client->slug }}" />
                </div>
                @endforeach
                         </div>
            </div>
        </div>
        </div>
    </div>
</section>
@endif
