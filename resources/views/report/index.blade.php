@extends('layouts.main' )

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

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
            font-size: 1.8rem;
            font-weight: 600;
        }

        .topic {
            color: #1e9728;
            font-size: 1.25rem;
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
            .col-4 {
                    grid-template-columns: repeat(4,1fr);
            }
        }
    </style>

     <link href="{{ asset('assets/css/report.css') }} " rel="stylesheet">

@endsection

@section('content')

    <section class="section dashboard">
        <div class="card shadow-sm border-0 pagetitle">
            <div class="card-body">

                <h4 class="fw-bold mb-1 pt-3 topic-first text-start text-md-center">
                    ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศประจำปีบัญชี 2568
                </h4>

                <p class="fw-bold mb-1 pt-3 topic text-start text-md-center">
                    {{ $info['currentName'] }}
                </p>
                <p class="text-md-center">
                    จำนวน : {{ $info['countBranch'] }} แห่ง
                </p>
                {{-- <p class="fw-bold mb-1 pt-3 text-start">
                    {{ $info['branches'] }}
                </p> --}}
                {{-- <p class="text-start text-md-center">
                    {{ $info['brachId'] }}
                </p> --}}
                
            </div>
        </div>
    </section>

    <section class="section chart">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart01')
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart02')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart03')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart04')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chartLine01')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart05')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart06')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chartLine02')
                    </div>
                </div>
            </div>
        </div> --}}

    </section>

    {{-- <section class="section chart">
        <div class="row">
            <div class="col-sm-12">
                @include('report.mockup.chartScore')
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                @include('report.mockup.examApiChart')
            </div>
        </div>
    </section> --}}

@endsection