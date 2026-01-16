@extends('layouts.main' )

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
 <style>
        body {
            background-color: #F4F7FE;
        
        }

        /* @media only screen and (max-width: 600px) {
            body {
                font-size: 0.8rem !important;
            }
        } */

        .apexcharts-menu-icon {
            display: none;
        }

        .topic-first {
            color: #1e9728;
            font-size: 2.2rem;
            font-weight: 600;
        }

        .topic {
            color: #1e9728;
            font-size: 1.7rem;
            font-weight: 600;
        }


        span.text-progress {
            color: #1e9728;
            font-weight: 600;
        }

        td.text-progress {
            color: #1e9728;
            font-weight: 600;
        }

        td.text-percent {
            font-size: 14px;
        }

        .accordion-button {
            font-size: 32px;
            color: #1e9728;
        }

        th.th2 {
            background-color: #283f7e;
            color: #ffffff;
        }

        td.td-total {
            background-color: #1e9728;
            color: #ffffff;
            font-weight: 700;
        }

        a.text-modal {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }

        a.text-modal:hover {
            color: #1e9728;
            text-decoration: none;
            cursor: pointer;
        }

        td.red-row {
            color: #1e9728;
        }
        
        .hamburger-grid{
            display: grid;
            grid-template-columns: 20rem 1fr;
            gap: 1rem;
            width: 100vw;
        }

        
        .sidenav {
            width: 0;
            overflow: hidden;
            transition: 0.3s;
        }

        .sidenav.open {
            display: grid;
            width: 95vw;
            background-color: rgb(10, 38, 120);
            color: white;
            position: relative;
            padding: 2rem;
            border-radius: 1rem;
            z-index: 99;
            align-items: flex-start;
        }

        .sidenav .first-row {
            grid-column: 1 / -1; 
            order: 99; 
            column-span: 4;
        }

        #btnToggleNav{
            border: none;
            background: transparent;
            font-size: 1.5rem;
        }

        .sidenav ul li {
            padding: 8px 12px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .sidenav ul li:hover {
            background: rgb(21, 57, 165);
        }

        .first-row a{
            color: white;
        }
        .sub-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .25s ease-out;
            margin-left: 18px;
            padding-left: 6px;
            border-left: 2px solid #ddd;
        }

        .sub-menu a{
            color: white;
        }

        .sub-toggle {
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sub-icon {
            font-size: 1rem;
            transition: .25s;
        }

        .sub-toggle.open .sub-icon {
            transform: rotate(90deg);
        }

        .sub-item:hover {
            text-decoration: underline;
            cursor: pointer;
        }

        .col-4{
            display: grid;
            width: 100%;
            gap: 1rem;
        }

        table tr {
            font-weight: 500;
        }

        td.show-success {
            background-color: #F0FFF4;
        }

        @media (min-width: 576px) { 
            .sidenav.open {
                grid-template-columns: 1fr;
                
            }
            
         }
        @media (min-width: 768px) { 
            .sidenav.open {
                grid-template-columns: repeat(2,1fr);
            }
            .col-4{
                    grid-template-columns: repeat(2,1fr);
                }
        }
        @media (min-width: 992px) { 
            .sidenav.open {
                grid-template-columns: repeat(3,1fr);
            }
            .col-4{
                    grid-template-columns: repeat(3,1fr);
                }
            }
            @media (min-width: 1200px) { 
            .sidenav.open {
                grid-template-columns: repeat(4,1fr);
            }
            .col-4{
                    grid-template-columns: repeat(4,1fr);
                }
        }
    </style>

@endsection
<script>
document.addEventListener("DOMContentLoaded", function () {

    const toggles = document.querySelectorAll(".sub-toggle");

    toggles.forEach(toggle => {
        const parent = toggle.parentElement;
        const subMenu = parent.querySelector(".sub-menu");

        if (!subMenu) return;

        toggle.addEventListener("click", function(e) {
            e.stopPropagation();

            toggles.forEach(other => {
                const otherMenu = other.parentElement.querySelector(".sub-menu");
                if (other !== toggle && otherMenu) {
                    otherMenu.style.maxHeight = null;
                    other.classList.remove("open");
                }
            });

            if (subMenu.style.maxHeight) {
                subMenu.style.maxHeight = null;
                toggle.classList.remove("open");
            } else {
                subMenu.style.maxHeight = subMenu.scrollHeight + "px";
                toggle.classList.add("open");
            }
        });
    });
});
</script>


@section('content')

    {{-- <div class="pagetitle text-center d-none d-md-block">
        <div class="topic-first">
            <h2>
                ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศ
                
            </h2>
            <h2>
                ประจำปีบัญชี 2568
            </h2>
            <h5>
                @php
                    $month_th = [
                        "01"=>"ม.ค.","02"=>"ก.พ.","03"=>"มี.ค.","04"=>"เม.ย.","05"=>"พ.ค.","06"=>"มิ.ย.",
                        "07"=>"ก.ค.","08"=>"ส.ค.","09"=>"ก.ย.","10"=>"ต.ค.","11"=>"พ.ย.","12"=>"ธ.ค."
                    ];

                    $d = date("d");
                    $m = $month_th[date("m")];
                    $y = date("Y") + 543;

                    $lastUpdated = "$d $m $y";
                @endphp
                ข้อมูล ณ วันที่ {{ $lastUpdated }}
            </h5> 
        </div>
       
    </div> --}}

    @include('dashboard.mockup.title')

    @include('dashboard.mockup.menus')

    <section class="section dashboard">

        <div class="row g-3">
            <div class="col-xl-12">
                <div class="bg-white mb-4 rounded-2 overflow-x-auto">

                    <div class="d-none d-md-block">
                        <div class="card-body">
                            <h3 class="text-center pt-5 pb-3 topic">
                                {{ $branch_id }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>



    </section>

    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>

    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap5.min.js"></script>
    <script>
        const nav = document.getElementById("sideNav");
        const btn = document.getElementById("btnToggleNav");

        btn.addEventListener("click", () => {
            nav.classList.toggle("open");
        });

        // ปิดเมื่อกดพื้นที่นอกเมนู
        document.addEventListener("click", e => {
            if (!nav.contains(e.target) && !btn.contains(e.target)) {
                nav.classList.remove("open");
            }
        });
        </script>


@endsection