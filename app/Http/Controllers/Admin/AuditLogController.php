<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::query()
            ->latest()
            ->paginate(20);

        return view('admin.logs.index', [
            'logs' => $logs,
        ]);
    }
}

