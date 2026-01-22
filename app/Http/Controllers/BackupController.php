<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class BackupController extends Controller
{
    public function index()
    {
        return view('content.backup.index');
    }

   public function backup()
{
    $dbHost = env('DB_HOST');
    $dbUser = env('DB_USERNAME');
    $dbPass = env('DB_PASSWORD');
    $dbName = env('DB_DATABASE');

    $fileName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $backupPath = storage_path('app/backup');

    if (!file_exists($backupPath)) {
        mkdir($backupPath, 0777, true);
    }

    $mysqldump = '"C:\xampp\mysql\bin\mysqldump.exe"';

    $command = "$mysqldump -h $dbHost -u $dbUser";

    if (!empty($dbPass)) {
        $command .= " -p$dbPass";
    }

    $command .= " $dbName > \"$backupPath\\$fileName\"";

    exec($command, $output, $returnVar);

    if ($returnVar !== 0) {
        return back()->with('error', 'Backup database gagal!');
    }
    return response()->download(
        $backupPath . '\\' . $fileName
    )->deleteFileAfterSend(false);
}

}
