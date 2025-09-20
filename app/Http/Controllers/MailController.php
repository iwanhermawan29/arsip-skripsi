<?php

namespace App\Http\Controllers;

use App\Models\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Role-based listing:
        if ($user->role && $user->role->name === 'admin') {
            // Admin melihat surat yang sudah dikirim (submitted)
            $query = Mail::where('status', 'submitted');
        } else {
            // Pegawai hanya melihat miliknya (draft+submitted)
            $query = Mail::where('created_by', $user->id);
        }

        // filter by type dan rentang tanggal jika ada
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tgl_surat', [$request->from, $request->to]);
        }

        $mails = $query->latest()->paginate(10);

        // pilih view berdasarkan role
        if ($user->role && $user->role->name === 'admin') {
            $view = 'admin.mails.index';
        } else {
            $view = 'pegawai.mails.index';
        }

        return view($view, compact('mails'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.mails.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type'       => 'required|in:in,out',
            'tgl_surat'  => 'required|date',
            'perihal'    => 'required|string',
            'pengirim'   => 'nullable|string',
            'penerima'   => 'nullable|string',
            'keterangan' => 'nullable|string',
            'file_path'  => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // generate nomor surat otomatis
        $dateCode = now()->format('Ymd');
        $count    = Mail::whereDate('created_at', today())->count() + 1;
        $data['no_surat'] = "SURAT/{$dateCode}/" . Str::padLeft($count, 3, '0');

        // handle upload PDF
        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('attachments', 'public');
        }

        // set created_by dan status langsung submitted
        $data['created_by'] = $userId = Auth::id();
        $data['status']     = 'submitted';

        $mail = Mail::create($data);
        $mail->logs()->create([
            'user_id' => $userId,
            'action'  => 'submitted',
        ]);

        return redirect()->route('pegawai.mails.index')
            ->with('success', 'Surat berhasil dikirim ke admin.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mail $mail)
    {
        $user = Auth::user();
        // pegawai hanya miliknya, admin bisa semua submitted
        if ($user->role && $user->role->name === 'pegawai' && $mail->created_by !== $user->id) {
            abort(403);
        }
        $view = ($user->role && $user->role->name === 'admin')
            ? 'admin.mails.show'
            : 'pegawai.mails.show';
        return view($view, compact('mail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mail $mail)
    {
        if ($mail->created_by !== Auth::id() || $mail->status !== 'submitted') {
            abort(403);
        }
        return view('pegawai.mails.edit', compact('mail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mail $mail)
    {
        if ($mail->created_by !== Auth::id() || $mail->status !== 'submitted') {
            abort(403);
        }

        $data = $request->validate([
            'type'       => 'required|in:in,out',
            'tgl_surat'  => 'required|date',
            'perihal'    => 'required|string',
            'pengirim'   => 'nullable|string',
            'penerima'   => 'nullable|string',
            'keterangan' => 'nullable|string',
            'file_path'  => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('file_path')) {
            if ($mail->file_path) {
                Storage::disk('public')->delete($mail->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('attachments', 'public');
        }

        $mail->update($data);
        $mail->logs()->create([
            'user_id' => Auth::id(),
            'action'  => 'updated',
        ]);

        return redirect()->route('pegawai.mails.index')
            ->with('success', 'Surat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mail $mail)
    {
        if ($mail->created_by !== Auth::id() || $mail->status !== 'draft') {
            abort(403);
        }

        $mail->logs()->create([
            'user_id' => Auth::id(),
            'action'  => 'deleted',
        ]);
        if ($mail->file_path) {
            Storage::disk('public')->delete($mail->file_path);
        }
        $mail->delete();

        return redirect()->route('pegawai.mails.index')
            ->with('success', 'Surat berhasil dihapus.');
    }

    /**
     * Archive a mail (for admin).
     */
    public function archive(Mail $mail)
    {
        $user = Auth::user();
        if (!($user->role && $user->role->name === 'admin') || $mail->status !== 'submitted') {
            abort(403);
        }

        $mail->update([
            'status'      => 'archived',
            'archived_at' => now(),
        ]);
        $mail->logs()->create([
            'user_id' => $user->id,
            'action'  => 'archived',
        ]);

        return back()->with('success', 'Surat berhasil diarsipkan.');
    }
}
