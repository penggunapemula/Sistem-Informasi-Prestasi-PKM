<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    private const CATEGORIES = ['layanan' => 'Layanan', 'pkm' => 'PKM', 'prestasi' => 'Prestasi', 'kompetisi' => 'Kompetisi', 'administrasi' => 'Administrasi', 'info' => 'Informasi'];

    public function index()
    {
        return view('admin.announcements.index', ['announcements' => Announcement::with('author')->latest('id')->paginate(12), 'categories' => self::CATEGORIES]);
    }

    public function create()
    {
        return view('admin.announcements.form', ['announcement' => new Announcement(['is_published' => true, 'category' => 'info']), 'categories' => self::CATEGORIES]);
    }

    public function store(Request $request, ActivityLogger $log): RedirectResponse
    {
        $a = Announcement::create($this->data($request) + ['created_by' => $request->user()->id]);
        $log->log($request->user(), 'announcement.created', "Membuat pengumuman: {$a->title}", $a);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman dibuat.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', ['announcement' => $announcement, 'categories' => self::CATEGORIES]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->data($request));

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman dihapus.');
    }

    /** @return array<string,mixed> */
    private function data(Request $request): array
    {
        $d = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'in:'.implode(',', array_keys(self::CATEGORIES))],
            'expires_at' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        return $d + ['is_published' => $request->boolean('is_published'), 'published_at' => now()];
    }
}
