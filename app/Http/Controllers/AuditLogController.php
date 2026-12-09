<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $module = $request->query('module');
        $action = $request->query('action');

        $allowedModules = [
            'Course',
            'Participant',
            'Enrollment'
        ];

        $allowedActions = [
            'CREATE',
            'UPDATE',
            'DELETE'
        ];

        $logs = AuditLog::query()

            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('user_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('record_id', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%");
                });
            })

            ->when(
                in_array($module, $allowedModules, true),
                function ($query) use ($module) {
                    $query->where('module', $module);
                }
            )

            ->when(
                in_array($action, $allowedActions, true),
                function ($query) use ($action) {
                    $query->where('action', $action);
                }
            )

            ->orderByDesc('activity_time')
            ->paginate(15)
            ->withQueryString();

        $totalLogs = AuditLog::count();

        $totalCreate = AuditLog::where('action', 'CREATE')->count();

        $totalUpdate = AuditLog::where('action', 'UPDATE')->count();

        $totalDelete = AuditLog::where('action', 'DELETE')->count();

        return view('audit-logs.index', compact(
            'logs',
            'search',
            'module',
            'action',
            'totalLogs',
            'totalCreate',
            'totalUpdate',
            'totalDelete'
        ));
    }
}
