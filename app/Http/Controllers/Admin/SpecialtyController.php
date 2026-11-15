<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SpecialtyController extends Controller
{
    /**
     * Store a newly created specialty with an auto-generated unique slug.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:specialties,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Specialty::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Specialty::create([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
            'is_active'   => true,
        ]);

        return redirect()->route('admin.settings.index', ['tab' => 'specialties'])
            ->with('success', "Specialty '{$validated['name']}' created successfully.");
    }

    /**
     * Toggle the active status of a specialty.
     */
    public function toggle(Specialty $specialty)
    {
        $specialty->update([
            'is_active' => !$specialty->is_active,
        ]);

        $statusText = $specialty->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.settings.index', ['tab' => 'specialties'])
            ->with('success', "Specialty '{$specialty->name}' {$statusText} successfully.");
    }
}
