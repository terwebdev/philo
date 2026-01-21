<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\User;
use App\Branch;

use Illuminate\Support\Facades\Storage;

class AdminReportController extends Controller
{
    public function index()
    {

        $json = Storage::get('menuReport.json');
        $menuData = json_decode($json, true);
        $userAuth = Auth::user();
        $users = User::with('branch')
            ->whereNotNull('username')
            ->whereIn('level_id',[2,3,4])
            ->orderBy('id','desc')
            ->get();

        $info = [
            'userLevel' => $userAuth->level_id,
            'menuData' => $menuData,
            'users' =>  $users,
        ];

        return view('admin.index', compact('info'));
    

    }



    public function changePassword(Request $request, $id)
    {
        // Validation (Laravel 5.4 + AJAX)
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'ไม่พบผู้ใช้'
            ], 404);
        }

        // update password
        $user->username = $request->username;
        $user->password = Hash::make($request->password);

        // if (isset($user->force_reset_password)) {
        //     $user->force_reset_password = 1;
        // }


        if ( $user->save() ) {

            return response()->json([
                'status' => 'success',
                'message' => 'เปลี่ยนรหัสผ่านผู้ใช้ '.$user->username.' เรียบร้อยแล้ว'
                
            ]);

        } else {

             return response()->json([
                'status' => 'error',
                'message' => 'DB Query Error'
            ], 404);

        }

        

    }



    public function updateAllBranches()
    {
       
        $users = User::whereBetween('id', [1897, 1951])
            ->orderBy('id', 'asc') // จัดกลุ่มสาขาไว้ด้วยกัน
            ->get();


        foreach ($users as $user) {
            $isUnique = false;
            $newUsername = "";

            // วนลูปจนกว่าจะได้เลขที่ไม่มีใครใช้ (ป้องกันการสุ่มเลขซ้ำ)
            while (!$isUnique) {
                // สุ่มตัวเลข 4 หลัก (1000 - 9999)
                $randomNumber = rand(1000, 9999);
                $newUsername = 'baac@p' . $randomNumber;

                // ตรวจสอบในฐานข้อมูลว่ามี username นี้หรือยัง
                $check = User::where('username', $newUsername)->exists();

                if (!$check) {
                    $isUnique = true;
                }
            }

    
            $user->username = $newUsername;
            $user->password = bcrypt('baac@2569'); // ตัวอย่าง: ใช้ username เป็นรหัสผ่านเริ่มต้น
            $user->save();

        }

        return "อัปเดต Username แบบสุ่มเรียบร้อยแล้ว";

    }



}
