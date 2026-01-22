<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use Illuminate\Http\Request;

class LogActivityController extends Controller
{
    /**
     * Menampilkan daftar log activity
     */
    public function index(Request $request)
{
    $logs = LogActivity::with('user')
        ->when($request->dari, function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->dari);
        })
        ->when($request->sampai, function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->sampai);
        })
        ->latest()
        ->get();

    return view('content.log_activities.index', compact('logs'));
}

}
