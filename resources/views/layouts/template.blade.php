
@php
    // Por seguridad, cargamos los settings en variables locales con defaults
    $siteName = $settings->site_name ?? 'Web Genérica';
    $siteWeb = $settings->site_web ?? url('/');
    $locale = $settings->locale ?? 'es';
    $metaTitle = $settings->meta_title ?? $siteName;
    $metaDescription = $settings->meta_description ?? '';
    $metaKeywords = $settings->meta_keywords ?? '';
    $favicon = $settings->favicon ? asset('storage/private/'.$settings->favicon) : null;
    $logo = $settings->logo ? asset('storage/private/'.$settings->logo) : null;
    $bgPage = $settings->background_page ? asset('storage/private/'.$settings->background_page) : null;
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="{{ $metaDescription }}" />
    <meta name="author" content="{{ $siteName }}" />
    <meta name="keywords" content="{{ $metaKeywords }}" />
    <title>{{ $metaTitle }}</title>

    @if($favicon)
        <link rel="icon" type="image/x-icon" href="{{ $favicon }}" />
    @endif

    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.7.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" />

    <!-- Bootstrap + Custom Styles -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

    <!-- Scripts en head -->
    {!! $settings->custom_head_script ?? '' !!}

    <style>
        body {
            @if($bgPage)
                background-image: url('{{ $bgPage }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            @endif
        }
        .page-section.bg-transparent {
            background: transparent !important;
        }
        /* Colores principales */
        :root {
            --primary-color: {{ $settings->primary_color ?? '#0d6efd' }};
            --secondary-color: {{ $settings->secondary_color ?? '#6c757d' }};
        }
    </style>
</head>
<body id="page-top">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ $siteWeb }}">
                @if($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" />
                @else
                    {{ $siteName }}
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu <i class="fas fa-bars ms-1"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                    @foreach ($sections as $section)
                        @if($section->show_in_navbar && $section->enabled)
                            <li class="nav-item">
                                <a class="nav-link" href="#{{ $section->slug }}">
                                    {{ $section->menu_label ?? $section->title }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header dinámico -->
    @yield('headers')

    <!-- Secciones dinámicas -->
    @foreach ($sections->where('enabled', true)->sortBy('order') as $section)
        @php
            $sectionStyle = $section->background_image
                ? "background-image: url('".asset('storage/private/'.$section->background_image)."'); background-size: cover; background-position: center;"
                : "";
        @endphp

        @if(view()->exists('sections.' . $section->slug))
            @include('sections.' . $section->slug, ['section' => $section, 'sectionStyle' => $sectionStyle])
        @else
            <section id="{{ $section->slug }}" 
                     class="page-section {{ $section->background_image ? '' : 'bg-transparent' }}"
                     style="{{ $sectionStyle }}">
                <div class="container text-center">
                    <h2 class="section-heading text-uppercase">{{ $section->title }}</h2>
                    <h3 class="section-subheading text-muted">{{ $section->description }}</h3>
                    @yield($section->slug)
                </div>
            </section>
        @endif
    @endforeach

    <!-- Footer dinámico -->
     @yield('footer')




    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>

    <!-- Scripts en body -->
    {!! $settings->custom_body_script ?? '' !!}
</body>
</html>
