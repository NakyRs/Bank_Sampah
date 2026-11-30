<?php

namespace App\Http\Controllers;

use App\Services\BackupService;

class BackupController extends Controller
{
    public function index()
    {
        return view('backup.index', ['files' => BackupService::files()]);
    }

    public function store()
    {
        BackupService::make();
        return back()->with('ok', 'Cadangan dibuat');
    }

    public function download(string $file)
    {
        abort_unless(preg_match('/^backup-\d{8}-\d{6}\.json$/', $file) && is_file(BackupService::dir() . '/' . $file), 404);
        return response()->download(BackupService::dir() . '/' . $file);
    }
}
