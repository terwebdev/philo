<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\BaacScoreTest;
use App\Branch;
use App\BAACEngagementScore;
use App\BAACAwareScore;

use Illuminate\Support\Facades\Auth;
class ReportController extends Controller
{
    public function __construct(Request $request)
    {
        $this->middleware('auth');
        $this->mainBranchCode = 8888; 
        $this->superBranchCode = 9999;
	}
    
    
    
    public function index()
    {
        $userAuth = Auth::user();
        $json = Storage::get('menuReport.json');
        $menuData = json_decode($json, true);

        $branches = Branch::byUserLevel()->get();
        $parts = explode(',', $branches->implode('division_name', ', '));
        $currentName =  trim(end($parts));
    
        $info = [
            'userId' => $userAuth->id,
            'userLevel' => $userAuth->level_id,
            'menuData' => $menuData,
            'branches' => $branches->implode('division_name', ', '),
            'currentName' => $currentName,
            'countBranch' => $branches->count(),
            
        ];

        return view('report.index', compact('info'));

    }


    public function branch($branch_id)
    {
        $userAuth = Auth::user();
        $json = Storage::get('menuReport.json');
        $menuData = json_decode($json, true);

        // level ที่ถูกจำกัด branch
        $restrictedLevels = [1, 2, 3];

        if (!isset($branch_id)) {
            $branch_id = null;
        }

        $branchName = null;
        $dataBranch = null;

        if (in_array((int) $userAuth->level_id, $restrictedLevels, true)) {

            $dataBranch = Branch::byUserLevel()->first();

            if (!$dataBranch) {
                abort(403, 'ไม่พบข้อมูลสาขาที่ได้รับอนุญาต');
            }

            if ($branch_id && (int) $branch_id !== (int) $dataBranch->id) {
                abort(403, 'ไม่มีสิทธิ์เข้าถึงข้อมูลสาขานี้');
            }

            $branch_id   = $dataBranch->id;
            
            $branchName = (isset($dataBranch) && isset($dataBranch->division_name)) ? $dataBranch->division_name : '';

        } else {

            if (!$branch_id) {
                abort(400, 'กรุณาระบุสาขา');
            }

            $dataBranch = Branch::where('id', $branch_id)
                ->select('id', 'division_name')
                ->first();

            if (!$dataBranch) {
                abort(404, 'ไม่พบข้อมูลสาขา');
            }

            $branchName = (isset($dataBranch) && isset($dataBranch->division_name)) ? $dataBranch->division_name : '';
        }


        $info = [
            'userId' => $userAuth->id,
            'userLevel' => $userAuth->level_id,
            'menuData' => $menuData,
            'branch_id' => (int)$branch_id,
            'branchName' => $branchName
        ];

        return view('report.branch', compact('info'));

    }


    // public function branch($branch_id)
    // {
    //     $json = Storage::get('menuReport.json');
    //     $menuData = json_decode($json, true);

    //     $userAuth = Auth::user();
       
    //     if ( $userAuth->level_id == 1 || $userAuth->level_id == 2 || $userAuth->level_id == 3 ) {

    //         $dataBranch = Branch::byUserLevel()->first();

    //         if ( $branch_id != $dataBranch->id) { 
    //             return view('errors.403');
    //         }

    //         $branch_id = $dataBranch->id;
    //         $branchName = $dataBranch->division_name;

    //     } else {
    //         $dataBranch = Branch::where('id',$branch_id)->select('division_name')->first();
    //         $branchName = $dataBranch->division_name;
    //     } 

    //     $info = [
    //         'menuData' => $menuData,
    //         'branch_id' => (int)$branch_id,
    //         'branchName' => $branchName
    //     ];

    //     return view('report.branch', compact('info'));

    // }


    public function indexLevel4()
    {
        $userAuth = Auth::user();
        $json = Storage::get('menuReport.json');
        $menuData = json_decode($json, true);

        $info = [
            'userId' => $userAuth->id,
            'userLevel' => $userAuth->level_id,
            'menuData' => $menuData,
        ];

        return view('report.level4',compact('info'));
    }

    public function getDataChart02($branch_id)
    {

        $branchLabels = $this->getBranchesFromMenu($branch_id);
        $branchLabels[] = 'สนญ';
        $branchLabels[] = 'ภาพรวม';
        $datasets = $this->getEngagementScoreFromMenu($branch_id);

        return response()->json([
            'labels' => $branchLabels,
            'datasets' => $datasets
        ]);

    }


