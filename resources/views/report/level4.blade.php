@extends('layouts.main' )


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>


@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/css/report.css') }} " rel="stylesheet">
    
@endsection

@section('content')

    <section class="section dashboard">
        <div class="card shadow-sm border-0 mt-10">
            <div class="card-body">
                <h4 class="fw-bold mb-1 pt-3 topic-first text-start text-md-center">
                    ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศประจำปีบัญชี 2568
                </h4>
            </div>
        </div>
    </section>

    <section class="section chart">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chart01')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chart02')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chart03')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chart04')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chartLine01')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chart05')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chart06')
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card shadow-sm border-0 p-5">
                    <div class="card-body">
                        @include('report.mockup.level4.chartLine02')
                    </div>
                </div>
            </div>
        </div>
        


    </section>

@endsection

