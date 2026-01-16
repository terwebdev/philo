<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Mockup;
use App\ThaiPostProgress;
use App\BaacSupGroups;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function __construct(Request $request)
    {
        // $this->objMockup = new Mockup();
        // $this->middleware('auth');
			 
	}  

    public function mockup()
    {
        // $donutOverall = $this->objMockup->donutOverall();
        // $dataOverAllTarget = $donutOverall['dataTarget'];
        // $dataOverAllSuccess = $donutOverall['dataSuccess'];

        // $groupMain = ThaiPostProgress::where('group_number', 1)
        //     ->select('group_name','target','success')
        //     ->orderBy('display_number','asc')->get();

        // $groupRegion10 = $this->getSub1GroupData(10);

        // $groupMainTwo = ThaiPostProgress::where('group_number', 2)->select('group_name','target','success')->get();

        $json = Storage::get('menuData.json');
        $menuData = json_decode($json, true);

        return view('dashboard.mockup.index',[
            // 'donutOverall' => $donutOverall,
            // 'dataOverAllTarget' => $dataOverAllTarget,
            // 'dataOverAllSuccess' => $dataOverAllSuccess,
            // 'groupMain' => $groupMain,
            // 'groupMainTwo' => $groupMainTwo,
            'menuData' => $menuData,
            // 'groupRegion10' => $groupRegion10
        ]);

    }


    public function showSubMenu($region_id,$branch_id,$groupName)
    {

        $json = Storage::get('menuData.json');
        $menuData = json_decode($json, true);
        // $dataSubGroupName = $this->getGroupNameOld(trim($groupName));


        return view('dashboard.mockup.show',[
            'menuData' => $menuData,
            'region_id' => $region_id,
            'groupName' => $groupName,
            'branch_id' => $branch_id,
            // 'dataSubGroupName' => $dataSubGroupName
        ]);
    }


    public function showSubMenuRefGroup($region_id,$branch_id,$groupName)
    {
        
        $json = Storage::get('menuData.json');
        $menuData = json_decode($json, true);

        // $dataSubGroupName = "";

        return view('dashboard.mockup.show',[
            'menuData' => $menuData,
            'region_id' => $region_id,
            'groupName' => $groupName,
            'branch_id' => $branch_id,

        ]);
    }







    private function getGroupName($groupName,$region_id)
    {
        $msQuery  = "EXEC [dbo].[BaacShowSubmemus]";

        if ( !empty($groupName)) {
            $msQuery .= " @group_name = N'". $groupName ."' ,  @region_id = N'". $region_id ."'";
        }

        $result = DB::connection('sqlsrv_bless')->select($msQuery);

        return $result;

    }


     private function getGroupNameOld($groupName)
    {
        $msQuery  = "EXEC [dbo].[BaacShowSubmemusOld]";

        if ( !empty($groupName)) {
            $msQuery .= " @group_name = N'". $groupName ."'";
        }

        $result = DB::connection('sqlsrv_bless')->select($msQuery);

        return $result;

    }


    private function getSub1GroupData($regionId)
    {
        
        $msQuery  = "EXEC [dbo].[BaacShowDataProgressSub1]";

        if ( !empty($regionId)) {
            $msQuery .= " @region_id = N'". $regionId ."'";
            $result = DB::connection('sqlsrv_bless')->select($msQuery);
            return $result;
        } else {
            return '';
        }

        
    }


    public function mm() {
        return "กำลังปรับปรุงหน้า Dashboard";
    }



}