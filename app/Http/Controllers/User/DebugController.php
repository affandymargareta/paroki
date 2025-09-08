<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class DebugController extends Controller
{
    /**
     * Menampilkan log error Laravel dengan filter level error saja
     * Opsional: filter berdasarkan tanggal (?date=YYYY-MM-DD)
     */
    public function showErrors(Request $request)
    {
        $logPath = storage_path('logs/laravel.log');

        // Periksa apakah file log ada
        if (!file_exists($logPath)) {
            return response('<p style="color:red;">File log tidak ditemukan.</p>', 404);
        }

        // Membaca seluruh baris dari file log
        $lines = file($logPath, FILE_IGNORE_NEW_LINES);
        $date = $request->query('date'); // Ambil parameter tanggal jika ada

        // Menyaring log berdasarkan level error dan tanggal (jika diberikan)
        $logs = [];
        $errorLevels = ['error', 'critical', 'emergency'];

        foreach ($lines as $i => $line) {
            // Periksa apakah baris dimulai dengan timestamp
            if (preg_match('/^\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\]/', $line)) {
                foreach ($errorLevels as $level) {
                    // Cek apakah baris mengandung level error dan tanggal yang diinginkan (jika ada)
                    if (str_contains(strtolower($line), $level) && (!$date || strpos($line, $date) !== false)) {
                        $logs[] = [
                            'text' => $line,
                            'line' => $i + 1,  // Menyimpan nomor baris
                            'level' => strtoupper($level),
                        ];
                        break; // Jika ditemukan error level, keluar dari loop
                    }
                }
            }
        }

        // HTML Output
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Error Logs</title>
            <style>
                body { background:#1e1e1e; color:#f5f5f5; font-family:monospace; padding:20px; }
                .log { border-bottom:1px solid #444; margin-bottom:12px; padding-bottom:10px; white-space:pre-wrap; }
                .error { color:#ff4d4f; }
                .critical { color:#ffa940; }
                .emergency { color:#ff7875; }
                .line { color:#aaa; font-size:0.9em; }
                .hint { color:#ffd666; font-size:0.85em; margin-top:4px; }
                h1 { margin-bottom: 20px; }
            </style></head><body><h1>Laravel Error Logs</h1>';

        // Jika tidak ada log error yang ditemukan
        if (empty($logs)) {
            $html .= '<p>Tidak ada error ditemukan pada log.</p>';
        } else {
            // Menampilkan setiap error log
            foreach ($logs as $err) {
                $log = htmlentities($err['text']);  // Menghindari XSS
                $line = $err['line'];
                $levelClass = strtolower($err['level']);

                // Cek dan ambil hint dari stack trace
                if (preg_match('/#\d+ (\S+\.php)\((\d+)\)/', $err['text'], $m)) {
                    $file = basename(str_replace('\\', '/', $m[1]));
                    $hint = "🪵 Stack trace: file <b>{$file}</b> baris <b>{$m[2]}</b>.";
                } else {
                    $hint = '❗ Error: cek pesan dan stack trace.';
                }

                // Menampilkan log dengan styling
                $html .= "<div class='log {$levelClass}'>
                    <div class='line'>📌 Baris: {$line} — Level: {$err['level']}</div>
                    {$log}
                    <div class='hint'>→ Hint: {$hint}</div>
                </div>";
            }
        }

        $html .= '</body></html>';
        return response($html);
    }
}
