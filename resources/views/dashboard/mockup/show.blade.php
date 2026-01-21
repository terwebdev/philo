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
                                {{ $groupName }}
                            </h3>
                            <div class="row g-0">

                                <table id="tableSub1" class="table" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th>ชื่อหน่วยงาน</th>
                                            
                                            <th class="text-center" style="min-width: 30%">จำนวนพนักงาน</th>
                                            <th class="text-center" style="min-width: 20%">จำนวนที่ดำเนินการแล้ว</th>
                                            
                                            <th style="min-width: 30%">เปอร์เซ็นต์</th>
                                            <th style="min-width: 15%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @php 
                                            $sumTarget = 0;
                                            $sumSuccess = 0;
                                        @endphp

                                            @foreach ($dataSubGroupName as $key => $item)

                                                @php

                                                    $percent = $item->target > 0 
                                                        ? round(($item->success / $item->target) * 100, 2) 
                                                        : 0.00;
                                                    $rowClass = ($percent < 100) ? 'red-row' : ''; 

                                                    $sumTarget += (int)$item->target;
                                                    $sumSuccess += (int)$item->success;

                                                @endphp

                                                <tr>
                                                    <td class="{{ $item->success == $item->target ? 'show-success' : '' }}">{{ $key + 1 }}</td>
                                                    <td class="{{ $item->success == $item->target ? 'show-success' : '' }}">{{ $item->group_name }}</td>
                                                    <td class="text-center {{ $item->success == $item->target ? 'show-success' : '' }}">{{ number_format($item->target) }}</td>
                                                    <td class="text-center {{ $item->success == $item->target ? 'show-success text-success' : '' }}">{{ number_format($item->success) }}</td>
                                                    <td class="{{ $item->success == $item->target ? 'show-success' : '' }}">
                                                        <div class="progress" style="height: 40px;">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%; font-size: 20px;"
                                                                aria-valuenow="{{ number_format((( $item->success / $item->target ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-left pt-3 text-percent {{ $item->success == $item->target ? 'show-success text-success' : '' }}">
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
                                                <td class="text-center"><strong>{{ number_format($sumTarget) }}</strong></td>
                                                <td class="text-center"><strong>{{ number_format($sumSuccess) }}</strong></td>
                                                <td>
                                                    <div class="progress" style="height: 40px;">
                                                        <div class="progress-bar" role="progressbar"
                                                            style="width: {{ number_format((( $sumSuccess / $sumTarget ) * 100),2) }}%; font-size: 20px;"
                                                            aria-valuenow="{{ number_format((( $sumSuccess / $sumTarget ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-left pt-3 text-percent" style="min-width:90px;">
                                                    @if (number_format(($sumSuccess / $sumTarget) * 100, 2) == 100.0)
                                                        <span><strong>{{ number_format((( $sumSuccess / $sumTarget ) * 100),2) }} % </strong></span>
                                                    @else
                                                        <sapn><strong>{{ number_format((( $sumSuccess / $sumTarget ) * 100),2) }} % </strong></sapn>
                                                    @endif
                                                </td>
                                            </tr>

                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="d-block d-md-none">

                        <h3 class="text-center pt-5 topic">
                            {{ $groupName }}
                        </h3>

                        <h4 class="text-center text-secondary pb-3">
                            จำนวนที่ดำเนินการแล้วทั้งหมด <br/>{{ number_format($sumSuccess) }} / {{ number_format($sumTarget) }} ราย
                            <br/><small>คิดเป็น {{ number_format((( $sumSuccess / $sumTarget ) * 100),2) }} %</small>
                        </h4>

                        <hr/>
                        
                        @foreach ($dataSubGroupName as $key => $item)
                            @php

                                $percent = $item->target > 0 
                                    ? round(($item->success / $item->target) * 100, 2) 
                                    : 0.00;
                                $rowClass = ($percent < 100) ? 'red-row' : ''; 

                                $sumTarget += (int)$item->target;
                                $sumSuccess += (int)$item->success;

                            @endphp
                            {{-- <div class="card shadow-sm mb-3">

                                <div class="card-body">
                                    
                                    <div class="d-flex justify-content-between mb-2 pt-3 g-5">
                                        <h5 class="mb-0 fw-bold">{{ $item->group_name }}</h5>
                                        <span class="badge align-self-start bg-primary">{{ number_format((( $item->success / $item->target ) * 100),2) }} %</span>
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

                            </div> --}}
                            <div class="card shadow-sm mb-3 {{ $item->success == $item->target ? 'bg-has-success' : '' }}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2 pt-3 g-5">
                                        <h5 class="mb-0 fw-bold">{{ $item->group_name }}</h5>
                                        <span class="badge align-self-start bg-primary">
                                            {{ number_format((($item->success / $item->target) * 100),2) }} %
                                        </span>
                                    </div>

                                    <div class="progress" style="height:10px;">
                                        <div class="progress-bar bg-primary"
                                            style="width: {{ number_format((($item->success / $item->target) * 100),2) }}%;">
                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <h6>
                                            <span class="text-success">จำนวนที่ดำเนินการแล้ว {{ number_format($item->success) }}</span>
                                            / {{ number_format($item->target) }} ราย
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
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