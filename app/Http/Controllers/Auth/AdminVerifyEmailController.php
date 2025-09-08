<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;

class AdminVerifyEmailController extends Controller
{
    public function __invoke(Request $request, $id, $hash)
    {
        $admin = $request->user('admin');

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('admin.dashboards');
        }

        if ($admin->markEmailAsVerified()) {
            event(new Verified($admin));
        }

        return redirect()->route('admin.dashboards')->with('verified', true);
    }
}
