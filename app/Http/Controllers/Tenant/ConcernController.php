<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Concern;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConcernController extends Controller
{
    private function threads(Request $request)
    {
        $user = $request->user();

        return $user->concerns()
            ->with('latestMessage')
            ->withCount(['messages as unread_count' => fn ($q) => $q->where('user_id', '!=', $user->id)->whereNull('read_at')])
            ->orderByDesc('last_message_at')
            ->get();
    }

    public function index(Request $request)
    {
        return view('tenant.concerns', ['threads' => $this->threads($request), 'active' => null]);
    }

    public function show(Request $request, Concern $concern)
    {
        abort_unless($concern->user_id === $request->user()->id, 404);

        $concern->markReadFor($request->user());
        $concern->load('messages.user');

        return view('tenant.concerns', ['threads' => $this->threads($request), 'active' => $concern]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'category' => ['required', Rule::in(Concern::CATEGORIES)],
            'body' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $concern = $request->user()->concerns()->create([
            'subject' => $data['subject'],
            'category' => $data['category'],
            'status' => 'open',
            'last_message_at' => now(),
        ]);
        $concern->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);

        return redirect()->route('tenant.concerns.show', $concern)->with('success', 'Your message was sent to the owner.');
    }

    public function reply(Request $request, Concern $concern)
    {
        abort_unless($concern->user_id === $request->user()->id, 404);

        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);

        $concern->messages()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);
        // A tenant reply re-opens a resolved concern.
        $concern->update(['last_message_at' => now(), 'status' => 'open']);

        return redirect()->route('tenant.concerns.show', $concern);
    }
}
