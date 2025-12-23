<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use App\Models\Classes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $data = [];

        switch ($user->role) {
            case 'student':
                $data['permits'] = Permit::where('student_id', $user->id)
                    ->with('type')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
                $data['stats'] = [
                    'total' => Permit::where('student_id', $user->id)->count(),
                    'pending' => Permit::where('student_id', $user->id)->where('status', 'pending')->count(),
                    'approved' => Permit::where('student_id', $user->id)->where('status', 'approved')->count(),
                ];
                break;

            case 'teacher':
                // Semua guru bisa melihat semua izin
                $data['permits'] = Permit::where('status', 'pending')
                    ->with(['student', 'type', 'student.class'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
                    
                $data['stats'] = [
                    'pending' => Permit::where('status', 'pending')->count(),
                    'approved_today' => Permit::where('status', 'approved')
                        ->whereDate('approved_at', today())
                        ->count(),
                    'rejected_today' => Permit::where('status', 'rejected')
                        ->whereDate('approved_at', today())
                        ->count(),
                ];
                break;

            case 'admin':
                $data['stats'] = [
                    'total_permits' => Permit::count(),
                    'total_students' => \App\Models\User::where('role', 'student')->count(),
                    'pending_permits' => Permit::where('status', 'pending')->count(),
                    'total_teachers' => \App\Models\User::where('role', 'teacher')->count(),
                    'total_classes' => Classes::count(),
                ];
                break;

            default:
                $data['stats'] = [
                    'message' => 'Selamat datang di SKADUTA E-Permit'
                ];
                break;
        }

        return view('dashboard', $data);
    }
}