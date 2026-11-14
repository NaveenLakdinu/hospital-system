<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class NurseController extends Controller
{
    /**
     * Display a listing of all nurses.
     */
    public function index(Request $request)
    {
        $nurses = User::where('role', 'nurse')
            ->latest()
            ->paginate(10);

        return view('admin.nurses.index', compact('nurses'));
    }
}
