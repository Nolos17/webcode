@php
    // $teamMembers debe venir desde el controlador
@endphp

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

        <div class="row">
            @foreach ($teamMembers as $member)
                <div class="col-lg-4 mb-4">
                    <div class="team-member text-center">
                        <img class="mx-auto rounded-circle" src="{{ asset('storage/private/'.$member->image) }}" alt="{{ $member->name }}" />
                        <h4>{{ $member->name }}</h4>
                        <p class="text-muted">{{ $member->role }}</p>

                        @if(!empty($member->twitter_url))
                            <a class="btn btn-dark btn-social mx-2" href="{{ $member->twitter_url }}" aria-label="{{ $member->name }} Twitter"><i class="fab fa-twitter"></i></a>
                        @endif
                        @if(!empty($member->facebook_url))
                            <a class="btn btn-dark btn-social mx-2" href="{{ $member->facebook_url }}" aria-label="{{ $member->name }} Facebook"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if(!empty($member->linkedin_url))
                            <a class="btn btn-dark btn-social mx-2" href="{{ $member->linkedin_url }}" aria-label="{{ $member->name }} LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mt-4">
            <div class="col-lg-8 mx-auto text-center">
                <p class="large text-muted">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aut eaque, laboriosam veritatis, quos non quis ad perspiciatis, totam corporis ea, alias ut unde.</p>
            </div>
        </div>
    </div>
</section>
