<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Dashboard Login</title>
    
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

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }} " rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    
    <!-- FontAwesome bootsrtap -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />

    <script
        src="https://code.jquery.com/jquery-3.7.1.slim.js"
        integrity="sha256-UgvvN8vBkgO0luPSUl2s8TIlOSYRoGFAX4jlCIm9Adc="
        crossorigin="anonymous">
    </script>

    <style>

        .form-item {
            position: relative;
            margin: 5px 0;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            z-index: 2;
        }

        .password-wrapper input {
            padding-right: 40px; /* กันตัวอักษรชนไอคอน */
        }

    </style>

</head>

<body>

    <main>
        <div class="container">

            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-2">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            
                            <!-- End Logo -->

                            <div class="card mb-3">
                                <div class="card-body">

                                    <div class="d-flex justify-content-center">
                                        <img src="{{ asset('/images/dashboard-logo.png') }}" 
                                            class="mx-auto my-auto d-block width-100 card-img-top pb-2" 
                                            style="min-width: 30%; max-width: 50%; padding-top: 2rem;">
                                    </div>

                                    <div class="pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">ในกรณีเข้าสู่ระบบครั้งแรก</h5>
                                        <p class="text-center pb-0 fs-5">
                                            ต้องเปลี่ยนรหัสผ่านใหม่เป็นรหัสผ่านของผู้ใช้ตั้งค่าเอง
                                        </p>
                                    </div>

                                    @if (count($errors) > 0)
                                        <div class="container-fulid text-center">
                                            @foreach ($errors->all() as $error)
                                                <h5 class="ml-3 text-danger">Login failed {{ $error }} </h5>
                                            @endforeach 
                                        </div>
                                    @endif

                                    <form class="row g-3 p-3" role="form" method="POST" action="{{ route('password.force.update') }}">

                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                        <div class="col-12 form-item">
                                            <label class="form-label">ตั้งรหัสผ่านใหม่ (อย่างน้อย 6 ตัวอักษร)</label>

                                            <div class="password-wrapper">
                                                <input type="password"
                                                    name="password"
                                                    class="form-control"
                                                    id="password"
                                                    placeholder="กรอกตัวหนังสือหรือตัวเลข (อย่างน้อย 6 ตัวอักษร)"
                                                    required autocomplete="off">

                                                <span class="toggle-password" data-target="password">
                                                    <i class="fas fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>

                                         <div class="col-12 form-item">

                                            <label for="yourPassword" class="form-label">ยืนยันรหัสผ่านใหม่ (อย่างน้อย 6 ตัวอักษร)</label>
                                            
                                            <div class="form-item">
                                                <div class="password-wrapper">
                                                    <input type="password" name="password_confirmation" class="form-control" id="confirmPassword"
                                                        placeholder="กรอกตัวหนังสือหรือตัวเลข (อย่างน้อย 6 ตัวอักษร)"
                                                        required autocomplete="off"
                                                    />
                                                    <span class="toggle-password" data-target="confirmPassword">
                                                        <i class="fas fa-eye-slash"></i>
                                                    </span>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-12" style="padding-bottom: 2rem;">
                                            <button class="btn btn-login w-100 mt-3" type="submit">บันทึกรหัสผ่านใหม่</button>
                                        </div>

                                    </form>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main><!-- End #main -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }} " rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }} " rel="stylesheet">


    <!-- Template Main JS File -->
    <script src="{{ asset('assets/js/main.js') }} "></script>



    <script>    

        document.addEventListener('DOMContentLoaded', function () {

            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            const form = document.querySelector('form');

            /* Toggle password ทั้งสองช่อง */
            document.querySelectorAll('.toggle-password').forEach(function (toggle) {

                const inputId = toggle.getAttribute('data-target');
                const input = document.getElementById(inputId);
                const icon = toggle.querySelector('i');

                toggle.style.display = 'none';

                toggle.addEventListener('click', function () {
                    const type = input.type === 'password' ? 'text' : 'password';
                    input.type = type;

                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });

                input.addEventListener('input', function () {
                    toggle.style.display = input.value.length > 0 ? 'block' : 'none';
                });
            });

            function validatePassword() {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity('รหัสผ่านไม่ตรงกัน');
                } else {
                    confirmPassword.setCustomValidity('');
                }
            }

            password.addEventListener('keyup', validatePassword);
            confirmPassword.addEventListener('keyup', validatePassword);

            // ป้องกัน submit ซ้ำอีกชั้น
            form.addEventListener('submit', function (e) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน');
                }
            });

        });
    </script>

</body>

</html>