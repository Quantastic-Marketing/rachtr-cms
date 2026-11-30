

    <style>
        .case-studies-item video {
            width: 100%;
            display: block;
        }

        .small-video1 {
            height: 360px !important;
            width: 480px !important;
            border-radius:11px !important;
        }

        .contractor-video {
             width: 100%;
            max-width: 280px;      /* Smaller width */
            aspect-ratio: 9 / 16;  /* Portrait ratio */
            object-fit: contain;   /* Prevent cutting */
            border-radius: 12px;
            display: block;
            margin: 0 auto;
            background: #000;
        }
                /* Smaller controls */
        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
        }

        /* Better mobile responsiveness */
        @media (max-width: 768px) {
            .contractor-video {
                max-width: 100%;
                height: 180px;
            }
        }

        .samvad-video {
            width: 100%;
            max-width: 280px;      /* Smaller width */
            aspect-ratio: 9 / 16;  /* Portrait ratio */
            object-fit: contain;   /* Prevent cutting */
            border-radius: 12px;
            display: block;
            margin: 0 auto;
            background: #000;
        }

        /* Smaller navigation arrows */
        #samvadVideoSlider .carousel-control-prev,
        #samvadVideoSlider .carousel-control-next {
            width: 8%;
        }

        /* Better mobile responsiveness */
        @media (max-width: 768px) {
            .samvad-video {
                max-width: 220px;
            }
        }

    </style>
    <div class="wrapper"> 
        @php 
            $pageContent = $page->content ?? [];
            $banner = $pageContent['banner'] ?? [];
            $solutions = $pageContent['solutions'] ?? [];
            $industries = $pageContent['industries'] ?? [];
            $application = $pageContent['application'] ?? [];
            $collaboration = $pageContent['collaboration'] ?? [];
        @endphp


       <section class="contact-contract contact-banner banner">
        <div class="row g-0">
        <div class="col-lg-12">  
            <div class="banner-section">
                <div class="image-wrapper">
                    <img src="{{ !empty($banner['banner_desktop'])  ? asset('storage/' . $banner['banner_desktop']) : asset('images/contractual_bg.webp') }}" alt="{{ $banner['banner_alt'] ?? 'Contractor center' }}" class="d-none d-md-block">
                    <img src="{{ !empty($banner['banner_mobile'] ) ? asset('storage/' . $banner['banner_mobile']) : asset('images/loor_mob_bg.webp') }}" alt="{{ $banner['banner_alt'] ?? 'Contractor center' }}" class=" d-block d-md-none">
                </div>
                <div class="heading-holder">
                    <h1 class="fw-bold">{!! $banner['banner_heading'] ?? 'CONTRACTOR CENTER' !!}</h1>
                    <p>{!! $banner['banner_desc'] ?? 'Welcome to the RachTR Contractor Center, a dedicated hub designed to support contractors and builders in executing exceptional construction projects.' !!}</p>
                </div>
            </div>
          </div>
         
        </div>
       </section>
        <!-- This is a banner close -->
        <section class="contract-innvo innovation-solutions py-3 py-sm-5">
            <div class="container">
                <div class="row align-items-center">
                        <div class="col-md-10">
                            <div class="row d-flex flex-row-reverse">
                                <div class="col-lg-6 order-2 order-md-1 py-3">
                                    <div class="image-container">
                                        <!-- <div class="background-box"></div> -->
                                        <img src="{{ !empty($solutions['innovative_image']) ? asset('storage/' . $solutions['innovative_image']) : asset('images/contract_innovation.webp') }}"  alt="{{ $solutions['innovative_image_alt'] ?? 'PU Flooring' }}">
                                        <!-- <div class="overlay-box"></div> -->
                                    </div>
                                </div>
                                <div class="col-lg-6 px-4 order-1 order-md-2 py-md-5">
                                    <div class="heading-holder pb-2 pb-md-4">
                                        <h2 class="fw-bold">{{ $solutions['innovative_heading'] ?? 'Innovative Solutions for Contractors' }}</h2>
                                    </div>
                                        {!! $solutions['innovative_description'] ?? '<p>At RachTR, we understand the unique challenges and demands faced by contractors.</p><p><strong>Our Contractor Center</strong> offers a <strong>range of resources</strong> and <strong>expertise</strong> to help you achieve outstanding results with our advanced industrial solutions and products.</p><p>Our extensive portfolio of products includes advanced industrial flooring, construction chemicals, and surface care solutions tailored to meet the highest standards of quality, durability, and efficiency.</p>' !!}
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </section>

        <!-- This is a section-7 open -->
        <section class="architect-center comprnsive_solution py-5 mb-5">
            <div class="container">

                <div class="row g-0">
                    <div class="cmp_solutn_heding ps-3 col-md-12 py-5">
                        <h2 class="ps-3 fw-bold">Contractor se Seekho</h2>
                    </div>
                </div>

                <div id="contractorVideoSlider"
                    class="carousel slide"
                    data-bs-ride="carousel"
                    data-bs-interval="5000">

                    <div class="carousel-inner">

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="row g-4 justify-content-center">

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/Rach tr Brief 2.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/Rach tr Brief 2.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/RachTR EG 150-min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/RachTR EG 150-min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/For_a_stronger_min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/For_a_stronger_min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>
                                <!-- video 4 -->
                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <!-- <source src="{{ asset('videos/For_a_stronger_min.webm') }}" type="video/webm"> -->
                                        <source src="{{ asset('videos/contractor_se_seekho_new1.mp4') }}" type="video/mp4">
                                    </video>
                                </div>
                                <!-- video 5 -->
                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <!-- <source src="{{ asset('videos/For_a_stronger_min.webm') }}" type="video/webm"> -->
                                        <source src="{{ asset('videos/contractor_se_seekho_new2.mp4') }}" type="video/mp4">
                                    </video>
                                </div>
                                <!-- video 6 -->
                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <!-- <source src="{{ asset('videos/For_a_stronger_min.webm') }}" type="video/webm"> -->
                                        <source src="{{ asset('videos/contractor_se_seekho_new3.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <!-- video 7 -->
                                <!-- <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        
                                        <source src="{{ asset('videos/contractor_se_seekho_new4.mp4') }}" type="video/mp4">
                                    </video>
                                </div> -->



                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <!-- <div class="carousel-item">
                            <div class="row justify-content-center">

                                <div class="col-lg-6 col-md-6 col-12 text-center">
                                    <video class="contractor-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/RachTR EG 150-min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/RachTR EG 150-min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                            </div>
                        </div> -->

                    </div>

                    <!-- Previous Button -->
                    <!-- <button class="carousel-control-prev"
                        type="button"
                        data-bs-target="#contractorVideoSlider"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button> -->

                    <!-- Next Button -->
                    <!-- <button class="carousel-control-next"
                        type="button"
                        data-bs-target="#contractorVideoSlider"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button> -->

                    <!-- Indicators -->
                    <!-- <div class="carousel-indicators position-relative mt-4">
                        <button type="button"
                            data-bs-target="#contractorVideoSlider"
                            data-bs-slide-to="0"
                            class="active"></button>

                        <button type="button"
                            data-bs-target="#contractorVideoSlider"
                            data-bs-slide-to="1"></button>

                        <button type="button"
                            data-bs-target="#contractorVideoSlider"
                            data-bs-slide-to="2"></button>
                    </div> -->

                </div>

            </div>
        </section>
        <!-- This is a section-7 close -->



        <!-- This is a section-8 open -->
        <section class="architect-center comprnsive_solution py-5 mb-5">
            <div class="container">

                <div class="row g-0">
                    <div class="cmp_solutn_heding ps-3 col-md-12 py-5">
                        <h2 class="ps-3 fw-bold">Samvad Mazbooti Ka</h2>
                    </div>
                </div>

                <div id="samvadVideoSlider"
                    class="carousel slide"
                    data-bs-ride="carousel"
                    data-bs-interval="5000">

                    <div class="carousel-inner">

                        <!-- ================= SLIDE 1 ================= -->
                        <div class="carousel-item active">
                            <div class="row g-4 justify-content-center">

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="samvad-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/Rach tr Brief.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/Rach tr Brief.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="samvad-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/Rach tr construction challenges-min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/Rach tr construction challenges-min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="samvad-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/पत्थर_को_पीलेपन_से_बचाना_min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/पत्थर_को_पीलेपन_से_बचाना_min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                            </div>
                        </div>

                        <!-- ================= SLIDE 2 ================= -->
                        <!-- <div class="carousel-item">
                            <div class="row g-4 justify-content-center">

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="samvad-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/Rach tr Brief.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/Rach tr Brief.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="samvad-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/Rach tr construction challenges-min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/Rach tr construction challenges-min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="col-lg-4 col-md-4 col-12 text-center">
                                    <video class="samvad-video"
                                        preload="none"
                                        loop
                                        autoplay
                                        playsinline
                                        muted>
                                        <source src="{{ asset('videos/पत्थर_को_पीलेपन_से_बचाना_min.webm') }}" type="video/webm">
                                        <source src="{{ asset('videos/पत्थर_को_पीलेपन_से_बचाना_min.mp4') }}" type="video/mp4">
                                    </video>
                                </div>

                            </div>
                        </div> -->

                    </div>

                    <!-- Previous -->
                    <!-- <button class="carousel-control-prev"
                            type="button"
                            data-bs-target="#samvadVideoSlider"
                            data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button> -->

                    <!-- Next -->
                    <!-- <button class="carousel-control-next"
                            type="button"
                            data-bs-target="#samvadVideoSlider"
                            data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button> -->

                    <!-- Indicators -->
                    <!-- <div class="carousel-indicators position-relative mt-4">
                        <button type="button"
                                data-bs-target="#samvadVideoSlider"
                                data-bs-slide-to="0"
                                class="active"></button>

                        <button type="button"
                                data-bs-target="#samvadVideoSlider"
                                data-bs-slide-to="1"></button>
                    </div> -->

                </div>

            </div>
        </section>
        <!-- This is a section-8 close -->

        <!-- This is a section-2 open -->
         <section class="contract-sec our_strengths py-5">
            <div class="container">
                <div class="row g-0">
                    <div class="col-lg-10 col-md-10 col-sm-12">
                        <div class="our_strengths_contnt">
                            <h2 class="pb-3 fw-bold">{!! $industries['industries_heading'] ?? 'Our <span class="org">Industries</span>' !!}</h2>
                            <p>{!! $industries['industries_subheading'] ?? 'Innovative Solutions For Every Industrial Challenge' !!}</p>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="any_projects pt-5">
                        <ul class="col-lg-12 col-md-12 col-sm-12">
                            @forelse($industries['industries_items'] ?? [] as $item)
                                <li class="col-lg-4 col-md-4 col-sm-12 {{ $loop->iteration === 2 ? 'mx-5' : '' }}">
                                    <div class="projects_blogs">
                                        <div class="projects_img pb-1">
                                            <video preload="none" loop="true" autoplay="true" playsinline="true" muted="true" mediatype="video"  >
                                            <source src="{{ asset('storage/' . $item['video_webm']) }}" type="video/webm">
                                            <source src="{{ asset('storage/' . $item['video_mp4']) }}" type="video/mp4">
                                            </video>
                                        </div>
                                        <div class="projects_txt">
                                            <h6 class="fw-bold">{!! $item['title'] !!}</h6>
                                            {!! $item['description'] !!}
                                        </div>
                                        <div class="blog_tranprnt">
                                            <div class="blogs_icon">
                                                <a href="{{ $item['link'] }}">
                                                    <svg preserveAspectRatio="xMidYMid meet" data-bbox="20 22.5 160 155"
                                                        viewBox="20 22.5 160 155" height="200" width="200"
                                                        xmlns="http://www.w3.org/2000/svg" data-type="color"
                                                        role="presentation" aria-hidden="true" aria-label="">
                                                        <defs>
                                                            <style>
                                                                #comp-lu9g83n7 svg [data-color="1"] {
                                                                    fill: #FFFFFF;
                                                                }
                                                            </style>
                                                        </defs>
                                                        <g>
                                                            <path
                                                                d="M180 58.079V177.5H65.019v-19.127h81.689L20 36.276 33.317 22.5l127.404 122.89V58.079H180z"
                                                                fill="#FF5200" data-color="1"></path>
                                                        </g>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @empty
                                    <li class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="projects_blogs">
                                            <div class="projects_img pb-1">
                                                <video preload="none" loop="true" autoplay="true" playsinline="true" muted="true" mediatype="video"  >
                                                <source src="{{asset('videos/video-showcase-2.webm') }}" type="video/webm">
                                                <source src="{{asset('videos/video-showcase-2.mp4') }}" type="video/mp4">
                                                </video>
                                            </div>
                                            <div class="projects_txt">
                                                <h6 class="fw-bold">Residential & Commercial Buildings</h6>
                                                <p>From dream homes to iconic landmarks, RachTR offers reliable solutions
                                                    for all your building needs.</p>
                                            </div>
                                            <div class="blog_tranprnt">
                                                <div class="blogs_icon">
                                                    <a href="{{ config('app.url') . '/residential-commercial-building'}}">
                                                        <svg preserveAspectRatio="xMidYMid meet" data-bbox="20 22.5 160 155"
                                                            viewBox="20 22.5 160 155" height="200" width="200"
                                                            xmlns="http://www.w3.org/2000/svg" data-type="color"
                                                            role="presentation" aria-hidden="true" aria-label="">
                                                            <defs>
                                                                <style>
                                                                    #comp-lu9g83n7 svg [data-color="1"] {
                                                                        fill: #FFFFFF;
                                                                    }
                                                                </style>
                                                            </defs>
                                                            <g>
                                                                <path
                                                                    d="M180 58.079V177.5H65.019v-19.127h81.689L20 36.276 33.317 22.5l127.404 122.89V58.079H180z"
                                                                    fill="#FF5200" data-color="1"></path>
                                                            </g>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="col-lg-4 col-md-4 col-sm-12 mx-5">
                                        <div class="projects_blogs">
                                            <div class="projects_img pb-1">
                                                <video preload="none" loop="true" autoplay="true" playsinline="true" muted="true" mediatype="video"  >
                                                <source src="{{asset('videos/video-showcase-1.webm') }}" type="video/webm">
                                                <source src="{{asset('videos/video-showcase-1.mp4') }}" type="video/mp4">
                                                </video>
                                            </div>
                                            <div class="projects_txt">
                                                <h6 class="fw-bold">Stone Processing Industry</h6>
                                                <p>Enhance the beauty and durability of natural stone with our specialized
                                                    coatings and adhesives.</p>
                                            </div>
                                            <div class="blog_tranprnt">
                                                <div class="blogs_icon">
                                                    <a href="{{ config('app.url') . '/stone-processing-industry'}}">
                                                        <svg preserveAspectRatio="xMidYMid meet" data-bbox="20 22.5 160 155"
                                                            viewBox="20 22.5 160 155" height="200" width="200"
                                                            xmlns="http://www.w3.org/2000/svg" data-type="color"
                                                            role="presentation" aria-hidden="true" aria-label="">
                                                            <defs>
                                                                <style>
                                                                    #comp-lu9g83n7 svg [data-color="1"] {
                                                                        fill: #FFFFFF;
                                                                    }
                                                                </style>
                                                            </defs>
                                                            <g>
                                                                <path
                                                                    d="M180 58.079V177.5H65.019v-19.127h81.689L20 36.276 33.317 22.5l127.404 122.89V58.079H180z"
                                                                    fill="#FF5200" data-color="1"></path>
                                                            </g>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="projects_blogs">
                                            <div class="projects_img pb-1">
                                                <video preload="none" loop="true" autoplay="true" playsinline="true" muted="true" mediatype="video"  >
                                                    <source src="{{asset('videos/video-showcase-3.webm') }}" type="video/webm">
                                                    <source src="{{asset('videos/video-showcase-3.mp4') }}" type="video/mp4">
                                                </video>
                                            </div>
                                            <div class="projects_txt">
                                                <h6 class="fw-bold">Industrial Flooring</h6>
                                                <p>Ensure high-performance and safety for your industrial spaces with our
                                                    robust flooring solutions. </p>
                                            </div>
                                            <div class="blog_tranprnt">
                                                <div class="blogs_icon">
                                                    <a href="{{ config('app.url') . '/industrial-flooring-solutions'}}">
                                                        <svg preserveAspectRatio="xMidYMid meet" data-bbox="20 22.5 160 155"
                                                            viewBox="20 22.5 160 155" height="200" width="200"
                                                            xmlns="http://www.w3.org/2000/svg" data-type="color"
                                                            role="presentation" aria-hidden="true" aria-label="">
                                                            <defs>
                                                                <style>
                                                                    #comp-lu9g83n7 svg [data-color="1"] {
                                                                        fill: #FFFFFF;
                                                                    }
                                                                </style>
                                                            </defs>
                                                            <g>
                                                                <path
                                                                    d="M180 58.079V177.5H65.019v-19.127h81.689L20 36.276 33.317 22.5l127.404 122.89V58.079H180z"
                                                                    fill="#FF5200" data-color="1"></path>
                                                            </g>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                            @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- This is a section-2 close -->


     

        <section class="application-videos py-5" style="background: url('{{ asset('images/application-bg.avif') }}') no-repeat center center; background-size: cover;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="application-content">
                            <h2 class="ms-5 fw-bold">{!! $application['app_videos_heading'] ?? 'Application Videos' !!}</h2>
                                {!! $application['app_videos_description'] ?? '<p class="ms-5">Watch our videos to learn more about RachTR\'s products, application techniques, customer testimonials, and industry insights.</p>' !!}                            <div class="app-video-slider">
                                @forelse($application['app_videos'] ?? [] as $video)
                                    <div class="app-video mx-1">
                                        <a href="{{ $video['video_link'] }}" data-fancybox="gallery">
                                            <img src="{{ asset('storage/' . $video['thumbnail']) }}" alt="{{ $video['video_title'] }}">
                                        </a>
                                    </div>
                                @empty
                                    <div class="app-video mx-1">
                                        <a href="https://www.youtube.com/embed/GG7zBf_A2Nk" data-fancybox="gallery">
                                            <img src="{{asset('images/thumbnail-1.webp')}}" alt="A person using tile adhesive">
                                        </a>
                                    </div>
                                    <div class="app-video mx-1 ">
                                        <a href="https://www.youtube.com/embed/lHCzLmkVm-M" data-fancybox="gallery">
                                            <img src="{{asset('images/thumbnail-2.webp')}}" alt="A person applying adhesive on stone">
                                        </a>
                                    </div>
                                    <div class="app-video mx-1">
                                        <a href="https://www.youtube.com/embed/lHCzLmkVm-M" data-fancybox="gallery">
                                        <img src="{{asset('images/thumbnail-3.webp')}}" alt="Epoxy flooring top coat on a surface">
                                        </a>
                                    </div>
                                    <div class="app-video mx-1">
                                        <a href="{{asset('videos/adani-ahemdabad.webm')}}" data-fancybox="gallery">
                                            <img src="{{asset('images/thumbnail-4.webp')}}" alt="RachTR products have been used on Adani Inspire Business Park in Ahemdabad">
                                        </a>
                                    </div>
                                    <div class="app-video mx-1">
                                        <a href="{{asset('videos/Lake-Estate-Nagpur.webm')}}" data-fancybox="gallery">
                                        <img src="{{asset('images/thumbnail-5.webp')}}" alt="Upcoming project of RachTR at Nagpur">
                                        </a>
                                    </div>
                                    <div class="app-video mx-1">
                                        <a href="{{asset('videos/Surat-Bunglow.webm')}}" data-fancybox="gallery">
                                            <img src="{{asset('images/thumbnail-6.webp')}}" alt="Bunglow in Surat">
                                        </a>             
                                    </div>
                                    <div class="app-video mx-1">
                                        <a href="{{asset('videos/Travertine-Punjab.webm')}}" data-fancybox="gallery">
                                            <img src="{{asset('images/thumbnail-7.webp')}}" alt="RachTR applied top seal on travertine stone in Punjab">
                                        </a>             
                                    </div>
                                    <div class="app-video mx-1">
                                        <a href="{{asset('videos/Lemon-Tree.webm')}}" data-fancybox="gallery">
                                            <img src="{{asset('images/thumbnail-9.webp')}}" alt="RachTR products used at Hotel Lemon Tree, Agra">
                                        </a>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <div class="collaboration contact-collab">
        <div class="container-fluid">
            <div class="row collab-section">
                <!-- Left Section (White Background) -->
                <div class="col-lg-6 collab-left d-flex flex-column justify-content-center">
                    <div class="row">
                        <div class="col-md-9 col-xxl-7 ">
                            <h2 class="fw-bold">{!! $collaboration['collab_heading'] ?? 'Collaboration <span class="color-orange">Opportunities</span>' !!}</h2>
                             {!! $collaboration['collab_left_content'] ?? '<p>Partner with RachTR for your next project and benefit from our collaborative approach.</p>' !!}
                        </div>
                    </div>  
                </div>

                <!-- Right Section (Black Background) -->
                <div class="col-lg-6 collab-right d-flex flex-column justify-content-center">
                    <div class="row">
                        <div class="col-md-9 col-xxl-7 ">
                            @if(!empty($collaboration['collab_right_content']))
                                 {!! html_entity_decode($collaboration['collab_right_content']) !!}
                            @else
                            <p>We work closely with contractors to develop customized solutions that meet the specific needs and
                                challenges of each project.</p>
                            <hr class="my-2 custome-hr-style">
                            <p>We’re here to help you achieve your construction goals with innovative and reliable solutions.
                            </p>
                            @endif
                            <a href="tel: {{ $collaboration['collab_phone'] ?? +91-124-4453999}}" class="cta-btn mt-3">{{ $collaboration['collab_btn'] ??'Call us Now'}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </div>


