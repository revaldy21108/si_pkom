<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    private function profile(Request $request)
    {
        $profile = $request->user()->studentProfile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        return $profile;
    }

    public function index(Request $request)
    {
        $portfolios = $this->profile($request)
            ->portfolios()
            ->latest()
            ->paginate(10);

        return view('portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        return view('portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', 'in:proyek,sertifikat,pengalaman'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'issued_at' => ['nullable', 'date'],
        ]);

        unset($validated['file']);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')
                ->store('portfolios', 'public');
        }

        $this->profile($request)->portfolios()->create($validated);

        return redirect()
            ->route('mahasiswa.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Request $request, Portfolio $portfolio)
    {
        $portfolio = $this->profile($request)
            ->portfolios()
            ->findOrFail($portfolio->id);

        return view('portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $portfolio = $this->profile($request)
            ->portfolios()
            ->findOrFail($portfolio->id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', 'in:proyek,sertifikat,pengalaman'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'issued_at' => ['nullable', 'date'],
        ]);

        unset($validated['file']);

        if ($request->hasFile('file')) {
            if ($portfolio->file_path) {
                Storage::disk('public')->delete($portfolio->file_path);
            }

            $validated['file_path'] = $request->file('file')
                ->store('portfolios', 'public');
        }

        $portfolio->update($validated);

        return redirect()
            ->route('mahasiswa.portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Request $request, Portfolio $portfolio)
    {
        $portfolio = $this->profile($request)
            ->portfolios()
            ->findOrFail($portfolio->id);

        if ($portfolio->file_path) {
            Storage::disk('public')->delete($portfolio->file_path);
        }

        $portfolio->delete();

        return redirect()
            ->route('mahasiswa.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}