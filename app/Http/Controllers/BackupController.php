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
    $dbHost = config('database.connections.mysql.host');
    $dbUser = config('database.connections.mysql.username');
    $dbPass = config('database.connections.mysql.password');
    $dbName = config('database.connections.mysql.database');

    $fileName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $backupPath = storage_path('app/backup');

    if (!file_exists($backupPath)) {
        mkdir($backupPath, 0777, true);
    }

    $possiblePaths = [
        'C:\xampp\mysql\bin\mysqldump.exe',
        'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe',
        'C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqldump.exe'
    ];

    $mysqldump = null;
    foreach ($possiblePaths as $path) {
        if (file_exists($path)) {
            $mysqldump = "\"$path\"";
            break;
        }
    }

    if (!$mysqldump) {
        $mysqldump = 'mysqldump';
    }

    $command = "$mysqldump -h $dbHost -u $dbUser";
    if ($dbPass) {
        $command .= " -p$dbPass";
    }
    $command .= " $dbName > \"$backupPath\\$fileName\"";

    exec($command, $output, $status);

    if ($status !== 0) {
        return back()->with('error', 'Backup gagal di server ini');
    }

    return response()->download(
        $backupPath . '\\' . $fileName
    );
}


}
