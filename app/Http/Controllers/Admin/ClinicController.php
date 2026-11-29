<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClinicController extends Controller
{
    public function index(): View
    {
        return view('admin.clinics', [
            'clinics' => Clinic::query()->withCount('tickets')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'queue_prefix' => strtoupper(trim((string) $request->input('queue_prefix'))),
        ]);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'queue_prefix' => ['required', 'string', 'size:3', 'alpha', 'unique:clinics,queue_prefix'],
            'description' => ['nullable', 'string', 'max:500'],
            'service_minutes' => ['required', 'integer', 'between:1,120'],
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['slug'] = Clinic::query()
            ->where('slug', \Illuminate\Support\Str::slug($validated['name']))
            ->exists()
            ? \Illuminate\Support\Str::slug($validated['name']).'-'.strtolower($validated['queue_prefix'])
            : \Illuminate\Support\Str::slug($validated['name']);
        $validated['queue_prefix'] = strtoupper($validated['queue_prefix']);

        Clinic::create($validated);

        return back()->with('success', 'Poli baru berhasil ditambahkan.');
    }

    public function update(Request $request, Clinic $clinic): RedirectResponse
    {
        $request->merge([
            'queue_prefix' => strtoupper(trim((string) $request->input('queue_prefix'))),
        ]);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'queue_prefix' => ['required', 'string', 'size:3', 'alpha', Rule::unique('clinics', 'queue_prefix')->ignore($clinic->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'service_minutes' => ['required', 'integer', 'between:1,120'],
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['queue_prefix'] = strtoupper($validated['queue_prefix']);
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        if (Clinic::query()->where('slug', $validated['slug'])->where('id', '<>', $clinic->id)->exists()) {
            $validated['slug'] .= '-'.strtolower($validated['queue_prefix']);
        }

        $clinic->update($validated);

        return back()->with('success', 'Informasi poli berhasil diperbarui.');
    }

    public function toggle(Clinic $clinic): RedirectResponse
    {
        $clinic->update(['is_active' => ! $clinic->is_active]);

        return back()->with('success', $clinic->is_active ? 'Poli diaktifkan.' : 'Poli dinonaktifkan.');
    }
}
