<section class="page-section @if(!$section->background_image) @endif" 
    id="{{ $section->slug }}"
    @if($section->background_image)
        style="background-image: url('{{ asset('storage/private/'.$section->background_image) }}'); 
               background-size: cover; background-position: center;"
    @endif
>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading text-uppercase">{{ $section->title }}</h2>
            <h3 class="section-subheading text-muted">{{ $section->description }}</h3>
        </div>

        <div class="row">
            @foreach($proyectos as $proyecto)
                <div class="col-lg-4 col-sm-6 mb-4 d-flex">
                    <div class="portfolio-item card shadow-sm w-100 position-relative">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal{{ $proyecto->id }}">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img class="img-fluid" src="{{ asset('storage/private/'.$proyecto->image) }}" alt="{{ $proyecto->nombre }}" />
                        </a>
                        <div class="portfolio-caption p-3">
                            <div class="portfolio-caption-heading">{{ $proyecto->nombre }}</div>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="portfolioModal{{ $proyecto->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4 glass-modal">
                            
                            <div class="modal-header border-0 justify-content-center text-center position-relative">
                                <h3 class="section-heading">{{ $proyecto->nombre }}</h3>
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            
                            <div class="modal-body text-center p-4">
                                <img src="{{ asset('storage/private/'.$proyecto->image) }}" alt="{{ $proyecto->nombre }}" class="img-fluid mb-3 rounded">
                                <p class="text-muted">{{ $proyecto->descripcion }}</p>
                                @if($proyecto->url)
                                    <a href="{{ $proyecto->url }}" target="_blank" class="btn btn-primary mt-3">
                                        Ir al sitio
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
/* Portfolio Items */
.portfolio-item { display:flex; flex-direction:column; justify-content:space-between; height:100%; position:relative; }
.portfolio-item img { height: 250px; width:100%; object-fit:cover; border-radius:8px; transition: transform 0.3s; }
.portfolio-item:hover img { transform: scale(1.05); }
.portfolio-caption { text-align:center; margin-top:10px; }
.portfolio-caption-heading { font-size:1.1rem; font-weight:600; }
.portfolio-hover { position:absolute; top:0; left:0; width:100%; height:100%; display:flex; justify-content:center; align-items:center; opacity:0; transition:.3s; background: rgba(0,0,0,0.4); border-radius:8px; }
.portfolio-item:hover .portfolio-hover { opacity:1; }
.portfolio-hover-content { color:#fff; font-size:2rem; }

/* Modal Glass Effect */
.glass-modal {
    background: rgba(173, 216, 230, 0.35);
    backdrop-filter: blur(10px);
    color: #000;
}

/* Botón cerrar visible sobre fondo */
.btn-close-white {
    filter: brightness(0) invert(1);
}

/* Modal image */
.modal-body img {
    max-height: 400px;
    object-fit: cover;
    border-radius: 8px;
}
</style>
