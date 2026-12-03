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

    /**
     * Update the specified specialty details.
     */
    public function update(Request $request, Specialty $specialty)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:specialties,name,' . $specialty->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $slug = $specialty->slug;
        if ($specialty->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Specialty::where('slug', $slug)->where('id', '!=', $specialty->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $specialty->update([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->has('is_active') ? $request->boolean('is_active') : $specialty->is_active,
        ]);

        return redirect()->route('admin.settings.index', ['tab' => 'specialties'])
            ->with('success', "Specialty '{$specialty->name}' updated successfully.");
    }

    /**
     * Remove the specified specialty from storage.
     */
    public function destroy(Specialty $specialty)
    {
        $name = $specialty->name;
        $specialty->delete();

        return redirect()->route('admin.settings.index', ['tab' => 'specialties'])
            ->with('success', "Specialty '{$name}' deleted successfully.");
    }
}
