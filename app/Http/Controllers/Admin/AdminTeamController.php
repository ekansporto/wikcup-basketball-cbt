<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminTeamController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));

        $query = Team::with(['players' => fn($q) => $q->orderBy('no_punggung', 'asc')])
            ->withCount('players')
            ->orderBy('nama_tim', 'asc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_tim', 'like', "%{$search}%")
                  ->orWhereHas('players', function ($p) use ($search) {
                      $p->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        $allTeams = Team::with(['players' => fn($q) => $q->orderBy('no_punggung', 'asc')])->withCount('players')->orderBy('nama_tim', 'asc')->get();
        $teams = $query->paginate(10)->withQueryString();

        return view('admin.teams.index', compact('teams', 'allTeams', 'search'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tim' => ['required', 'string', 'max:100', 'unique:ms_teams,nama_tim'],
            'kategori' => ['required', 'in:Putra,Putri'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
        ], [
            'nama_tim.required' => 'Nama tim wajib diisi.',
            'nama_tim.unique' => 'Nama tim ini sudah ada.',
            'kategori.required' => 'Kategori tim wajib dipilih.',
            'kategori.in' => 'Kategori harus Putra atau Putri.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('teams', 'public');
        }

        Team::create([
            'nama_tim' => $validated['nama_tim'],
            'kategori' => $validated['kategori'],
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.teams.index')->with('success', 'Tim berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $validated = $request->validate([
            'nama_tim' => ['required', 'string', 'max:100', 'unique:ms_teams,nama_tim,' . $team->id_team . ',id_team'],
            'kategori' => ['required', 'in:Putra,Putri'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
        ], [
            'nama_tim.required' => 'Nama tim wajib diisi.',
            'nama_tim.unique' => 'Nama tim ini sudah ada.',
            'kategori.required' => 'Kategori tim wajib dipilih.',
            'kategori.in' => 'Kategori harus Putra atau Putri.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        $logoPath = $team->logo;
        if ($request->hasFile('logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('teams', 'public');
        }

        $team->update([
            'nama_tim' => $validated['nama_tim'],
            'kategori' => $validated['kategori'],
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.teams.index')->with('success', 'Data tim berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        if ($team->logo && Storage::disk('public')->exists($team->logo)) {
            Storage::disk('public')->delete($team->logo);
        }
        $team->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Tim berhasil dihapus!');
    }
}