    public function getDataChart03($branch_id)
    {

        $branchLabels = $this->getBranchesFromMenu($branch_id);
        $branchLabels[] = 'สนญ';
        $branchLabels[] = 'ภาพรวม';
        $datasets = $this->getDissatisfactionScoreFromMenu($branch_id);

        return response()->json([
            'labels' => $branchLabels,
            'datasets' => $datasets
        ]);

    }


    public function getDataChart04($branch_id)
    {

        $branchLabels = $this->getBranchesFromMenu($branch_id);
        $branchLabels[] = 'สนญ';
        $type = 1;

        $datasets = [
            'spark' => $this->getSparkScore($branch_id,$type),
            'cc' =>    $this->getCGScore($branch_id,$type),
            'cg' =>    $this->getCCScore($branch_id,$type),
            'cbe' =>   $this->getCBEScore($branch_id,$type),
            'ethic' => $this->getEthicScore($branch_id,$type),
        ];

        return response()->json([
            'labels' => $branchLabels,
            'datasets' => $datasets
        ]);

    }


    public function getDataChart05($branch_id)
    {

        $branchLabels = $this->getBranchesFromMenu($branch_id);
        $branchLabels[] = 'สนญ';
        $type = 2;

        $datasets = [
            'spark' => $this->getSparkScore($branch_id,$type),
            'cc' =>    $this->getCGScore($branch_id,$type),
            'cg' =>    $this->getCCScore($branch_id,$type),
            'cbe' =>   $this->getCBEScore($branch_id,$type),
            'ethic' => $this->getEthicScore($branch_id,$type),
        ];

        return response()->json([
            'labels' => $branchLabels,
            'datasets' => $datasets
        ]);

    }


    private function getBranchesFromMenu($branchId)
    {

        $labels = Branch::where('id',$branchId)->get()->map(function ($item) {
            return $item->division_name;
        });

        return $labels;

    }

