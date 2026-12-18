<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CsrfTokenController extends Controller
{
    public function __invoke(Request $request)
    {
        // Same-origin clients can refresh an expired form without replaying a POST.
        return response()->json(['token'=>$request->session()->token()]);
    }
}
