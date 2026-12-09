<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:image" content="https://reluxtop.com/assets/images/welcome/2149128335.jpg?v={{ filemtime(public_path('assets/images/welcome/2149128335.jpg')) }}">

    @yield('SEO')


    <!-- Favicon -->
    <link rel="icon" sizes="180x180"
        href="{{ asset('assets/images/favicon/favicon-yukon.png') }}?v={{ filemtime(public_path('assets/images/favicon/favicon-yukon.png')) }}">
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css">
    <!-- Choices.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ filemtime(public_path('assets/css/bootstrap.min.css')) }}">
    <!-- Jarallax CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/jarallax.min.css') }}?v={{ filemtime(public_path('assets/css/jarallax.min.css')) }}">
    <!-- Nice Select CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/nice-select.css') }}?v={{ filemtime(public_path('assets/css/nice-select.css')) }}">
    <!-- Splide CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <!-- Main Template CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
    <!-- Main Shop CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/shop.css') }}?v={{ filemtime(public_path('assets/css/shop.css')) }}">
    <!-- Main Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}?v={{ filemtime(public_path('assets/css/custom.css')) }}">
    <!-- Main Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/catalog.css') }}?v={{ filemtime(public_path('assets/css/catalog.css')) }}">

    <link rel="stylesheet" href="{{ asset('assets/css/machines.css') }}?v={{ filemtime(public_path('assets/css/machines.css')) }}">

    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}?v={{ filemtime(public_path('assets/css/checkout.css')) }}">

    {{-- <link href="/assets/css/tom-select.css?v={{ filemtime(public_path('assets/css/tom-select.css')) }}" rel="stylesheet"> --}}


    <link rel="stylesheet" href="https://unpkg.com/slim-select@4.6.2/dist/slimselect.css">

    <script src="https://unpkg.com/slim-select@4.6.2/dist/slimselect.js"></script>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.6.2/dist/js/tom-select.complete.min.js"></script>



    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}?v={{ filemtime(public_path('assets/js/jquery-3.7.1.min.js')) }}"></script>

</head>

<body class="font-sans antialiased">

    <div class="wrapper bg--shaft">

        @include('layouts.partials.frontend.header')

        <main>
            {{ $slot }}
        </main>

        @include('layouts.partials.frontend.footer')

    </div>

    <!-- Cookies Modal -->
    <div class="cookies__modal shadow">

        <img class="cookies" src="{{ asset('assets/images/cookie.webp') }}?v={{ filemtime(public_path('assets/images/cookie.webp')) }}" alt="Бисквитки">

        <div>
            <p>
                <strong>ЮКОН ООД</strong> използва бисквитки за по-добро и
                персонализирано потребителско изживяване.
            </p>

            <div class="d-flex gap-4 justify-content-center mt-30">
                <button id="acceptBtn" type="button">
                    Добре, разбрах
                </button>
            </div>
        </div>

    </div>




    <!-- jQuery Marquee -->
    <script
        src="{{ asset('assets/js/jquery.marquee.min.js') }}?v={{ filemtime(public_path('assets/js/jquery.marquee.min.js')) }}">
    </script>

    <!-- jQuery Nice Select -->
    <script
        src="{{ asset('assets/js/jquery.nice-select.min.js') }}?v={{ filemtime(public_path('assets/js/jquery.nice-select.min.js')) }}">
    </script>

    <!-- Bootstrap Datepicker -->
    <script
        src="{{ asset('assets/js/bootstrap-datepicker.js') }}?v={{ filemtime(public_path('assets/js/bootstrap-datepicker.js')) }}">
    </script>

    <!-- Bootstrap Datepicker -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}?v={{ filemtime(public_path('assets/js/bootstrap.bundle.min.js')) }}"></script>


    <!-- Choices.js -->
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <!-- Splide JS -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

    <!-- Form JS -->
    <script src="{{ asset('assets/js/custom-codes.js') }}?v={{ filemtime(public_path('assets/js/custom-codes.js')) }}"></script>


    <!-- ======================================= -->
    <!-- CUSTOM INITIALIZATION -->
    <!-- ======================================= -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initializeFancybox();
            initLazyVideos();
            // initializeChoicesJS();

            new SlimSelect({
                select: '#city'
            });
            new SlimSelect({
                select: '#ekont_office_list'
            });
            new SlimSelect({
                select: '#speedy_office_list'
            });

            new SlimSelect({
                select: '#pigeon_office_list'
            });
        });

        function initializeFancybox() {
            if (typeof Fancybox === 'undefined') {
                return;
            }

            Fancybox.bind('[data-fancybox]', {});
        }

          function initLazyVideos() {
            const videoWrappers = document.querySelectorAll('.packaging-video');

            if (!videoWrappers.length) {
                return;
            }

            videoWrappers.forEach(function(wrapper) {
                const video = wrapper.querySelector('.lazy-video');
                const playButton = wrapper.querySelector('.packaging-video-play');

                if (!video || !playButton) {
                    return;
                }

                playButton.addEventListener('click', async function() {
                    const source = video.querySelector('source[data-src]');

                    if (source) {
                        source.src = source.dataset.src;
                        source.removeAttribute('data-src');

                        video.load();
                    }

                    try {
                        await video.play();
                    } catch (error) {
                        console.error('Video playback failed:', error);
                    }
                });

                video.addEventListener('play', function() {
                    playButton.classList.add('is-hidden');

                    document.querySelectorAll('.packaging-video video').forEach(function(otherVideo) {
                        if (otherVideo !== video) {
                            otherVideo.pause();
                        }
                    });
                });

                video.addEventListener('pause', function() {
                    playButton.classList.remove('is-hidden');
                });

                video.addEventListener('ended', function() {
                    playButton.classList.remove('is-hidden');
                });
            });
        }


    </script>



</body>

</html>
