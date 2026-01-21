<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Dashboard</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    
    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }} " rel="stylesheet">

    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Kanit&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai+Looped:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Thai:wght@100..900&display=swap" rel="stylesheet"> --}}

    <!--  c3 chart -->
 	<link href="https://cdnjs.cloudflare.com/ajax/libs/c3/0.7.1/c3.min.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/d3/3.5.5/d3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/c3/0.4.10/c3.min.js"></script>

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/css/loading.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/menu.css') }} " rel="stylesheet">

    @yield('css')

</head>

<body>

    @include('layouts.preloader')

    @include('layouts.headerNoAuth')

    <main id="main" class="main">
        @yield('content')
    </main>
    <!-- End #main -->

    @include('layouts.footer')

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }} "></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }} "></script>
    <script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }} "></script>
    <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }} "></script>
    <script src="{{ asset('assets/vendor/quill/quill.min.js') }} "></script>
    {{-- <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }} "></script>
    <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }} "></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }} "></script> --}}

    <!-- Template Main JS File -->
    <script src="{{ asset('assets/js/main.js') }} "></script>

    <!-- jQuery -->
    {{-- <script src="{{ asset( 'assets/vendor/jquery/jquery-2.1.4.min.js') }}"></script> --}}
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    @yield('script')

    <script>

		/* ====================
			Preloader
		======================= */
		window.onload = function () {
			window.setTimeout(fadeout, 300);
		}

		function fadeout() {
			document.querySelector('.preloader').style.opacity = '0';
			document.querySelector('.preloader').style.display = 'none';
		}

	

	</script>

    </body>

   

</html>