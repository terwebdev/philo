@extends('layouts.main' )

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
     
    <link href="{{ asset('assets/css/report.css') }} " rel="stylesheet">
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


        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .dataTables_filter {
            float: left !important;
            text-align: left !important;
            width: auto;
        }

        .dataTables_filter label {
            justify-content: flex-start !important;
        }

        .dataTables_filter input {
            margin-left: 0 !important; /* เอา margin ซ้ายออก */
            margin-right: 10px;
            width: 450px !important; /* ความยาวช่องค้นหา */
            border-radius: 10px !important;
            background-color: #ffffff;
            border: 1px solid #c9c9c9 !important;
            padding: 10px 15px !important;
        }

        .dataTables_filter input:focus {
            width: 450px !important; /* ขยายเมื่อพิมพ์ */
            border-color: #0d6efd !important;
        }

        /* ปรับแต่งช่อง Show Rows (Length Menu) */
        .dataTables_length select {
            border-radius: 8px !important;
            padding: 8px 30px 8px 12px !important;
            border: 1px solid #dee2e6 !important;
        }

        table.dataTable thead th {
            background-color: #f1f5f9;
            text-transform: uppercase;
            font-size: 1.0rem;
            letter-spacing: 0.05em;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 15px !important;
            text-align: start;
            
        }

        table.dataTable td {
            padding: 12px 15px !important;
            vertical-align: middle;
            text-align: start;
        }

        /* Custom Pagination */
        .page-item.active .page-link {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .form-control {
            padding: 0.6rem 1rem;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            transition: all 0.2s ease-in-out;
        }

        .form-control:focus {
            border-color: #10b981; /* สีเขียวตามธีมของคุณ */
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

    </style>
@endsection


@section('content')

    <div class="container">
        <div class="card p-5 text-center">
            <h4 class="fw-bold pt-1 topic text-start text-md-center">
                ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศประจำปีบัญชี 2568
            </h4>
            <h2 class="mt-3 text-dark fw-bold">Users Management</h2>
            <div id="successMessage" class="alert alert-success" style="display:none;"></div>
            <div id="errorMessage" class="alert alert-danger" style="display:none;"></div>

            <div class="mt-3">
                <div class="table-responsive">

                    <table class="table table-hover align-middle w-100" id="userTable">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>หน่วยงาน</th>
                                <th style="width: 25%">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($info['users'] as $user)
                                <tr>
                                    <td>{{ $user->username }}</td>
                                    <td>
                                        @if($user->branch) 
                                            {{ $user->branch->division_name }} 
                                        @else
                                            ไม่มีสาขา
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-outline-success btn-sm btn-change-pw"
                                                data-org="{{ $user->branch->division_name }}" 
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
        </div>
    </div>

   
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="ajaxPwForm" method="POST" action="{{ route('admin.users.change-password', '__ID__') }}">
                    {{ csrf_field() }}
                    <input type="hidden" id="modal_user_id">
                    
                    <div class="modal-header">
                        <p class="text-success fw-bold">เปลี่ยนรหัสผ่านของ: <span id="modal_org_name"></span></p>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger d-none" id="errorBox">
                        </div>


                        <div class="col-12 form-item mb-3">
                            <label class="form-label">Username</label>
                            <div class="">
                                <input type="text"
                                    name="username"
                                    class="form-control"
                                    id="inputUsername"
                                    required autocomplete="off">
                            </div>
                        </div>

                      

                        <div class="col-12 form-item mb-3">
                            <label class="form-label">New Password</label>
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

                        <hr class="my-4 opacity-75">

                        <div class="col-12 form-item">
                            <label for="yourPassword" class="form-label">Confirm Password</label>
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

                    {{-- <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">บันทึกการเปลี่ยนแปลง Username และ Password</button>
                    </div> --}}

                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="submit" class="btn btn-success btn-save-change w-100 shadow-sm">
                            <i class="fas fa-save me-2"></i> บันทึกการเปลี่ยนแปลงข้อมูล
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
  

    <!-- Bootstrap 5 JS -->
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#userTable').DataTable({
                "language": {
                    "search": "", // ลบคำว่า "Search:" ออกเพื่อให้ดูสะอาด
                    "searchPlaceholder": "ค้นหาข้อมูลที่นี่...",
                    "lengthMenu": "_MENU_ รายการต่อหน้า",
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/th.json" // โหลดภาษาไทยอัตโนมัติ
                },
                "pageLength": 50,
                "order": [[0, 'desc']],
                "dom": '<"d-flex flex-row-reverse justify-content-between align-items-center mb-4"lf>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
                
            });
        });
    </script>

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

    <script>

        $(document).ready(function() {
            // 1. เมื่อกดปุ่มเปลี่ยนรหัสผ่าน
            $('.btn-change-pw').on('click', function() {

                // $('#ajaxPwForm')[0].reset();
                $('#errorBox').addClass('d-none').html('');
                $('#successMessage').hide();
                $('#errorMessage').hide();

                let id = $(this).data('id');
                let userName = $(this).data('name');
                let orgName = $(this).data('org');
                

                // เซ็ตค่าลงใน Modal
                $('#modal_user_id').val(id);
                $('#inputUsername').val(userName);
                $('#modal_org_name').text(orgName);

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
                        username: $('#inputUsername').val(),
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

                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                        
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

@endsection