    private function getEngagementScoreFromMenu($branchId)
    {

        $branches = collect([
            $branchId,
            $this->mainBranchCode,
            $this->superBranchCode,
        ])->filter()->unique()->values();

        if ($branches->isEmpty()) {
            return collect();
        }

 
        $rawScores = BAACEngagementScore::whereIn('branch_id', $branches)
            ->whereNotNull('engagement_score')
            ->get()
            ->groupBy('branch_id');

        $datasets = $branches->map(function ($branchId) use ($rawScores) {

            
            if (!isset($rawScores[$branchId])) {
                return '0.00';
            }

            $value = $rawScores[$branchId]->first()->engagement_score;

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $datasets;


    }


    private function getDissatisfactionScoreFromMenu($branchId)
    {

        $branches = collect([
            $branchId,
            $this->mainBranchCode,
            $this->superBranchCode,
        ])->filter()->unique()->values();

        if ($branches->isEmpty()) {
            return collect();
        }

        $rawScores = BAACEngagementScore::whereIn('branch_id', $branches)
            ->whereNotNull('dissatisfaction_score')
            ->get()
            ->groupBy('branch_id');

        $datasets = $branches->map(function ($branchId) use ($rawScores) {

            if (!isset($rawScores[$branchId])) {
                return '0.00';
            }

            $value = $rawScores[$branchId]->first()->dissatisfaction_score;

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $datasets;

        // $arrayBranch = array_filter([
        //     $branchId,
        //     $this->mainBranchCode,
        //     $this->superBranchCode
        // ]);

    
        // if (empty($arrayBranch)) {
        //     return collect([]);
        // }

        // $score = BAACEngagementScore::whereIn('branch_id', $arrayBranch)
        //     ->get()
        //     ->map(function ($item) {
               
        //         // return number_format($item->dissatisfaction_score ?? 0, 2);
        //         return number_format($item->dissatisfaction_score,2);
        //     });

        // return $score;

    }


    private function getSparkScore($branchId, $type)
    {

        $arrayBranch = collect([
            $branchId,
            $this->mainBranchCode,
        ])
        ->filter()
        ->unique()
        ->values();

        if ($arrayBranch->isEmpty()) {
            return collect();
        }

        $query = BAACAwareScore::whereIn('branch_id', $arrayBranch)->get()
            ->groupBy('branch_id');

        $score = $arrayBranch->map(function ($branchId) use ($query, $type) {

            // branch นี้ไม่มีข้อมูล
            if (!isset($query[$branchId])) {
                return '0.00';
            }

            $row = $query[$branchId]->first();

            switch ($type) {
                case 1:
                    $value = $row->awareness_c_1;
                    break;

                case 2:
                    $value = $row->understanding_c_1;
                    break;

                default:
                    return '0.00';
            }

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $score;


        // $arrayBranch = array_filter([
        //     $branchId,
        //     $this->mainBranchCode
        // ]);

    
        // if (empty($arrayBranch)) {
        //     return collect([]);
        // }

        // if ( $type == 1) {

        //     $score = BAACAwareScore::whereIn('branch_id', $arrayBranch)
        //         ->get()
        //         ->map(function ($item) {
        //             return number_format($item->awareness_c_1,2);
        //         });

        // } elseif ($type == 2) {

        //      $score = BAACAwareScore::whereIn('branch_id', $arrayBranch)
        //         ->get()
        //         ->map(function ($item) {
        //             return number_format($item->understanding_c_1,2);
        //         });

        // } else {

        //     $score = BAACAwareScore::whereIn('branch_id', $arrayBranch)
        //         ->get()
        //         ->map(function ($item) {
        //             return 0;
        //         });

        // }

        
        // return $score;

    }

    private function getCGScore($branchId, $type)
    {

        $arrayBranch = collect([
            $branchId,
            $this->mainBranchCode,
        ])
        ->filter()
        ->unique()
        ->values();

        if ($arrayBranch->isEmpty()) {
            return collect();
        }

        $query = BAACAwareScore::whereIn('branch_id', $arrayBranch)->get()
            ->groupBy('branch_id');

        $score = $arrayBranch->map(function ($branchId) use ($query, $type) {

            // branch นี้ไม่มีข้อมูล
            if (!isset($query[$branchId])) {
                return '0.00';
            }

            $row = $query[$branchId]->first();

            switch ($type) {
                case 1:
                    $value = $row->awareness_c_2;
                    break;

                case 2:
                    $value = $row->understanding_c_2;
                    break;

                default:
                    return '0.00';
            }

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $score;
    }



    private function getCCScore($branchId, $type)
    {

         $arrayBranch = collect([
            $branchId,
            $this->mainBranchCode,
        ])
        ->filter()
        ->unique()
        ->values();

        if ($arrayBranch->isEmpty()) {
            return collect();
        }

        $query = BAACAwareScore::whereIn('branch_id', $arrayBranch)->get()
            ->groupBy('branch_id');

        $score = $arrayBranch->map(function ($branchId) use ($query, $type) {

            // branch นี้ไม่มีข้อมูล
            if (!isset($query[$branchId])) {
                return '0.00';
            }

            $row = $query[$branchId]->first();

            switch ($type) {
                case 1:
                    $value = $row->awareness_c_3;
                    break;

                case 2:
                    $value = $row->understanding_c_3;
                    break;

                default:
                    return '0.00';
            }

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $score;

    }

    private function getCBEScore($branchId, $type)
    {

        $arrayBranch = collect([
            $branchId,
            $this->mainBranchCode,
        ])
        ->filter()
        ->unique()
        ->values();

        if ($arrayBranch->isEmpty()) {
            return collect();
        }

        $query = BAACAwareScore::whereIn('branch_id', $arrayBranch)->get()
            ->groupBy('branch_id');

        $score = $arrayBranch->map(function ($branchId) use ($query, $type) {

            // branch นี้ไม่มีข้อมูล
            if (!isset($query[$branchId])) {
                return '0.00';
            }

            $row = $query[$branchId]->first();

            switch ($type) {
                case 1:
                    $value = $row->awareness_c_4;
                    break;

                case 2:
                    $value = $row->understanding_c_4;
                    break;

                default:
                    return '0.00';
            }

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $score;
    }

    private function getEthicScore($branchId, $type)
    {

         $arrayBranch = collect([
            $branchId,
            $this->mainBranchCode,
        ])
        ->filter()
        ->unique()
        ->values();

        if ($arrayBranch->isEmpty()) {
            return collect();
        }

        $query = BAACAwareScore::whereIn('branch_id', $arrayBranch)->get()
            ->groupBy('branch_id');

        $score = $arrayBranch->map(function ($branchId) use ($query, $type) {

            // branch นี้ไม่มีข้อมูล
            if (!isset($query[$branchId])) {
                return '0.00';
            }

            $row = $query[$branchId]->first();

            switch ($type) {
                case 1:
                    $value = $row->awareness_c_5;
                    break;

                case 2:
                    $value = $row->understanding_c_5;
                    break;

                default:
                    return '0.00';
            }

            return is_numeric($value)
                ? number_format((float) $value, 2)
                : '0.00';
        })
        ->values();

        return $score;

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
