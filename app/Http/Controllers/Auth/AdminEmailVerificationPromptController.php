<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminEmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request)
    {
        return $request->user('admin')->hasVerifiedEmail()
            ? redirect()->route('admin.dashboard')
            : view('admin.auth.verify-email');
    }
}
