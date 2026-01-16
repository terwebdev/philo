<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>User Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    

    <style>
        body {
            background-color: #F4F7FE;
        }

        /* บังคับ backdrop เต็ม viewport */
        .modal-backdrop {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
        }

        /* ป้องกันปัญหา modal อิง container */
        .modal {
            position: fixed;
            inset: 0;
        }

        .topic-first {
            color: #1e9728;
            font-size: 1.7rem;
            font-weight: 600;
        }

        .topic {
            color: #1e9728;
            font-size: 1.25rem;
            font-weight: 600;
        }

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

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid px-4">
            <!-- Logo (ซ้าย) -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/dashboard-logo.png') }}" style="max-width: 30%">
            </a>

            <!-- Logout (ขวา) -->
            <div class="ms-auto">
                <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}" 
                    onclick="
                    event.preventDefault();
                    document.getElementById('logout-form').submit();">
                    <span>Sign Out</span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                </a>
            </div>
        </div>
    </nav>
    

    <div class="container py-5 text-center">
        

        <h4 class="fw-bold pt-1 topic text-start text-md-center">
            ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศประจำปีบัญชี 2568
        </h4>
        
        <h2 class="mt-3 text-dark fw-bold">Users Admin</h2>

        <div id="successMessage" class="alert alert-success" style="display:none;"></div>
        <div id="errorMessage" class="alert alert-danger" style="display:none;"></div>

        <div class="d-flex justify-content-center mt-3">

            <table class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ชื่อ</th>
                        <th style="width: 25%">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->username }}</td>
                        
                        <td>
                            <button type="button" 
                                    class="btn btn-outline-success btn-sm btn-change-pw" 
                                    data-id="{{ $user->id }}" 
                                    data-name="{{ $user->username }}">
                                เปลี่ยนรหัสผ่าน
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

<!-- ================= MODAL (อยู่นอก container) ================= -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="ajaxPwForm" method="POST" action="{{ route('admin.users.change-password', '__ID__') }}">
                    {{ csrf_field() }}
                    <input type="hidden" id="modal_user_id">
                    
                    <div class="modal-header">
                        <h5 class="modal-title">เปลี่ยนรหัสผ่าน: <span id="modal_user_name"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" id="errorBox">
                        </div>

                        <div class="col-12 form-item">
                            <label class="form-label">ตั้งรหัสผ่านใหม่</label>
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
                            <label for="yourPassword" class="form-label">ยืนยันรหัสผ่านใหม่</label>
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

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">บันทึกการเปลี่ยนแปลง</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
<!-- ============================================================ -->

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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

        $(document).ready(function() {
            // 1. เมื่อกดปุ่มเปลี่ยนรหัสผ่าน
            $('.btn-change-pw').on('click', function() {

                $('#successMessage').hide()
                $('#errorMessage').hide()
                
                let id = $(this).data('id');
                let name = $(this).data('name');

                // เซ็ตค่าลงใน Modal
                $('#modal_user_id').val(id);
                $('#modal_user_name').text(name);
                
                // ล้างค่าเก่าในฟอร์ม (ถ้ามี)
                $('#errorBox').addClass('d-none').html('');
                $('#ajaxPwForm')[0].reset();

                // เปิด Modal
                $('#passwordModal').modal('show');
            });

            // 2. เมื่อกดยืนยันใน Modal (Ajax)
            $('#ajaxPwForm').on('submit', function(e) {

                e.preventDefault();
                $('#successMessage').hide()
                $('#errorMessage').hide()

                let form = $(this);
                let userId = $('#modal_user_id').val();
                 ///// must see
                let url = form.attr('action').replace('__ID__', userId);
                let errorBox = $('#errorBox');

                console.log(url)

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        password: $('#password').val(),
                        password_confirmation: $('#confirmPassword').val()
                    },
                    beforeSend: function() {
                        errorBox.addClass('d-none').html('');
                    },
                    success: function(res) {

                        $('#passwordModal').modal('hide')

                        $('#successMessage')
                            .text(res.message)
                            .fadeIn();
                        form.trigger('reset');
                        
                    },
                    error: function (xhr) {

                        $('#passwordModal').modal('hide')

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let msg = '';

                            $.each(errors, function (key, value) {
                                msg += value[0] + '<br>';
                            });

                            $('#errorMessage')
                                .html(msg)
                                .fadeIn();
                        } else {
                            $('#errorMessage')
                                .text('เกิดข้อผิดพลาดในระบบ')
                                .fadeIn();
                        }
                    }
                });



            });
        });

    </script>  
</body>
</html>
