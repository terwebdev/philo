@extends('layouts.mainNoAuth' )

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

                /* #btnToggleNav{
                    border: none;
                    background: transparent;
                    font-size: 1.5rem;
                } */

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

            .custom-table-header th {
                /* อนุญาตให้ข้อความขึ้นบรรทัดใหม่ตามปกติ */
                white-space: normal; 
                
                /* อนุญาตให้คำที่ยาวมากๆ ถูกตัดได้ เพื่อไม่ให้ล้นออกไปนอกคอลัมน์ */
                word-break: break-word; 
                
                /* กำหนดความกว้างต่ำสุดของคอลัมน์ถ้าจำเป็น (ไม่บังคับ) */
                min-width: 100px; 
                
                /* ปรับ padding บน/ล่าง ให้ header ดูดีขึ้น (ไม่บังคับ) */
                padding-top: 0.75rem;
                padding-bottom: 0.75rem;
            }

           
            @keyframes pulse-scroll {
                0% { opacity: 1; }
                50% { opacity: 0.5; } /* ลดความทึบแสงลงครึ่งหนึ่ง */
                100% { opacity: 1; }
            }

            /* ------------------------------------ */
            /* CSS สำหรับ Scroll Indicator */
            /* ------------------------------------ */
            .table-container {
                position: relative; 
            }

            .scroll-indicator {
                /* สไตล์เดิม */
                background-color: #272f3b; 
                color: white;
                padding: 0.3rem 0.8rem; /* ลด padding เล็กน้อย */
                font-size: 0.8rem;
                z-index: 10;
                display: none; /* ซ่อนโดยค่าเริ่มต้น */
                opacity: 0.9;
                
                /* ใช้ Animation ที่สร้างขึ้น */
                animation: pulse-scroll 1.5s infinite; /* 1.5 วินาที, วนซ้ำไม่สิ้นสุด */
            }

           .top-indicator {
                position: absolute;
                /* เลื่อนขึ้นเหนือขอบตาราง */
                top: -10px; 
                
                /* *** เปลี่ยนจาก right: 0 เป็น left: 0 *** */
                left: 0; 
                
                /* ปรับขอบโค้งและจัดข้อความ */
                border-radius: 0.25rem; 
                text-align: center;
            }

             table tr {
                font-weight: 500;
            }

            td.show-success {
                background-color: #F0FFF4;
            }

            /* แสดง indicator เมื่อหน้าจอมีขนาดเล็กเท่านั้น */
            @media (max-width: 768px) {
                .scroll-indicator {
                    display: block;
                }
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

    @include('dashboard.mockup.title')

    @include('dashboard.mockup.menus')

    <section class="section dashboard">

        <div>
            <div class="row g-3">

                <div class="col-12 col-lg-4">
                    <div class="bg-white mb-4 rounded-2">
                        <div class="card-body">
                            <div class="topic-first pt-5 pb-5 ">
                                <h3 class="text-center topic d-none d-md-block">
                                    ผลการตอบกลับโดยรวม
                                </h3>
                                <h3 class="text-center topic d-block d-md-none">
                                    ผลการตอบกลับ<br/>โดยรวม
                                </h3>
                            </div>
                            
                            @include('mockup.donutOverall',  [
                                'data' => $donutOverall,
                            ])
                            <h3 class="text-center pt-5">
                                จำนวนทั้งหมด
                            </h3>
                            <h3 class="text-center pb-5">
                                <span style="font-weight: 700; color: #1e9728;">{{ number_format($dataOverAllSuccess) }} </span> / {{ number_format($dataOverAllTarget) }} ราย
                            </h3>

                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-lg-8">

                    <div class="d-none d-md-block">
                        <div class="bg-white mb-4 rounded-2 overflow-x-auto">
                            <div class="card-body">
                                <h3 class="text-center pt-5 pb-3 topic">
                                    ผลการเก็บข้อมูลจำแนกรายภาค
                                </h3>
                                <div class="row g-0">
                                    <div class="table-responsive">
                                        <table id="tableSub1" class="table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th>ชื่อหน่วยงาน</th>
                                                    <th class="text-center">จำนวนพนักงาน</th>
                                                    <th class="text-center">จำนวนที่ดำเนินการแล้ว</th>
                                                    <th>เปอร์เซ็นต์</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ($groupMain as $key => $item)

                                                    @php

                                                        $percent = $item->target > 0 
                                                            ? round(($item->success / $item->target) * 100, 2) 
                                                            : 0.00;
                                                        $rowClass = ($percent < 100) ? 'red-row' : ''; 

                                                    @endphp

                                                    <tr style="font-weight: 500;">
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $item->group_name }}</td>
                                                        <td class="text-center">{{ number_format($item->target) }}</td>
                                                        <td class="text-center {{ $rowClass }}">{{ number_format($item->success) }}</td>
                                                        <td class="d-block d-md-table-cell">
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar" role="progressbar"
                                                                    style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%; font-size: 20px;"
                                                                    aria-valuenow="{{ number_format((( $dataOverAllSuccess / $item->target ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-left pt-3 text-percent {{ $rowClass }}">
                                                            @if (number_format(($item->success / $item->target) * 100, 2) == 100.0)
                                                                <span>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </span>
                                                            @else
                                                                <sapn>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </sapn>
                                                            @endif
                                                        </td>
                                                    </tr>

                                                @endforeach

                                                <tr style="font-weight: 500; font-size: 1.2em">

                                                    <td colspan="2" class="text-center">
                                                        <strong>รวมทั้งหมด</strong>
                                                    </td>
                                                    <td class="text-center"><strong>{{ number_format($dataOverAllTarget) }}</strong></td>
                                                    <td class="text-center text-success"><strong>{{ number_format($dataOverAllSuccess) }}</strong></td>
                                                    
                                                    <td class="d-block d-md-table-cell">
                                                        <div class="progress" style="height: 40px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}%; font-size: 20px;"
                                                                aria-valuenow="{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-left pt-3 text-percent">
                                                        @if (number_format(($dataOverAllSuccess / $dataOverAllTarget) * 100, 2) == 100.0)
                                                            <span><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></span>
                                                        @else
                                                            <sapn><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></sapn>
                                                        @endif
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                    

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-block d-md-none">
                        <h3 class="text-center pt-5 pb-3 topic">
                            ผลการเก็บข้อมูล<br/>จำแนกรายภาค
                        </h3>
                       
                        @foreach ($groupMain as $key => $item)
                            <div class="card shadow-sm mb-3 {{ $item->success == $item->target ? 'bg-has-success' : '' }}">
                                <div class="card-body">
                                    
                                    <div class="d-flex justify-content-between mb-2 pt-3">
                                        <h3 class="mb-0 fw-bold">{{ $item->group_name }}</h3>
                                        <span class="badge bg-primary">{{ number_format((( $item->success / $item->target ) * 100),2) }} %</span>
                                    </div>

                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary" style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%;"></div>
                                    </div>

                                    <div class="mt-2">
                                        <h6>
                                            <span class="text-success">จำนวนที่ดำเนินการแล้ว {{ number_format($item->success) }}</span> / {{ number_format($item->target) }} ราย
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


                <div class="col-12">
                    <div class="bg-white mb-4 rounded-2 overflow-x-auto">
                        <div class="card-body">
                            <h3 class="text-center pt-5 pb-3 topic">
                                ผลการเก็บข้อมูลของสำนักงานใหญ่
                            </h3>
                            <div class="row g-0">

                                 @php 
                                    $sumTargetGroup = 0;
                                    $sumSuccessGroup = 0;
                                @endphp

                                <div class="table-container">
                                    <div class="table-responsive" id="scrollableTable">
                                        <table class="table table-striped custom-table-header">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">ชื่อหน่วยงาน</th>
                                                    <th scope="col" class="text-center">จำนวนพนักงาน</th>
                                                    <th scope="col" class="text-center">จำนวนที่ดำเนินการแล้ว</th>
                                                    <th scope="col">เปอร์เซ็นต์</th>
                                                    <th scope="col"></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ($groupRegion10 as $key => $item)

                                                    @php
                                                        $sumTargetGroup += (int)$item->target;
                                                        $sumSuccessGroup += (int)$item->success;
                                                    @endphp

                                                    <tr style="font-weight: 500;">
                                                        <td class="{{ $item->success == $item->target ? 'show-success' : '' }}">{{ $key + 1 }}</td>
                                                        <td class="{{ $item->success == $item->target ? 'show-success' : '' }}">{{ $item->group_name }}</td>
                                                        <td class="text-center {{ $item->success == $item->target ? 'show-success' : '' }}">{{ number_format($item->target) }}</td>
                                                        <td class="text-center text-success {{ $item->success == $item->target ? 'show-success' : '' }}">{{ number_format($item->success) }}</td>
                                                        <td class="d-block d-md-table-cell {{ $item->success == $item->target ? 'show-success' : '' }}">
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar" role="progressbar"
                                                                    style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%; font-size: 20px;"
                                                                    aria-valuenow="{{ number_format((( $dataOverAllSuccess / $item->target ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-left pt-3 text-percent text-success {{ $item->success == $item->target ? 'show-success' : '' }}">
                                                            @if (number_format(($item->success / $item->target) * 100, 2) == 100.0)
                                                                <span>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </span>
                                                            @else
                                                                <sapn>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </sapn>
                                                            @endif
                                                        </td>
                                                    </tr>

                                                @endforeach

                                                <tr style="font-weight: 500; font-size: 1.2em">
                                                    <td colspan="2" class="text-center">
                                                        <strong>รวมทั้งหมด</strong>
                                                    </td>
                                                    <td class="text-center"><strong>{{ number_format($sumTargetGroup) }}</strong></td>
                                                    <td class="text-center"><strong>{{ number_format($sumSuccessGroup) }}</strong></td>
                                                    <td>
                                                        <div class="progress" style="height: 40px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ number_format((( $sumSuccessGroup / $sumTargetGroup ) * 100),2) }}%; font-size: 20px;"
                                                                aria-valuenow="{{ number_format((( $sumSuccessGroup / $sumTargetGroup ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-left pt-3 text-percent" style="min-width:90px;">
                                                        @if (number_format(($sumSuccessGroup / $sumTargetGroup) * 100, 2) == 100.0)
                                                            <span><strong>{{ number_format((( $sumSuccessGroup / $sumTargetGroup ) * 100),2) }} % </strong></span>
                                                        @else
                                                            <sapn><strong>{{ number_format((( $sumSuccessGroup / $sumTargetGroup ) * 100),2) }} % </strong></sapn>
                                                        @endif
                                                    </td>
                                                </tr>

                                    

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="scroll-indicator top-indicator" id="scrollIndicator">
                                        เลื่อนตารางไปทางขวา &nbsp; <i class="bi bi-arrow-right-circle-fill"></i>
                                    </div>
                                </div>
                                
                            </div>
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
        <script>

            $(document).ready(function () {

                $('#tableMain2').DataTable({
                    "pageLength": 50,
                    "paging":   true,
                    "ordering": true,
                });

                $('#tableMain3').DataTable({
                    "pageLength": 50,
                    "paging":   true,
                    "ordering": true,
                });

            });


        
        </script>

        <script>

            document.addEventListener('DOMContentLoaded', function() {

                const tableDiv = document.getElementById('scrollableTable');
                const indicator = document.getElementById('scrollIndicator');

                if (tableDiv && indicator) {
                    // ซ่อน indicator เมื่อตารางถูกเลื่อนไปแล้ว
                    tableDiv.addEventListener('scroll', function() {
                        if (tableDiv.scrollLeft > 0) {
                            indicator.style.display = 'none';
                        }
                    });

                    // ตรวจสอบขนาดหน้าจอ
                    function checkScreenSize() {
                        // เราใช้ CSS @media query เป็นหลัก แต่โค้ดนี้ช่วยให้แน่ใจว่ามันซ่อนถูกสถานการณ์
                        if ( window.innerWidth <= 768 && tableDiv.scrollLeft === 0 ) {
                            // แสดงเมื่อจอเล็กและยังไม่ได้เลื่อน
                            indicator.style.display = 'block';
                        } else {
                            indicator.style.display = 'none';
                        }
                    }
                    
                    checkScreenSize();

                    window.addEventListener('resize', checkScreenSize);

                }

            });

        </script>


@endsection