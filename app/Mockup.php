<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\ThaiPostProgress;

class Mockup extends Model
{


	public function donutEx1()
	{

		$data = array(
			array('ชาย',55.00),
			array('หญิง',45.00)
		);
		
		$name = 'name';
		$combine['qry'] = "";
		$combine['data'] = $data;
		$combine['name'] = $name;
		$combine['title'] = "45.00 %";
		$combine['color'] = ["#B0B0B0","#ff7d41"];
		
		return $combine;

	}




    public function donutG($groupNumber)
	{

		$qry = ThaiPostProgress::where('id',$groupNumber)->select('target','success')->first();
		$percentSuccess = number_format(( (float)$qry->success / (float)$qry->target ) * 100,2);
		$percentOnProgress = number_format(100 - (float)$percentSuccess ,2); 

		$data = array(
			array('in progress',$percentOnProgress),
			array('success',$percentSuccess)
		);
		
		$name = 'name';
		$combine['qry'] = $qry;
		$combine['data'] = $data;
		$combine['name'] = $name;
		$combine['title'] = $percentSuccess." %";
		$combine['color'] = ["#cccccc","#ff7d41"];
		
		return $combine;

	}

	public function donutOverall()
	{
		
		$dataItems = ThaiPostProgress::where('id',1)->select('group_number','target','success')->first();

		$percentSuccess = (( $dataItems->success / $dataItems->target ) * 100 );
		$percentOnProgress = 100 - $percentSuccess;


		$data = array(
			array('ดำเนินการแล้ว',$percentSuccess),
			array('อยู่ระหว่างดำเนินการ',$percentOnProgress),
		);
		
		$name = 'name';
		$percentage = '';
		
		$combine['data'] = $data;
		$combine['name'] = $name;
		$combine['title'] = $percentage;
		$combine['color'] = ["#1e9728","#0A2678"];
		$combine['dataTarget'] = $dataItems->target;
		$combine['dataSuccess'] = $dataItems->success;
		
		return $combine;
	}

}
