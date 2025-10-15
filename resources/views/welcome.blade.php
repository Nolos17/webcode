@extends('layouts.template')

@php
$socialIcons = [
    'twitter' => 'fa-twitter',
    'facebook' => 'fa-facebook-f',
    'linkedin' => 'fa-linkedin-in',
    'instagram' => 'fa-instagram',
];
$socialUrls = [
    'twitter' => fn($user) => $user ? "https://twitter.com/$user" : '#',
    'facebook' => fn($user) => $user ? "https://facebook.com/$user" : '#',
    'linkedin' => fn($user) => $user ? "https://linkedin.com/in/$user" : '#',
    'instagram' => fn($user) => $user ? "https://instagram.com/$user" : '#',
];
@endphp

@section('sections')
@foreach ($sections as $section)
    <li class="nav-item"><a class="nav-link" href="#{{ $section->slug }}">{{ $section->menu_label }}</a></li>
                       
@endforeach

@endsection
@section('headers')

<header class="masthead" 
    @if($header?->image)
        style="background: url('{{ asset('storage/private/'.$header->image) }}') no-repeat center center; background-size: cover;"
    @endif
>    <div class="container">
        <div class="masthead-subheading">{{ $header->subtitulo }}</div>
        <div class="masthead-heading text-uppercase">{{ $header->titulo }}</div>
        <a class="btn btn-primary btn-xl text-uppercase" href="#services">{{ $header->button_text }}</a>
    </div>
</header>

@endsection

    

@section('footer')
<footer class="footer py-4" style="background-color: #1c1c1c; color: #f1f1f1;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 text-lg-start">
                © {{ $settings->copyright ?? date('Y') }}
            </div>

            <div class="col-lg-4 my-3 my-lg-0 text-center">
                @foreach($socialIcons as $social => $iconClass)
                    @php $user = $settings->$social ?? null; @endphp
                    <a class="btn btn-outline-light btn-social mx-2" 
                       href="{{ $socialUrls[$social]($user) }}" 
                       target="_blank"
                       aria-label="{{ ucfirst($social) }}">
                        <i class="fab {{ $iconClass }}"></i>
                    </a>
                @endforeach
            </div>

            <div class="col-lg-4 text-lg-end">
                <a class="text-light text-decoration-none me-3" href="#">Privacy Policy</a>
                <a class="text-light text-decoration-none" href="#">Terms of Use</a>
            </div>
        </div>
    </div>
</footer>
@endsection
