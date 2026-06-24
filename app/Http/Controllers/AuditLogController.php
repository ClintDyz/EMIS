<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index()
    {
        $auditLogs = AuditLog::orderBy('created_at', 'desc')->paginate(15);
        return view('audit-logs.index', compact('auditLogs'));
    }

    public function show(string $id)
    {
        $auditLog = AuditLog::findOrFail($id);
        return view('audit-logs.show', compact('auditLog'));
    }
}
