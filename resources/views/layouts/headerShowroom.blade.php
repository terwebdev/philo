<?php
    $oUser = Auth::user();
?>

<style>
	.navbar-brand span {
		font-size: calc(10px + 0.35vw);
	}
</style>

<nav class="navbar navbar-expand-md navbar-light shadow">

	<a href="#" class="navbar-brand" style="font-weight: 700;" >
		<img src="{{ asset('/images/favicon.ico') }}" class="d-inline-block align-top my-auto mx-auto nav-logo2=" alt="Responsive image">
        Showroom Checking Dashboard
		{{-- <span class="paragraph-4 font-weight-bold">รายงานผลความพึงพอใจของผู้ใช้รถจักรยานยนต์ ที่มีต่อผู้จำหน่าย ปี 2566</span> --}}
	</a>

	<a class="btn btn-light" href="{{ route('dashboard') }}">
		<i class="fas fa-arrow-right"></i> กลับไปยังหน้ารายงานผลความพึงพอใจของผู้ใช้รถจักรยานยนต์ ที่มีต่อผู้จำหน่าย ปี 2566
	</a>
	
	<button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
		<span class="navbar-toggler-icon"></span>
	</button>

	<div class="collapse navbar-collapse" id="navbarCollapse">
		<div class="navbar-nav ml-auto">
			<span class="ml-2 align-self-center my-auto">ยินดีต้อนรับ <?php echo $oUser->name; ?></span>
			<a class="nav-link text-secondary" href="{{ route('logout') }}" 
				onclick="
				event.preventDefault();
				document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i> Logout</a>
				<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
					{{ csrf_field() }}
				</form>
			</a>
		</div>
	</div>
	
</nav>

