<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __invoke(): View
    {
        $logs = ActivityLog::query()->with('user')->latest()->paginate(25);

        return view('admin.logs', compact('logs'));
    }
}
