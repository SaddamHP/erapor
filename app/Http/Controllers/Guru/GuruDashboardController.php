<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    public function index() {
        $user = Auth::user();
        $teacher = $user->teacher;

        if(!$teacher) {
            abort(403, 'Akun guru belum terhubung ke data guru');
        }

        $schoolClass = $teacher->schoolClass;
        $semester = Semester::where('is_active', true)->first();

        return view('guru.dashboard', compact('teacher', 'schoolClass', 'semester'));
    }
}
