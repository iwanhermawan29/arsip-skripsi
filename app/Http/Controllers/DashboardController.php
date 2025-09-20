<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard based on role.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Dashboard untuk Kepala
        if ($user->role && $user->role->name === 'kepala') {
            $totalArchived = Mail::where('status', 'archived')->count();

            $typeCounts = [
                'in'  => Mail::where('status', 'archived')->where('type', 'in')->count(),
                'out' => Mail::where('status', 'archived')->where('type', 'out')->count(),
            ];

            // Hitung arsip per bulan (format YYYY-MM)
            $monthlyCounts = Mail::where('status', 'archived')
                ->selectRaw("DATE_FORMAT(tgl_surat, '%Y-%m') as month, COUNT(*) as count")
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('count', 'month')
                ->toArray();

            return view('dashboards.kepala', compact('totalArchived', 'typeCounts', 'monthlyCounts'));
        }

        // Dashboard untuk Admin
        if ($user->role && $user->role->name === 'admin') {

            $submittedCount = Mail::where('status', 'submitted')->count();
            // Hitung jumlah arsip yang sudah diarsipkan (archived)
            $archivedCount  = Mail::where('status', 'archived')->count();
            // Hitung jumlah pengguna
            $userCount      = User::count();

            // Distribusi tipe surat (submitted)
            $typeCounts = [
                'in'  => Mail::where('status', 'submitted')->where('type', 'in')->count(),
                'out' => Mail::where('status', 'submitted')->where('type', 'out')->count(),
            ];

            // Hitung pengiriman per bulan (YYYY-MM)
            $monthlyCounts = Mail::where('status', 'submitted')
                ->selectRaw("DATE_FORMAT(tgl_surat, '%Y-%m') as month, COUNT(*) as count")
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('count', 'month')
                ->toArray();

            return view('dashboards.admin', compact(
                'submittedCount',
                'archivedCount',
                'userCount',
                'typeCounts',
                'monthlyCounts'
            ));
        }

        // Dashboard untuk Pegawai
        if ($user->role && $user->role->name === 'pegawai') {


            $myDrafts     = Mail::where('created_by', $user->id)
                ->where('status', 'draft')
                ->count();
            $mySubmitted  = Mail::where('created_by', $user->id)
                ->where('status', 'submitted')
                ->count();
            $typeCounts   = [
                'in'  => Mail::where('created_by', $user->id)
                    ->where('type', 'in')
                    ->count(),
                'out' => Mail::where('created_by', $user->id)
                    ->where('type', 'out')
                    ->count(),
            ];
            $monthlyCounts = Mail::where('created_by', $user->id)
                ->selectRaw("DATE_FORMAT(tgl_surat,'%Y-%m') as month, COUNT(*) as count")
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('count', 'month')
                ->toArray();

            $myDrafts    = Mail::where('created_by', $user->id)->where('status', 'draft')->count();
            $mySubmitted = Mail::where('created_by', $user->id)->where('status', 'submitted')->count();
            return view('dashboards.pegawai', compact('myDrafts', 'mySubmitted', 'typeCounts', 'monthlyCounts'));
        }

        abort(403);
    }
}
