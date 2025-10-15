<section class="page-section @if(!$section->background_image) @endif" 
    id="{{ $section->slug }}"
    @if($section->background_image)
        style="background-image: url('{{ asset('storage/private/'.$section->background_image) }}'); 
               background-size: cover; 
               background-position: center;"
    @endif
>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading text-uppercase">{{ $section->title }}</h2>
            <h3 class="section-subheading text-muted">{{ $section->description }}</h3>
        </div>

        <ul class="timeline">
            
            @foreach($trayectories as $trayectory)
                <li @if($trayectory->inverted) class="timeline-inverted" @endif>
                    <div class="timeline-image">
                        @if($trayectory->image)
                            <img class="rounded-circle img-fluid object-fit-cover" 
                                 style="width: 100%; height: 100%; object-position: center;" 
                                 src="{{ asset('storage/private/'.$trayectory->image) }}" 
                                 alt="{{ $trayectory->title }}" />
                        @endif
                    </div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>{{ $trayectory->year }}</h4>
                            <h4 class="subheading">{{ $trayectory->title }}</h4>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">{{ $trayectory->description }}</p>
                        </div>
                    </div>
                </li>
            @endforeach

            {{-- Último elemento fijo --}}
            <li class="timeline-inverted">
                <div class="timeline-image">
                    <h4>
                        Se parte
                        <br />
                        De Nuestra
                        <br />
                        Historia!
                    </h4>
                </div>
            </li>
        </ul>
    </div>
</section>