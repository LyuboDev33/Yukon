<x-frontend>

    @section('SEO')
        <title>ЮКОН ООД | Производство на кашони и опаковки от велпапе</title>
        <meta name="description"
            content="ЮКОН ООД произвежда кашони и опаковки от велпапе в Кюстендил от 1996 г. Транспортни, щанцови, каширани опаковки, дисплеи и подложки по заявка.">
        <meta name="keywords"
            content="ЮКОН ООД, производство на кашони, кашони от велпапе, опаковки от велпапе, картонени кутии, транспортни опаковки, щанцови опаковки, каширани опаковки, рекламни дисплеи, сепаратори, подложки за пица, Кюстендил">
        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <link rel="canonical" href="{{ url('/') }}">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="ЮКОН ООД">
        <meta property="og:title" content="ЮКОН ООД | Кашони и опаковки от велпапе">
        <meta property="og:description"
            content="Производство на транспортни, щанцови, каширани опаковки от велпапе. ЮКОН ООД, Кюстендил — доверен опит от 1996 година.">
        <meta property="og:url" content="{{ url('/') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="ЮКОН ООД | Кашони и опаковки от велпапе">
        <meta name="twitter:description"
            content="Кашони, картонени кутии и опаковки от велпапе за различни продукти и приложения. Свържете се с ЮКОН ООД в Кюстендил.">
        <meta name="author" content="ЮКОН ООД">
        <meta name="application-name" content="ЮКОН ООД">
        <meta name="theme-color" content="#171717">
    @endsection



    <section class="slider-sec2 position-relative">
        <div class="hero-slider2">
            <div class="slide-item position-relative">
                {{-- <div class="item-bg" style="background-image: url('/assets/images/welcome/slider1-boxes.jpg?v={{ filemtime(public_path('assets/images/welcome/slider1-boxes.jpg')) }}');"></div> --}}
                <div class="item-bg"
                    style="background-image: url('/assets/images/welcome/welcome-2.png?v={{ filemtime(public_path('assets/images/welcome/welcome-2.png')) }}');">
                </div>

                <div class="slide-content">
                    <span class="sub-title h5">ЮКОН ООД • КЮСТЕНДИЛ • ОТ 1996 Г.</span>
                    <h1 class="display-1 fw-bold">Кашони и опаковки от велпапе, създадени за вашия продукт</h1>
                    <p>Произвеждаме транспортни, щанцови, каширани и рекламни опаковки според нуждите на вашия бизнес.
                        Изберете подходящо решение за защита, съхранение и представяне на продуктите си.</p>
                    <div class="d-sm-flex slide-cta gap-4">
                        <a href="{{ route('shop.index') }}" class="btn btn-hover btn-primary">Разгледайте продуктите
                            <i class="fa fa-arrow-right"></i><span></span>
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline">Изпратете запитване
                            <i class="fa fa-arrow-right"></i>
                            <span></span>
                        </a>
                    </div>
                </div>
                {{-- <img src="/assets/images/slide-anim.png?v={{ filemtime(public_path('assets/images/slide-anim.png')) }}" class="abs-img start-0 bottom-0 d-none d-sm-block"
                    alt="Картонени опаковки от велпапе"> --}}
            </div>
        </div>
    </section>


    <!-- About Section Start -->
    <section id="za-nas" class="about-sec2 overflow-hidden">
        {{-- <img src="/assets/images/container.png?v={{ filemtime(public_path('assets/images/container.png')) }}" alt="container" class="position-absolute top-0"> --}}
        <div class="container">
            <div class="row align-items-end">
                <div class="col-xl-6 col-sm-8 ms-sm-auto align-self-start main-page-boxes">
                    <div class="about-media-box position-relative">
                        <div class="ab-main-img">
                            <img src="/assets/images/about-m.jpg?v={{ filemtime(public_path('assets/images/about-m.jpg')) }}"
                                class="img-fluid" alt="">
                            <div class="experien-stat">
                                <p class="text-info m-0"> <span class="purecounter" data-purecounter-end="30">30</span>+
                                    години
                                    опит</p>
                            </div>
                            <div class="about-sm d-none d-md-block">
                                <img class="img-fluid"
                                    src="/assets/images/about-m2.png?v={{ filemtime(public_path('assets/images/about-m2.png')) }}"
                                    alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 ps-xl-4">
                    <div class="about-content">
                        <span class="sub-title2 fadeInUp single">За ЮКОН ООД</span>
                        <h2 class="sec-title">Производството на опаковки от велпапе</h2>
                        <p class="lead">ЮКОН ООД е основана през 1996 година. Вече десетилетия произвеждаме качествени
                            кашони и опаковки от велпапе за малки, средни и големи клиенти.</p>
                        <ul class="check">
                            <li>Опаковки според нуждите на клиента</li>
                            <li>Разнообразие от видове велпапе</li>
                            <li>Практични и функционални решения</li>
                            <li>Професионално отношение и опит</li>
                        </ul>
                        <div class="d-sm-flex align-items-center about-cta gap-2">
                            <a href="{{ route('about') }}" class="btn btn-primary">Повече за нас <i
                                    class="fa fa-arrow-right"></i><span style="top: 267.45px; left: 119.6px;"></span>
                            </a>

                            <div class="quick-call d-flex align-items-center">
                                <span class="bg-dark icon-lg rounded-circle text-info"><i
                                        class="fa-solid fa-phone-volume"></i></span>
                                <div class="conn-txt ms-3">
                                    <p class="m-0">Свържете се с нас:</p>
                                    <a class="h6 text-primary" href="tel:0888886103">0888 886 103</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="about-footer d-sm-flex align-items-center gap-5 bg-shade round mt-5">
                        <div class="af-item d-flex align-items-start gap-4">
                            {{-- <img src="/assets/images/af-1.jpg?v={{ filemtime(public_path('/assets/images/af-1.jpg')) }}" alt="transform"> --}}
                            <div class="af-info">
                                <h3 class="h5">Практични опаковки</h3>
                                <p>Опаковки за надеждна защита и удобно транспортиране на продукти.</p>
                            </div>
                        </div>
                        <img src="/assets/images/af-1.jpg?v={{ filemtime(public_path('/assets/images/af-1.jpg')) }}"
                            alt="transform">

                        <div class="af-item d-flex align-items-start gap-4">
                            {{-- <img src="/assets/images/af-2.png?v={{ filemtime(public_path('assets/images/af-2.png')) }}" alt="transform"> --}}
                            <div class="af-info">
                                <h3 class="h5">Индивидуален подход</h3>
                                <p>Опаковки за надеждна защита и удобно транспортиране на продукти.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Section End -->


    <div class="text-slide-sec sec-padding overflow-hidden mt-5">
        <div class="marque-active">

            <div class="text-slide-wrap">
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Велпапе</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Опаковки</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Транспортни кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Производство</h3>
                </div>

                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Велпапе</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Опаковки</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Транспортни кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Производство</h3>
                </div>
            </div>

            <div class="text-slide-wrap" aria-hidden="true">
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Велпапе</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Опаковки</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Транспортни кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Производство</h3>
                </div>

                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Велпапе</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Опаковки</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Транспортни кашони</h3>
                </div>
                <div class="text-item">
                    <img src="/assets/images/star-1.webp?v={{ filemtime(public_path('assets/images/star-1.webp')) }}"
                        alt="">
                    <h3 class="display-1">Производство</h3>
                </div>
            </div>

        </div>
    </div>



    <section id="produkti" class="services-sec2 sec-padding overflow-hidden bg-cover jarallax" data-jarallax
        data-speed=".2">
        <img src="/assets/images/service2-bg.jpg?v={{ filemtime(public_path('assets/images/service2-bg.jpg')) }}"
            alt="Фон на секцията с продукти" class="jarallax-img">
        <div class="container ct-container p-0">
            <div class="row align-items-center serv-header">
                <div class="col-lg-8">
                    <div class="sec-intro">
                        <span class="sub-title2 fadeInUp single">Нашите продукти</span>
                        <h2 class="sec-title">Кашони и опаковки от велпапе за различни приложения</h2>
                        <p>Разгледайте основните видове опаковки, които изработваме за бизнеса.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="header-slider-nav">
                        <button class="btn btn-primary product-slider-prev" type="button"
                            aria-label="Предишен продукт"><i class="fa fa-arrow-left"></i></button>
                        <button class="btn btn-primary product-slider-next" type="button"
                            aria-label="Следващ продукт"><i class="fa fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div id="productsSplide" class="splide service-slider2" aria-label="Продукти от велпапе">
                        <div class="splide__track">
                            <ul class="splide__list">
                                <li class="splide__slide">
                                    <div class="service-card2 round bg-info">
                                        <div class="serv-thumb"
                                            style="background-image: url('/assets/images/welcome/serv-s1.png?v={{ filemtime(public_path('assets/images/welcome/serv-s1.png')) }}');">
                                            <span class="icon round-2">
                                                {{-- <img src="/assets/images/icons/bus.png?v={{ filemtime(public_path('assets/images/icons/bus.png')) }}"
                                                    alt=""> --}}
                                            </span>
                                        </div>
                                        <h3 class="display-4"><a href="{{ route('contact') }}">Транспортни
                                                опаковки</a></h3>
                                        <p>Здрави кашони от велпапе за опаковане, съхранение и транспортиране на
                                            различни стоки.</p>
                                        <div class="service-footer border-top"><a class="custom-btn"
                                                href="{{ route('contact') }}"><span class="icon rounded-3"><i
                                                        class="fa fa-arrow-right"></i></span>Запитване</a></div>
                                    </div>
                                </li>
                                <li class="splide__slide">
                                    <div class="service-card2 round bg-info">
                                        <div class="serv-thumb"
                                            style="background-image: url('/assets/images/welcome/serv-s2.png?v={{ filemtime(public_path('assets/images/welcome/serv-s2.png')) }}');">
                                            <span class="icon round-2">
                                                {{-- <img src="/assets/images/icons/bus-gear.png"
                                                    alt=""> --}}
                                            </span>
                                        </div>
                                        <h3 class="display-4"><a href="{{ route('contact') }}">Щанцови опаковки</a>
                                        </h3>
                                        <p>Опаковки с индивидуална форма и конструкция, съобразени с продукта и
                                            предназначението му.</p>
                                        <div class="service-footer border-top"><a class="custom-btn"
                                                href="{{ route('contact') }}"><span class="icon rounded-3"><i
                                                        class="fa fa-arrow-right"></i></span>Запитване</a></div>
                                    </div>
                                </li>
                                <li class="splide__slide">
                                    <div class="service-card2 round bg-info">
                                        <div class="serv-thumb"
                                            style="background-image: url('/assets/images/welcome/serv-s3.jpg?v={{ filemtime(public_path('assets/images/welcome/serv-s3.jpg')) }}');">
                                            <span class="icon round-2">
                                                {{-- <img src="/assets/images/icons/plane-lg.png" alt=""> --}}
                                            </span>
                                        </div>
                                        <h3 class="display-4"><a href="{{ route('contact') }}">Каширани опаковки</a>
                                        </h3>
                                        <p>Опаковки с възможност за качествено графично оформление и ефектно представяне
                                            на продукта.</p>
                                        <div class="service-footer border-top"><a class="custom-btn"
                                                href="{{ route('contact') }}"><span class="icon rounded-3"><i
                                                        class="fa fa-arrow-right"></i></span>Запитване</a></div>
                                    </div>
                                </li>
                                <li class="splide__slide">
                                    <div class="service-card2 round bg-info">
                                        <div class="serv-thumb"
                                            style="background-image: url('/assets/images/welcome/displei.webp?v={{ filemtime(public_path('assets/images/welcome/displei.webp')) }}');">
                                            <span class="icon round-2">
                                                {{-- <img src="/assets/images/icons/road.png" alt=""> --}}
                                            </span>
                                        </div>
                                        <h3 class="display-4"><a href="{{ route('contact') }}">Рекламни дисплеи</a>
                                        </h3>
                                        <p>Картонени дисплеи за подредба и представяне на продукти в търговски обекти и
                                            промоционални зони.</p>
                                        <div class="service-footer border-top"><a class="custom-btn"
                                                href="{{ route('contact') }}"><span class="icon rounded-3"><i
                                                        class="fa fa-arrow-right"></i></span>Запитване</a></div>
                                    </div>
                                </li>
                                <li class="splide__slide">
                                    <div class="service-card2 round bg-info">
                                        <div class="serv-thumb"
                                            style="background-image: url('/assets/images/welcome/separator.jpg?v={{ filemtime(public_path('assets/images/welcome/separator.jpg')) }}');">
                                            <span class="icon round-2">
                                                {{-- <img src="/assets/images/icons/bus.png" alt=""> --}}
                                            </span>
                                        </div>
                                        <h3 class="display-4"><a href="{{ route('contact') }}">Сепаратори и
                                                решетки</a></h3>
                                        <p>Вътрешни разделители, решетки и обложки за по-добро подреждане и защита на
                                            изделията.</p>
                                        <div class="service-footer border-top">
                                            <a class="custom-btn" href="{{ route('contact') }}">
                                                <span class="icon rounded-3">
                                                    <i class="fa fa-arrow-right"></i>
                                                </span>
                                                Запитване
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                <li class="splide__slide">
                                    <div class="service-card2 round bg-info">
                                        <div class="serv-thumb"
                                            style="background-image: url('/assets/images/welcome/pizzi-i-torti.jpg?v={{ filemtime(public_path('assets/images/welcome/pizzi-i-torti.jpg')) }}');">
                                            <span class="icon round-2">
                                                {{-- <img src="/assets/images/icons/bus-gear.png"  alt=""> --}}
                                            </span>
                                        </div>
                                        <h3 class="display-4"><a href="{{ route('contact') }}">Подложки за пици и
                                                торти</a></h3>
                                        <p>Картонени подложки за пици, торти и сладкарски изделия, подходящи за
                                            практично обслужване.</p>
                                        <div class="service-footer border-top"><a class="custom-btn"
                                                href="{{ route('contact') }}"><span class="icon rounded-3"><i
                                                        class="fa fa-arrow-right"></i></span>Запитване</a></div>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Choose Section Start -->
    <section class="choose-sec2 bg-cover sec-padding">
        <div class="container">
            <div class="sec-intro mx-auto text-center">
                <span class="sub-title2 fadeInUp">Защо да изберете ЮКОН</span>
                <h2 class="sec-title">Опаковки, съобразени с вашия продукт и бизнес</h2>
            </div>
            <div class="row g-1">
                <div class="col-lg-3 col-sm-6">
                    <div class="single-choose fadeInUp">
                        <h3 class="display-6 fw-bold">Опит от 1996 г.</h3><span class="icon bg-primary"><img
                                src="/assets/images/welcome/30years.png" alt="Опит"></span>
                    </div>
                    <div class="single-choose fadeInUp">
                        <h3 class="display-6 fw-bold">Разнообразие от опаковки</h3><span class="icon bg-primary"><img
                                src="/assets/images/welcome/vidove-opakovki.png" alt="Видове опаковки"></span>
                    </div>
                    <div class="single-choose fadeInUp">
                        <h3 class="display-6 fw-bold">Практични решения</h3><span class="icon bg-primary"><img
                                src="/assets/images/welcome/praktichni-resheniya.png?v={{ filemtime(public_path('assets/images/welcome/praktichni-resheniya.png')) }}"
                                alt="Практични решения"></span>
                    </div>
                </div>
                <div class="col-lg-6 d-sm-none d-lg-block">
                    <div class="choose-media"><img
                            src="/assets/images/choose-main.png?v={{ filemtime(public_path('assets/images/choose-main.png')) }}"
                            alt="Производство на кашони и опаковки от велпапе" class="img-fluid"></div>
                </div>
                <div class="col-lg-3 col-sm-6 reverse-choose">
                    <div class="single-choose fadeInUp">
                        <h3 class="display-6 fw-bold">Подход към клиента</h3><span class="icon bg-primary"><img
                                src="/assets/images/welcome/podhod.png?v={{ filemtime(public_path('assets/images/welcome/podhod.png')) }}"
                                alt="Обслужване"></span>
                    </div>
                    <div class="single-choose fadeInUp">
                        <h3 class="display-6 fw-bold">Защита при транспорт</h3><span class="icon bg-primary"><img
                                src="/assets/images/welcome/transport.png?v={{ filemtime(public_path('assets/images/welcome/transport.png')) }}"
                                alt="Защита"></span>
                    </div>
                    <div class="single-choose fadeInUp">
                        <h3 class="display-6 fw-bold">Решения по заявка</h3><span class="icon bg-primary"><img
                                src="/assets/images/welcome/resheniya.png?v={{ filemtime(public_path('assets/images/welcome/resheniya.png')) }}"
                                alt="Изработка по заявка"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Choose Section End -->

    <!-- Materials Section Start -->
    {{-- <section id="materiali" class="video-sec2 sec-padding jarallax" data-jarallax data-speed=".2">
        <div class="parallax-overly"><img src="/assets/images/serv-bg2.jpg?v={{ filemtime(public_path('assets/images/serv-bg2.jpg')) }}" alt="Велпапе и материали за опаковки"
                class="jarallax-img"></div>
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-4"><span class="sub-title2">Материали</span></div>
                <div class="col-lg-8">
                    <h2 class="sec-title text-info">Подходящият вид велпапе помага да защитите продукта си</h2>
                    <p class="text-info">Работим с различни видове велпапе, които се подбират според размера, теглото,
                        изискванията към здравината и визията на опаковката.</p>
                </div>
            </div>
        </div>
        <div class="container ct-container brands-wrap2">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100">
                        <h3 class="h4">Трипластно велпапе – E вълна</h3>
                        <p>Микровелпапе с дебелина приблизително 1,5–2,0 мм, подходящо за малки и фини опаковки, както и
                            за каширане и качествен печат.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100">
                        <h3 class="h4">Трипластно велпапе – B вълна</h3>
                        <p>С дебелина приблизително 2,5–3,0 мм, подходящо за опаковки със средни размери.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100">
                        <h3 class="h4">Трипластно велпапе – C вълна</h3>
                        <p>С дебелина приблизително 3,5–4,0 мм, широко използвано за транспортни и щанцови опаковки.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100">
                        <h3 class="h4">Петпластно велпапе – E+C вълна</h3>
                        <p>Комбинация от добра здравина и по-фина повърхност, подходяща за опаковки с по-високи
                            изисквания към устойчивостта и печата.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100">
                        <h3 class="h4">Петпластно велпапе – B+C вълна</h3>
                        <p>По-здрав материал за тежки продукти и опаковки, които трябва да издържат на по-голямо
                            натоварване.</p>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- Materials Section End -->



    <!-- Packaging Section Start -->
    <section class="operation-sec bg-dark position-relative sec-padding">

        <div class="operate-bg jarallax bg-cover position-absolute" data-speed="0.8"
            style="background-image: url('{{ asset('assets/images/opt-bg.png') }}');">
        </div>

        <div class="container ct-container">

            <!-- Original Packaging Row -->
            <div class="row">
                <div class="col-lg-7 pe-lg-5">

                    <span class="sub-title2 fadeInUp single">
                        Опаковки според предназначението
                    </span>

                    <h2 class="sec-title text-info">
                        Правилната конструкция е важна за защитата на вашия продукт
                    </h2>

                    <div class="ct-tab nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">

                        <button class="nav-link d-flex align-items-center justify-content-between active"
                            id="air-tab" data-bs-toggle="tab" data-bs-target="#air" type="button" role="tab"
                            aria-controls="air" aria-selected="true">

                            <span class="th-info text-start">
                                <span class="h4 d-block">Транспортни кашони</span>
                                <span class="p d-block">
                                    За съхранение, подреждане и превоз на стоки.
                                </span>
                            </span>

                            <span class="icon-lg rounded-circle">
                                <i class="fa fa-arrow-right"></i>
                            </span>
                        </button>

                        <button class="nav-link d-flex align-items-center justify-content-between" id="byroad-tab"
                            data-bs-toggle="tab" data-bs-target="#byroad" type="button" role="tab"
                            aria-controls="byroad" aria-selected="false">

                            <span class="th-info text-start">
                                <span class="h4 d-block">Щанцови и каширани опаковки</span>
                                <span class="p d-block">
                                    За форми и визии, съобразени с продукта.
                                </span>
                            </span>

                            <span class="icon-lg rounded-circle">
                                <i class="fa fa-arrow-right"></i>
                            </span>
                        </button>

                        <button class="nav-link d-flex align-items-center justify-content-between" id="road-tab"
                            data-bs-toggle="tab" data-bs-target="#road" type="button" role="tab"
                            aria-controls="road" aria-selected="false">

                            <span class="th-info text-start">
                                <span class="h4 d-block">Дисплеи и вътрешни разделители</span>
                                <span class="p d-block">
                                    За представяне, разделяне и допълнителна защита на изделията.
                                </span>
                            </span>

                            <span class="icon-lg rounded-circle">
                                <i class="fa fa-arrow-right"></i>
                            </span>
                        </button>

                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="tab-content" id="v-pills-tabContent">

                        <!-- Transport Packaging -->
                        <div class="tab-pane fade show active" id="air" role="tabpanel"
                            aria-labelledby="air-tab">

                            <div class="operation-content">

                                <div class="operation-thumb">
                                    <img src="{{ asset('assets/images/welcome/transport.jpg') }}" class="img-fluid"
                                        alt="Транспортни кашони от велпапе">
                                </div>

                                <div class="opt-card bg-white rounded-4 p-4">
                                    <span>
                                        <img src="{{ asset('assets/images/tab-icon.png') }}" alt="">
                                    </span>

                                    <h3 class="mt-3 h5">Транспортни опаковки</h3>

                                    <p>
                                        Практични кашони от велпапе за защита на продукти
                                        при съхранение и транспорт.
                                    </p>

                                    <a class="link-btn" href="{{ route('contact') }}">
                                        Запитване <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>

                        <!-- Die-cut Packaging -->
                        <div class="tab-pane fade" id="byroad" role="tabpanel" aria-labelledby="byroad-tab">

                            <div class="operation-content">

                                <div class="operation-thumb">
                                    <img src="{{ asset('/assets/images/welcome/tab-main2.jpg') }}" class="img-fluid"
                                        alt="Щанцови и каширани картонени опаковки">
                                </div>

                                <div class="opt-card bg-white rounded-4 p-4">
                                    <span>
                                        <img src="{{ asset('assets/images/tab-icon.png') }}" alt="">
                                    </span>

                                    <h3 class="mt-3 h5">Опаковки по форма и визия</h3>

                                    <p>
                                        Възможност за различни конструкции и оформление
                                        според предназначението на изделието.
                                    </p>

                                    <a class="link-btn" href="{{ route('contact') }}">
                                        Запитване <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>

                        <!-- Displays and Dividers -->
                        <div class="tab-pane fade" id="road" role="tabpanel" aria-labelledby="road-tab">

                            <div class="operation-content">

                                <div class="operation-thumb">
                                    <img src="{{ asset('assets/images/tab-main3.jpg') }}" class="img-fluid"
                                        alt="Картонени дисплеи и сепаратори">
                                </div>

                                <div class="opt-card bg-white rounded-4 p-4">
                                    <span>
                                        <img src="{{ asset('assets/images/tab-icon.png') }}" alt="">
                                    </span>

                                    <h3 class="mt-3 h5">Допълващи решения</h3>

                                    <p>
                                        Дисплеи, сепаратори, решетки, обложки
                                        и подложки за различни приложения.
                                    </p>

                                    <a class="link-btn" href="{{ route('contact') }}">
                                        Запитване <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Original Packaging Row End -->


            <!-- Videos Row Start -->
            <div class="row g-4 mt-5 packaging-videos">

                <div class="col-lg-6">
                    <div class="packaging-video">

                        <video class="lazy-video" preload="none" playsinline controls
                            poster="{{ asset('/assets/images/welcome/13e8e65c-2d2a-45c7-a542-cc6ff132aa05.jpeg') }}"
                            aria-label="Видео от производството на картонени опаковки">

                            <source data-src="{{ asset('assets/videos/mashina-1.mp4') }}" type="video/mp4">
                        </video>

                        <button type="button" class="packaging-video-play" aria-label="Пусни първото видео">
                            <i class="fa fa-play"></i>
                        </button>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="packaging-video">

                        <video class="lazy-video" preload="none" playsinline controls
                            poster="{{ asset('/assets/images/welcome/ee1a7c6b-6e64-46c3-a6b3-6ffb3a7dc2cf.jpeg') }}"
                            aria-label="Видео от работата на индустриална машина">

                            <source data-src="{{ asset('assets/videos/mashina-2.mp4') }}" type="video/mp4">
                        </video>

                        <button type="button" class="packaging-video-play" aria-label="Пусни второто видео">
                            <i class="fa fa-play"></i>
                        </button>

                    </div>
                </div>

            </div>
            <!-- Videos Row End -->

        </div>
    </section>
    <!-- Packaging Section End -->

    <!-- FAQ Section Start -->
    <section id="kontakti" class="faq-sec overflow-hidden sec-padding position-relative">
        {{-- <img src="/assets/images/red-container.png?v={{ filemtime(public_path('assets/images/red-container.png')) }}" alt="container" class="anim-img right-top moveXS"> --}}
        <div class="container">
            <div class="sec-intro mx-auto text-center">
                <span class="sub-title2 fadeInUp">Често задавани въпроси</span>
                <h2 class="sec-title">Въпроси за поръчките и опаковките</h2>
            </div>
            <div class="row gy-4">
                <div class="col-lg-12 fadeInUp">

                    <div class="faq-accordion rounded-4" id="tv-accordion">

                        <!-- Как да получа информация за поръчка? -->
                        <div class="accordion-item active">

                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button display-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Как да получа информация за поръчка?
                                </button>
                            </h2>

                            <div id="collapseOne" class="accordion-collapse collapse show"
                                aria-labelledby="headingOne" role="tabpanel" data-bs-parent="#tv-accordion">

                                <div class="accordion-body">

                                    <p class="mb-3">
                                        Свържете се с екипа на ЮКОН ООД по телефон или имейл, за да обсъдим запитването,
                                        вида опаковка и необходимото количество.
                                    </p>

                                    <h3 class="h5 fw-bold mb-3">
                                        Относно направена поръчка
                                    </h3>

                                    <p class="mb-3">
                                        Ако желаете да получите информация относно <strong>направена поръчка, нейния
                                            статус,
                                            срок за производство или доставка</strong>, можете да се свържете с нас по
                                        телефон,
                                        електронна поща или чрез формата за контакт на нашия онлайн магазин.
                                    </p>

                                    <p class="mb-3">
                                        За нас е важно да бъдете информирани на всеки етап от изпълнението на Вашата
                                        поръчка.
                                    </p>

                                    <p class="mb-3">
                                        Нашият екип е на Ваше разположение и за предоставяне на предварителна информация
                                        относно <strong>цени, наличности, минимални количества, възможности за
                                            индивидуална
                                            изработка и условия за доставка</strong>.
                                    </p>

                                    <p class="mb-3">
                                        Ние ценим Вашето време и се стремим към навременна, коректна и прозрачна
                                        комуникация.
                                    </p>

                                    <p class="mb-0">
                                        Вярваме, че <strong>добрата информираност и откритият диалог</strong> са в
                                        основата
                                        на всяко успешно и дългосрочно партньорство.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- Какви опаковки произвеждате? -->
                        <div class="accordion-item">

                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button display-5 collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                    aria-controls="collapseTwo">
                                    Какви опаковки произвеждате?
                                </button>
                            </h2>

                            <div id="collapseTwo" class="accordion-collapse collapse" role="tabpanel"
                                aria-labelledby="headingTwo" data-bs-parent="#tv-accordion">

                                <div class="accordion-body">

                                    <p class="mb-3">
                                        Ние сме <strong>производител на широка гама опаковки от велпапе и
                                            микровелпапе</strong>,
                                        предназначени за различни отрасли на промишлеността, търговията,
                                        хранително-вкусовата индустрия и електронната търговия.
                                    </p>

                                    <p class="mb-3">
                                        <strong>Нашата продуктова гама включва:</strong>
                                    </p>

                                    <ul class="mb-3 ps-4" style="list-style-type: disc;">

                                        <li class="mb-2">
                                            <strong>Кашони от трислойно и петслойно велпапе</strong> – за опаковане,
                                            съхранение и транспортиране на различни видове продукти.
                                        </li>

                                        <li class="mb-2">
                                            <strong>Щанцовани кутии и опаковки</strong> – с разнообразни конструкции,
                                            форми и размери.
                                        </li>

                                        <li class="mb-2">
                                            <strong>Кутии за хранителни и сладкарски изделия.</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Касетки за плодове и зеленчуци.</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Подложки за торти, пици и други хранителни изделия.</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Разделители и защитни елементи от велпапе</strong> – за допълнителна
                                            сигурност на продуктите при съхранение и транспортиране.
                                        </li>

                                        <li class="mb-2">
                                            <strong>Опаковки по индивидуален проект</strong> – съобразени със
                                            специфичните
                                            характеристики на Вашия продукт.
                                        </li>

                                    </ul>

                                    <p class="mb-3">
                                        Освен стандартните изделия, представени в нашия онлайн магазин, предлагаме
                                        <strong>изработка на опаковки по индивидуални размери, конструкция
                                            и изисквания на клиента</strong>.
                                    </p>

                                    <p class="mb-3">
                                        Нашата цел е да Ви предложим не просто опаковка, а цялостно, практично и
                                        икономически ефективно решение, което отговаря на потребностите на Вашия бизнес.
                                    </p>

                                    <p class="mb-0">
                                        Ако не откривате търсената от Вас опаковка в нашия продуктов каталог,
                                        <strong>свържете се с нас</strong>. Ще се радваме заедно да разработим
                                        най-подходящото решение за Вашия продукт.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- Може ли опаковката да бъде съобразена с продукта? -->
                        <div class="accordion-item">

                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button display-5 collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                    aria-controls="collapseThree">
                                    Може ли опаковката да бъде съобразена с продукта?
                                </button>
                            </h2>

                            <div id="collapseThree" class="accordion-collapse collapse" role="tabpanel"
                                aria-labelledby="headingThree" data-bs-parent="#tv-accordion">

                                <div class="accordion-body">

                                    <p class="mb-3">
                                        Като производител на опаковки от велпапе и микровелпапе, ние предлагаме
                                        <strong>индивидуални решения, съобразени с Вашите конкретни нужди и
                                            изисквания</strong>.
                                    </p>

                                    <p class="mb-3">
                                        При разработването на всяка опаковка вземаме предвид <strong>размерите, формата,
                                            теглото и спецификата на продукта</strong>, както и условията за неговото
                                        съхранение и транспортиране. Съдействаме при избора на подходящ материал,
                                        конструкция и здравина, за да постигнем оптимален баланс между надеждна защита,
                                        функционалност, представителен външен вид и икономическа ефективност.
                                    </p>

                                    <p class="mb-3">
                                        Независимо дали се нуждаете от <strong>стандартна опаковка с индивидуални
                                            размери
                                            или от нестандартно решение</strong>, ние сме готови да Ви съдействаме.
                                    </p>

                                    <p class="mb-3">
                                        <strong>
                                            Вярваме, че опаковката трябва да бъде съобразена с продукта,
                                            а не продуктът с опаковката.
                                        </strong>
                                    </p>

                                    <p class="mb-0">
                                        Свържете се с нас, за да обсъдим Вашите потребности и заедно да намерим
                                        най-подходящото решение за Вашия бизнес.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- С какъв материал се изработват кашоните? -->
                        <div class="accordion-item">

                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button display-5 collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                    aria-controls="collapseFour">
                                    С какъв материал се изработват кашоните?
                                </button>
                            </h2>

                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                role="tabpanel" data-bs-parent="#tv-accordion">

                                <div class="accordion-body">

                                    <p class="mb-3">
                                        Нашите кашони се изработват от <strong>висококачествено велпапе</strong> –
                                        материал, който съчетава здравина, устойчивост, ниско собствено тегло
                                        и екологичност.
                                    </p>

                                    <p class="mb-3">
                                        В зависимост от предназначението на опаковката и необходимата степен
                                        на защита предлагаме:
                                    </p>

                                    <ul class="mb-3 ps-4" style="list-style-type: disc;">

                                        <li class="mb-2">
                                            <strong>Трислойно велпапе</strong> – подходящо за опаковане, съхранение
                                            и транспортиране на леки и средно тежки продукти.
                                        </li>

                                        <li class="mb-2">
                                            <strong>Петслойно велпапе</strong> – осигурява повишена здравина и
                                            устойчивост
                                            на натоварване, подходящо за по-тежки продукти и по-високи изисквания
                                            при транспортиране.
                                        </li>

                                        <li class="mb-2">
                                            <strong>Микровелпапе</strong> – подходящо за изработка на кутии и опаковки,
                                            при които освен функционалността е важен и представителният търговски вид.
                                        </li>

                                    </ul>

                                    <p class="mb-3">
                                        Велпапето е <strong>рециклируем материал</strong>, който допринася за
                                        отговорното отношение към околната среда.
                                    </p>

                                    <p class="mb-3">
                                        За нас правилният избор на материал е в основата на всяка надеждна
                                        и функционална опаковка.
                                    </p>

                                    <p class="mb-0">
                                        С готовност ще Ви консултираме при избора на най-подходящия материал,
                                        съобразен с характеристиките на Вашия продукт, условията на съхранение
                                        и транспортиране, както и Вашите икономически изисквания.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- Къде да получа оферта? -->
                        <div class="accordion-item">

                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button display-5 collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                                    aria-controls="collapseFive">
                                    Къде да получа оферта?
                                </button>
                            </h2>

                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                                role="tabpanel" data-bs-parent="#tv-accordion">

                                <div class="accordion-body">

                                    <p class="mb-3">
                                        Можете да получите <strong>индивидуална ценова оферта</strong>, като се
                                        свържете с нас чрез формата за контакт на нашия онлайн магазин,
                                        по електронна поща или на посочените телефони.
                                    </p>

                                    <p class="mb-3">
                                        За да Ви изготвим максимално точна и конкурентна оферта, е препоръчително
                                        да ни предоставите следната информация:
                                    </p>

                                    <ul class="mb-3 ps-4" style="list-style-type: disc;">

                                        <li class="mb-2">
                                            <strong>Вид и предназначение на опаковката;</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Необходими размери;</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Предпочитан материал</strong> – трислойно, петслойно велпапе
                                            или микровелпапе;
                                        </li>

                                        <li class="mb-2">
                                            <strong>Необходимо количество;</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Специфични изисквания към конструкцията и здравината;</strong>
                                        </li>

                                        <li class="mb-2">
                                            <strong>Място и предпочитан срок на доставка.</strong>
                                        </li>

                                    </ul>

                                    <p class="mb-3">
                                        В случай че не сте сигурни какъв вид опаковка е най-подходящ за Вашия продукт,
                                        нашият екип с готовност ще Ви консултира и ще Ви съдейства при избора.
                                    </p>

                                    <p class="mb-3">
                                        Всяко запитване разглеждаме индивидуално, като се стремим да предложим
                                        <strong>оптимално съотношение между качество, функционалност и цена</strong>.
                                    </p>

                                    <p class="mb-3">
                                        За нас всяко запитване е възможност за начало на успешно
                                        и дългосрочно партньорство.
                                    </p>

                                    <p class="mb-0">
                                        <strong>
                                            Очакваме Вашите запитвания и с удоволствие ще Ви предложим решение,
                                            съобразено с потребностите на Вашия бизнес.
                                        </strong>
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- FAQ Section End -->

    <!-- Blog Section Start -->
    <section class="blog-sec sec-padding bg-shade">
        <div class="container">
            <div class="d-sm-flex justify-content-between align-items-center">
                <div class="sec-intro mb-0"><span class="sub-title2 fadeInUp single">Полезна информация</span>
                    <h2 class="sec-title">Изберете опаковка според продукта</h2>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-primary fadeInUp">Свържете се с нас <i
                        class="fa fa-arrow-right"></i><span></span></a>
            </div>
            <div class="row justify-content-md-center gy-4 mt-5">
                <div class="col-xl-4 col-md-6 fadeInUp" data-delay=".2">
                    <article class="blog-entry2 bg-info round">
                        <div class="blog-thumb"><a href="#materiali"><img
                                    src="/assets/images/welcome/purva-products.jpg?v={{ filemtime(public_path('assets/images/welcome/purva-products.jpg')) }}"
                                    alt="Видове велпапе за кашони и опаковки" class="img-fluid"></a></div>
                        <div class="blog-inner">
                            <div class="blog-meta d-flex gap-4">
                                {{-- <span><i class="fa-regular fa-lightbulb"></i>
                                    Материали</span> --}}
                            </div>
                            <h3 class="display-4"><a href="{{ route('materials')  }}">Видове велпапе и приложение</a></h3>
                            <div class="blog-footer border-top">
                                <a href="{{ route('materials')  }}" class="link-btn">Научете повече
                                    <i class="fa-solid fa-circle-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                </div>
                <div class="col-xl-4 col-md-6 fadeInUp" data-delay=".4">
                    <article class="blog-entry2 bg-info round">
                        <div class="blog-thumb"><a href="{{ route('shop.index') }}"><img
                                    src="/assets/images/welcome/vtora-products.jpg?v={{ filemtime(public_path('assets/images/welcome/vtora-products.jpg')) }}"
                                    alt="Транспортни картонени кашони" class="img-fluid"></a></div>
                        <div class="blog-inner">
                            <div class="blog-meta d-flex gap-4">
                                {{-- <span><i class="fa-regular fa-box"></i>
                                    Продукти</span> --}}
                            </div>
                            <h3 class="display-4"><a href="{{ route('shop.index') }}">Как да изберете транспортен кашон</a></h3>
                            <div class="blog-footer border-top"><a href="{{ route('shop.index') }}" class="link-btn">Разгледайте
                                    продуктите <i class="fa-solid fa-circle-arrow-right"></i></a></div>
                        </div>
                    </article>
                </div>
                <div class="col-xl-4 col-md-6 fadeInUp" data-delay=".6">
                    <article class="blog-entry2 bg-info round">
                        <div class="blog-thumb"><a href="{{ route('contact') }}"><img
                                    src="/assets/images/welcome/treta-products.jpg?v={{ filemtime(public_path('assets/images/welcome/treta-products.jpg')) }}"
                                    alt="Опаковки от велпапе по заявка" class="img-fluid"></a></div>
                        <div class="blog-inner">
                            <div class="blog-meta d-flex gap-4">
                                {{-- <span><i class="fa-regular fa-comments"></i>
                                    Запитвания</span> --}}
                            </div>
                            <h3 class="display-4"><a href="{{ route('contact') }}">Нуждаете се от опаковки за ваш
                                    продукт?</a></h3>
                            <div class="blog-footer border-top"><a href="{{ route('contact') }}"
                                    class="link-btn">Обсъдете нуждите
                                    си <i class="fa-solid fa-circle-arrow-right"></i></a></div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Section End -->


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initProductsSlider();
            initLazyVideos();
        });


        function initProductsSlider() {
            const productsSplide = document.getElementById('productsSplide');

            if (!productsSplide || typeof Splide === 'undefined') {
                return;
            }

            const productsSlider = new Splide(productsSplide, {
                type: 'loop',
                perPage: 4,
                perMove: 1,
                gap: '20px',
                arrows: false,
                pagination: false,
                autoplay: true,
                interval: 4500,
                pauseOnHover: true,
                pauseOnFocus: true,
                speed: 700,
                breakpoints: {
                    1200: {
                        perPage: 3
                    },
                    991: {
                        perPage: 2
                    },
                    575: {
                        perPage: 1
                    }
                }
            });

            productsSlider.mount();

            const previousButton = document.querySelector(
                '.header-slider-nav .product-slider-prev'
            );

            const nextButton = document.querySelector(
                '.header-slider-nav .product-slider-next'
            );

            if (previousButton) {
                previousButton.addEventListener('click', function() {
                    productsSlider.go('<');
                });
            }

            if (nextButton) {
                nextButton.addEventListener('click', function() {
                    productsSlider.go('>');
                });
            }
        }
    </script>

</x-frontend>
