<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PermitController extends Controller
{
    /**
     * Display a listing of the resource for students.
     */
    public function index()
    {
        $permits = Permit::where('student_id', Auth::id())
            ->with('type')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('permits.index', compact('permits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = PermitType::all();
        return view('permits.create', compact('types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'permit_type_id' => 'required|exists:permit_types,id',
            'permit_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'reason' => 'required|string|min:10|max:1000',
            'grade' => 'required|in:X,XI,XII',
            'major' => 'required|in:TKJ A,TKJ B,TKJ,AKL,ATPH,TSM,TKR'
        ]);

        // Cek apakah waktu selesai setelah waktu mulai
        $startTime = \Carbon\Carbon::createFromFormat('H:i', $validated['start_time']);
        $endTime = \Carbon\Carbon::createFromFormat('H:i', $validated['end_time']);
        
        if ($endTime->lte($startTime)) {
            return back()->withErrors([
                'end_time' => 'Waktu selesai harus setelah waktu mulai'
            ])->withInput();
        }

        // Update profil siswa dengan kelas dan jurusan
        $user = Auth::user();
        $user->update([
            'grade' => $validated['grade'],
            'major' => $validated['major']
        ]);

        // Hitung durasi dalam jam
        $durationHours = $startTime->diffInHours($endTime);
        $durationMinutes = $startTime->diffInMinutes($endTime) % 60;

        // Buat izin baru
        $permit = Permit::create([
            'student_id' => Auth::id(),
            'permit_type_id' => $validated['permit_type_id'],
            'permit_date' => $validated['permit_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'reason' => $validated['reason'],
            'status' => 'pending'
        ]);

        return redirect()->route('permits.index')
            ->with('success', 'Izin berhasil diajukan! Menunggu persetujuan guru.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permit $permit)
    {
        // Authorization check
        $user = Auth::user();
        
        if ($user->role === 'student') {
            // Siswa hanya bisa melihat izin mereka sendiri
            if ($permit->student_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }
        } elseif ($user->role === 'teacher') {
            // Semua guru bisa melihat semua izin siswa
            // Tidak ada pengecekan kelas lagi
        }
        // Admin bisa melihat semua izin (tidak perlu check)

        return view('permits.show', compact('permit'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permit $permit)
    {
        // Hanya student pemilik izin yang bisa menghapus, dan hanya jika status pending
        if (Auth::user()->role === 'student' && $permit->student_id === Auth::id() && $permit->status === 'pending') {
            $permit->delete();
            return redirect()->route('permits.index')
                ->with('success', 'Pengajuan izin berhasil dibatalkan.');
        }

        return redirect()->route('permits.index')
            ->with('error', 'Tidak dapat membatalkan pengajuan izin.');
    }
    
    /**
     * Display all permits for teacher management
     */
    public function teacherIndex()
    {
        // Cek apakah user adalah guru
        if (!Auth::user()->isTeacher()) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Ambil semua izin dari semua siswa (tanpa batasan kelas)
        $permits = Permit::with(['student', 'type', 'student.class', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('permits.teacher-index', compact('permits'));
    }

    /**
     * Approve a permit
     */
    public function approve(Request $request, $id)
    {
        // Cek apakah user adalah guru - HANYA GURU YANG BISA APPROVE
        if (!Auth::user()->isTeacher()) {
            abort(403, 'Hanya guru yang dapat menyetujui izin.');
        }

        $permit = Permit::findOrFail($id);
        
        // Cek status - hanya bisa approve izin yang pending
        if ($permit->status !== 'pending') {
            return redirect()->route('teacher.permits')
                ->with('error', 'Izin ini sudah diproses sebelumnya.');
        }
        
        // Semua guru bisa approve semua izin siswa (tanpa batasan kelas)

        DB::transaction(function () use ($permit) {
            $permit->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'rejection_reason' => null
            ]);
        });

        // Redirect kembali ke halaman sebelumnya atau ke daftar izin
        $redirectTo = $request->get('redirect_to', route('teacher.permits'));
        
        return redirect($redirectTo)
            ->with('success', 'Izin berhasil disetujui!');
    }

    /**
     * Reject a permit
     */
    public function reject(Request $request, $id)
    {
        // Cek apakah user adalah guru - HANYA GURU YANG BISA REJECT
        if (!Auth::user()->isTeacher()) {
            abort(403, 'Hanya guru yang dapat menolak izin.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500'
        ]);

        $permit = Permit::findOrFail($id);
        
        // Cek status - hanya bisa reject izin yang pending
        if ($permit->status !== 'pending') {
            return redirect()->route('teacher.permits')
                ->with('error', 'Izin ini sudah diproses sebelumnya.');
        }
        
        // Semua guru bisa reject semua izin siswa (tanpa batasan kelas)

        DB::transaction(function () use ($permit, $request) {
            $permit->update([
                'status' => 'rejected',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'rejection_reason' => $request->rejection_reason
            ]);
        });

        // Redirect kembali ke halaman sebelumnya atau ke daftar izin
        $redirectTo = $request->get('redirect_to', route('teacher.permits'));
        
        return redirect($redirectTo)
            ->with('success', 'Izin berhasil ditolak!');
    }

    /**
     * Generate tiket PDF untuk izin yang disetujui
     */
    public function generateTicket(Permit $permit)
    {
        // Authorization check - hanya siswa pemilik izin yang bisa generate tiket
        if (Auth::user()->role !== 'student' || $permit->student_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Hanya bisa generate tiket untuk izin yang sudah disetujui
        if ($permit->status !== 'approved') {
            abort(403, 'Hanya izin yang sudah disetujui yang bisa di-generate tiket.');
        }

        // Load data yang diperlukan
        $permit->load(['student', 'type', 'approver']);

        // Hitung durasi
        $start = \Carbon\Carbon::parse($permit->start_time);
        $end = \Carbon\Carbon::parse($permit->end_time);
        $totalMinutes = $start->diffInMinutes($end);
        $diffHours = floor($totalMinutes / 60);
        $diffMinutes = $totalMinutes % 60;

        // Generate PDF
        $pdf = Pdf::loadView('permits.ticket-pdf', compact('permit', 'start', 'end', 'diffHours', 'diffMinutes'));
        
        // Set paper size dan orientation
        $pdf->setPaper('a4', 'portrait');
        
        // Return PDF untuk download/view
        return $pdf->stream('tiket-izin-' . $permit->verification_code . '.pdf');
    }

    /**
     * Generate dan simpan PDF tiket, lalu return URL untuk WhatsApp
     */
    public function generateTicketForWhatsApp(Permit $permit)
    {
        // Authorization check
        if (Auth::user()->role !== 'student' || $permit->student_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($permit->status !== 'approved') {
            abort(403, 'Hanya izin yang sudah disetujui yang bisa di-generate tiket.');
        }

        // Load data
        $permit->load(['student', 'type', 'approver']);

        // Hitung durasi
        $start = \Carbon\Carbon::parse($permit->start_time);
        $end = \Carbon\Carbon::parse($permit->end_time);
        $totalMinutes = $start->diffInMinutes($end);
        $diffHours = floor($totalMinutes / 60);
        $diffMinutes = $totalMinutes % 60;

        // Pastikan direktori ada
        $directory = 'public/tickets';
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        // Nama file
        $filename = 'tiket-izin-' . $permit->id . '-' . $permit->verification_code . '.pdf';
        $filepath = $directory . '/' . $filename;

        // Generate PDF
        $pdf = Pdf::loadView('permits.ticket-pdf', compact('permit', 'start', 'end', 'diffHours', 'diffMinutes'));
        $pdf->setPaper('a4', 'portrait');

        // Simpan PDF
        Storage::put($filepath, $pdf->output());

        // URL file (menggunakan APP_URL dari config, bukan IP)
        $fileUrl = Storage::url('tickets/' . $filename);

        return response()->json([
            'success' => true,
            'file_url' => $fileUrl,
            'filename' => $filename
        ]);
    }
}