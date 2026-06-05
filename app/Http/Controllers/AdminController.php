<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    
    private const ADMIN_USERNAME = 'admin';
    private const ADMIN_PASSWORD = 'admin123';

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === self::ADMIN_USERNAME && $password === self::ADMIN_PASSWORD) {
            
            Session::put('admin_logged_in', true);
            Session::put('admin_username', $username);
            
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'اسم المستخدم أو كلمة المرور غير صحيحة');
    }

    public function dashboard()
    {
        
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.dashboard');
    }

    public function users()
    {
        
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.users');
    }

    public function transactions()
    {
        
        if (!Session::get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.transactions');
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_username');
        
        return redirect()->route('admin.login');
    }
}
