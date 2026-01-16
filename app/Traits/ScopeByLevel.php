<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Branch;


trait ScopeByLevel
{
    public function scopeByUserLevel($query)
    {
        $user = Auth::user();
        $branchId = $user->branches->pluck('id')->first();

        if ( $user->level_id == 1 ) {

            // $query->where('branch_id', $singleBranch);
            $query->where('id', $branchId);

        } elseif ( $user->level_id == 2 ) {

            
            if ($branchId) {

                // $parentId = Branch::where('id', $branchId)->value('parent_id');
                // $branchIds = Branch::where('parent_id', $parentId)->where('level_id','<>', 2)->pluck('id')->all();
                // $query->whereIn('id', $branchIds);

                $query->where('id', $branchId);

                // $query->whereIn('branch_id', $branchIds);

            } else {

                $query->whereRaw('1 = 0');
            }


        } elseif ( $user->level_id == 3 ) {

            if ($branchId) {

                $regionId = Branch::where('id', $branchId)->value('region_id');
                // $branchIds = Branch::where('region_id', $regionId)->where('level_id','<>', 3)->pluck('id')->all();
                $branchIds = Branch::where('region_id', $regionId)->whereIn('level_id',[2,3])->pluck('id')->all();
                $query->whereIn('id', $branchIds);

            } else {

                $query->whereRaw('1 = 0');
            }

        } elseif ( $user->level_id == 4) {

            /// query all
            return $query;

        } else {

            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    // public function scopeByUserLevel($query)
    // {
    //     $user = Auth::user();

    //     if (!$user || !$user->branch_id) {
    //         return $query->whereRaw('1 = 0');
    //     }

    //     // ดึง connection จาก model ที่เรียก scope นี้
    //     $connection = $query->getModel()->getConnectionName();

    //     // ใช้ connection เดียวกันเสมอ
    //     // $userBranch = DB::connection($connection)
    //     //     ->table('BAACGroupBranches')
    //     //     ->select('id', 'parent_id', 'region_id')
    //     //     ->where('id', $user->branch_id)
    //     //     ->first();

    //     // if (!$userBranch) {
    //     //     return $query->whereRaw('1 = 0');
    //     // }

    //     switch ($user->level_id) {

    //         case 1:

    //             $branchId = $user->branches->pluck('id')->first();
    //             $query->where('branch_id', $branchId);

    //             break;
                

    //         case 2:


    //             // $query->whereIn('branch_id', function ($q) use ($userBranch, $connection) {
    //             //     $q->connection($connection)
    //             //       ->select('id')
    //             //       ->from('BAACGroupBranches')
    //             //       ->where('parent_id', 2);
    //             // });

    //             // $branchId = $user->branches->pluck('id')->first();
    //             // $dataBranch = Branch::where('id',$branchId)->select('parent_id')->first();
    //             // $getParentId = $dataBranch->parent_id;
    //             // $arrayBranch = Branch::where('parent_id',$getParentId)->select('id')->toAray();
    //             // $query->whereIn('branch_id', $branchIds);

    //             $branchId = (int) $user->branches()->value('id');

    //             if ($branchId) {
    //                 $parentId = Branch::where('id', $branchId)->value('parent_id');
    //                 $branchIds = Branch::where('parent_id', $parentId)->pluck('id')->all();
    //                 $query->whereIn('branch_id', $branchIds);
    //             } else {

    //                 return $query->whereRaw('1 = 0');
    //             }
                
    //             break;

    //         case 3:
    //             $query->whereIn('branch_id', function ($q) use ($userBranch, $connection) {
    //                 $q->connection($connection)
    //                   ->select('id')
    //                   ->from('BAACGroupBranches')
    //                   ->where('region_id', $userBranch->region_id);
    //             });
    //             break;

    //         case 4:
    //         default:
    //             // ไม่ filter
    //             break;
    //     }

    //     return $query;
    // }


    
}