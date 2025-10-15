<section class="page-section" id="{{ $section->slug }}"
    @if($section->background_image)
        style="background-image: url('{{ asset('storage/private/'.$section->background_image) }}'); background-size: cover; background-position: center;"
    @endif
>
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading text-uppercase">{{ $section->title }}</h2>
            <h3 class="section-subheading text-muted">{{ $section->description }}</h3>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($services as $service)
                <div class="col d-flex align-items-stretch">
                    <div class="card border-0 shadow-sm text-center p-4 w-100 h-100 transition-all"
                         style="transition: all 0.3s ease; cursor: pointer; border-top: 3px solid transparent;"
                         onmouseover="this.style.transform='translateY(-6px)'; 
                                      this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)';
                                      this.style.borderTop='3px solid #0d6efd';
                                      const icon = this.querySelector('.service-icon');
                                      icon.style.transform='rotate(10deg) scale(1.1)';
                                      icon.style.color='#0a58ca';"
                         onmouseout="this.style.transform='translateY(0)'; 
                                     this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)';
                                     this.style.borderTop='3px solid transparent';
                                     const icon = this.querySelector('.service-icon');
                                     icon.style.transform='rotate(0deg) scale(1)';
                                     icon.style.color='';">
                        
                        <div class="mb-4">
                            <span class="fa-stack fa-4x">
                                <i class="fas fa-circle fa-stack-2x text-light"></i>
                                <i class="{{ $service->icon }} fa-stack-1x text-primary service-icon"
                                   style="transition: all 0.4s ease;"></i>
                            </span>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title fw-bold text-uppercase mb-3">
                                {{ $service->title }}
                            </h5>
                            <p class="card-text text-muted">{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
