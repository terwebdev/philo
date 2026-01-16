<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\User;

class AdminReportController extends Controller
{
    public function index()
    {
        $users = User::whereIn('id',[732,1851,1956,1961])->get();
        return view('admin.index',[
            'users' => $users
        ]);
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





}
