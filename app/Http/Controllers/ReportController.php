<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\BaacScoreTest;
use App\Branch;

class ReportController extends Controller
{
    public function __construct(Request $request)
    {
        $this->middleware('auth');
	}  

    public function index()
    {
        
        $branches = Branch::byUserLevel()->get();
        $parts = explode(',', $branches->implode('division_name', ', '));
        $currentName =  trim(end($parts));

        $info = [
            'brachId' => $branches->implode('id', ', '),
            'branches' => $branches->implode('division_name', ', '),
            'currentName' => $currentName,
            'countBranch' => $branches->count(),
            
        ];

        return view('report.index', compact('info'));

    }

    public function indexLevel4()
    {
        return view('report.level4');
    }

    public function getDataChart04()
    {

        $branchLabels = $this->getBranchesNameByLevel();

        $performanceData = [
            'spark' => $this->generateRandomNumbers(count($branchLabels), 97, 99),
            'cc' =>    $this->generateRandomNumbers(count($branchLabels), 97, 99),
            'cg' =>    $this->generateRandomNumbers(count($branchLabels), 97, 99),
            'cbe' =>   $this->generateRandomNumbers(count($branchLabels), 97, 99),
            'ethic' => $this->generateRandomNumbers(count($branchLabels), 97, 99),
        ];

        return response()->json([
            'labels' => $branchLabels,
            'datasets' => $performanceData
        ]);

    }

    private function getBranchesNameByLevel()
    {

        $labels = Branch::byUserLevel()->get()->map(function ($item) {
            return $item->division_name;
        });

        return $labels;

    }

    private function generateRandomNumbers($total, $min, $max) 
    {
        $result = array();
        
        for ($i = 0; $i < $total; $i++) {
            // 1. คูณค่า min และ max ด้วย 100 เพื่อสุ่มในช่วงจำนวนเต็ม
            // เช่น mt_rand(9700, 9900)
            $minInt = $min * 100;
            $maxInt = $max * 100;
            
            $randInt = mt_rand($minInt, $maxInt);
            
            // 2. หารกลับเป็นทศนิยม
            $randFloat = $randInt / 100;
            
            // 3. จัดรูปแบบเป็นทศนิยม 2 ตำแหน่ง
            $result[] = number_format($randFloat, 2, '.', '');
        }
        
        return $result;
    }














}
