<?php

namespace App\Http\Controllers;

use App\Models\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class KepalaMailController extends Controller
{
    /**
     * Display a listing of archived mails for Kepala.
     */
    public function index(Request $request)
    {
        // Hanya surat yang sudah diarsipkan
        $query = Mail::where('status', 'archived');

        // Filter jika perlu
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tgl_surat', [$request->from, $request->to]);
        }

        $mails = $query->latest()->paginate(10);
        return view('kepala.mails.index', compact('mails'));
    }

    public function pdf(Request $request)
    {
        $query = Mail::where('status', 'archived');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tgl_surat', [$request->from, $request->to]);
        }
        $mails = $query->get();
        $pdf = Pdf::loadView('kepala.mails.pdf', compact('mails'));
        return $pdf->download('arsip-surat.pdf');
    }

    /**
     * Display the specified archived mail.
     */
    public function show(Mail $mail)
    {
        // Pastikan hanya arsip
        if ($mail->status !== 'archived') {
            abort(403);
        }
        return view('kepala.mails.show', compact('mail'));
    }
}
