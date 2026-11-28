<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('owner.announcements.index', ['announcements' => Announcement::feed()->paginate(15)]);
    }

    public function create()
    {
        return view('owner.announcements.form', ['announcement' => new Announcement()]);
    }

    public function store(Request $request)
    {
        Announcement::create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('owner.announcements.index')->with('success', 'Announcement posted. Tenants can see it now.');
    }

    public function edit(Announcement $announcement)
    {
        return view('owner.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->validated($request));

        return redirect()->route('owner.announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('owner.announcements.index')->with('success', 'Announcement deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);
        $data['is_pinned'] = $request->boolean('is_pinned');

        return $data;
    }
}
