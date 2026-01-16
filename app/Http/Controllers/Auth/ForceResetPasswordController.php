<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;

class ForceResetPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.force-reset');
    }

    public function update(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        //update password
        $user->password = Hash::make($request->password);

        if (isset($user->force_reset_password)) {
            $user->force_reset_password = 0;
        }

        $user->save();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'ตั้งรหัสผ่านเรียบร้อย กรุณาเข้าสู่ระบบอีกครั้ง');

    }






}
