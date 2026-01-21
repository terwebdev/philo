@extends('layouts.main' )

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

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

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    

     <link href="{{ asset('assets/css/report.css') }} " rel="stylesheet">

@endsection

@section('content')

    @include('dashboard.mockup.menuReport')

    <section class="section dashboard">
        <div class="card shadow-sm border-0 pagetitle">
            <div class="card-body">

                <h4 class="fw-bold mb-1 pt-3 topic-first text-start text-md-center">
                    ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศประจำปีบัญชี 2568
                </h4>

                <p class="fw-bold mb-1 pt-3 topic text-start text-md-center">
                    {{ $info['currentName'] }}
                </p>
                {{-- <p class="text-md-center">
                    จำนวน : {{ $info['countBranch'] }} แห่ง
                </p> --}}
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

        {{-- <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.demoLevel2.chart01')
                    </div>
                </div>
            </div>
        </div> --}}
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