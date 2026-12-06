<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\PracticeSession;
use Illuminate\View\View;

class PracticeSessionController extends Controller
{
    /**
     * Display practice sessions for members.
     */
    public function index(): View
    {
        $sessions = PracticeSession::orderBy('practice_date', 'desc')->paginate(10);

        return view('anggota.practice-sessions.index', compact('sessions'));
    }
}
