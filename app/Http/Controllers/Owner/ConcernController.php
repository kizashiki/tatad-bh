<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Concern;
use Illuminate\Http\Request;

class ConcernController extends Controller
{
    private function threads(Request $request)
    {
        $owner = $request->user();
        $status = $request->query('status', 'open');
        $search = trim((string) $request->query('q'));

        return Concern::with(['user.activeTenancy.room', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->where('user_id', '!=', $owner->id)->whereNull('read_at')])
            ->when(in_array($status, ['open', 'resolved'], true), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('subject', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))))
            ->orderByDesc('last_message_at')
            ->get();
    }

    public function index(Request $request)
    {
        return view('owner.concerns', [
            'threads' => $this->threads($request),
            'active' => null,
            'status' => $request->query('status', 'open'),
            'search' => $request->query('q'),
        ]);
    }

    public function show(Request $request, Concern $concern)
    {
        $concern->markReadFor($request->user());
        $concern->load(['messages.user', 'user.activeTenancy.room']);

        return view('owner.concerns', [
            'threads' => $this->threads($request),
            'active' => $concern,
            'status' => $request->query('status', 'open'),
            'search' => $request->query('q'),
        ]);
    }

    public function reply(Request $request, Concern $concern)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
            'resolve' => ['nullable', 'boolean'],
        ]);

        $concern->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);
        $concern->update([
            'last_message_at' => now(),
            'status' => $request->boolean('resolve') ? 'resolved' : $concern->status,
        ]);

        return redirect()->route('owner.concerns.show', [$concern, 'status' => $request->boolean('resolve') ? 'resolved' : $request->query('status', 'open')])
            ->with('success', $request->boolean('resolve') ? 'Reply sent and concern marked resolved.' : 'Reply sent.');
    }

    public function toggleStatus(Concern $concern)
    {
        $concern->update(['status' => $concern->isOpen() ? 'resolved' : 'open']);

        return redirect()->route('owner.concerns.show', [$concern, 'status' => $concern->status])
            ->with('success', 'Concern marked '.$concern->status.'.');
    }
}
