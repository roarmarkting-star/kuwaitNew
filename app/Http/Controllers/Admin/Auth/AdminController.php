<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Models\Admin;
use Illuminate\Http\Request;
use Vonage\Message\Shortcode\Alert;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{

    public function __construct()
    {
        //$this->middleware('auth:admin');
    }

    public function AdminLoginForm()
    {
        return view('admin.auth.login');
    }

    public function AdminLogin(Request $request)
    {
        $credential = $request->only(['email', 'password']);
        // $credential = ['admin@yahoo.com', 'password123'];

        if (Auth::guard('admin')->attempt($credential, $request->filled('remember'))) {
            return redirect()->route('admin.dashboard', 'ar');
        } else {
            throw ValidationException::withMessages([
                'email' => 'invalid email or password'
            ]);
        }
    }

    public function Dashboard()
    {
        $dpage_id = 0;
        return view('admin.home', compact('dpage_id'));
    }

    public function AdminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect(route('admin.login.form'));
    }
}
