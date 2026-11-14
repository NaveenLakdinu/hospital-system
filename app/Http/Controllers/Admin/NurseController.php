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
        $search = $request->query('search');

        $nurses = User::where('role', 'nurse')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.nurses.index', compact('nurses', 'search'));
    }

    /**
     * Show the form for onboarding a new nurse.
     */
    public function create()
    {
        return view('admin.nurses.create');
    }
}
