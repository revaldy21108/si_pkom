<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use Illuminate\Http\Request;

class CompetencyController extends Controller
{
    /**
     * Mengambil profil mahasiswa yang sedang login.
     */
    private function getStudentProfile(Request $request)
    {
        $profile = $request->user()->studentProfile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        return $profile;
    }

    /**
     * Menampilkan daftar kompetensi.
     */
    public function index(Request $request)
    {
        $profile = $this->getStudentProfile($request);

        $competencies = $profile->competencies()
            ->latest()
            ->paginate(10);

        return view('competencies.index', compact('competencies'));
    }

    /**
     * Menampilkan formulir tambah kompetensi.
     */
    public function create()
    {
        return view('competencies.create');
    }

    /**
     * Menyimpan kompetensi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'level' => ['required', 'in:Dasar,Menengah,Mahir'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $profile = $this->getStudentProfile($request);

        $profile->competencies()->create($validated);

        return redirect()
            ->route('mahasiswa.competencies.index')
            ->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit kompetensi.
     */
    public function edit(Request $request, Competency $competency)
    {
        $profile = $this->getStudentProfile($request);

        $competency = $profile->competencies()
            ->findOrFail($competency->id);

        return view('competencies.edit', compact('competency'));
    }

    /**
     * Memperbarui kompetensi.
     */
    public function update(Request $request, Competency $competency)
    {
        $profile = $this->getStudentProfile($request);

        $competency = $profile->competencies()
            ->findOrFail($competency->id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'level' => ['required', 'in:Dasar,Menengah,Mahir'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $competency->update($validated);

        return redirect()
            ->route('mahasiswa.competencies.index')
            ->with('success', 'Kompetensi berhasil diperbarui.');
    }

    /**
     * Menghapus kompetensi.
     */
    public function destroy(Request $request, Competency $competency)
    {
        $profile = $this->getStudentProfile($request);

        $competency = $profile->competencies()
            ->findOrFail($competency->id);

        $competency->delete();

        return redirect()
            ->route('mahasiswa.competencies.index')
            ->with('success', 'Kompetensi berhasil dihapus.');
    }
}