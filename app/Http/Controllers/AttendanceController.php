<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AttendanceController extends Controller
{
    /**
     * Display the welcome page.
     */
    public function index()
    {
        // Check if user is already logged in via session
        $currentUser = Session::get('current_user');
        
        if ($currentUser) {
            return view('dashboard', compact('currentUser'));
        }
        
        return view('welcome');
    }
    
    /**
     * Store login credentials and authenticate user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'login_type' => 'required|in:guru,koordinator'
        ]);
        
        $username = $request->input('username');
        $password = $request->input('password');
        $loginType = $request->input('login_type');
        
        $isValid = false;
        $userName = '';
        
        if ($loginType === 'guru') {
            // Check guru patterns: guru00xx with password guru1234567890
            if (preg_match('/^guru00\d{2}$/', $username) && $password === 'guru1234567890') {
                $isValid = true;
                $userName = $username;
            }
        } elseif ($loginType === 'koordinator') {
            // Check specific coordinator credentials
            if (($username === 'Ahmad Faqih Fajrin' && $password === 'Ahfin2615039798') ||
                (preg_match('/^Koordinator \d{2}$/', $username) && $password === 'koord1234567890')) {
                $isValid = true;
                $userName = $username;
            }
        }
        
        if ($isValid) {
            // Store user in session
            Session::put('current_user', [
                'name' => $userName,
                'role' => $loginType
            ]);
            
            return redirect()->route('attendance.show', 1)->with('success', 'Login berhasil!');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah!');
        }
    }
    
    /**
     * Display the dashboard.
     */
    public function show($id)
    {
        $currentUser = Session::get('current_user');
        
        if (!$currentUser) {
            return redirect()->route('attendance.index');
        }
        
        return view('dashboard', compact('currentUser'));
    }
    
    /**
     * Handle logout and destroy session.
     */
    public function destroy($id)
    {
        Session::forget('current_user');
        return redirect()->route('attendance.index')->with('success', 'Berhasil keluar dari sistem.');
    }
}