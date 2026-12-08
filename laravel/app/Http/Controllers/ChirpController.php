<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChirpController extends Controller
{
    public function index(): View
    {
        $chirps = Chirp::with('user')->latest()->paginate(20);

        return view('chirps.index', compact('chirps'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->chirps()->create($validated);

        return redirect()->route('chirps.index')->with('status', 'Įrašas paskelbtas.');
    }

    public function edit(Chirp $chirp): View
    {
        abort_unless($chirp->user_id === auth()->id(), 403);

        return view('chirps.edit', compact('chirp'));
    }

    public function update(Request $request, Chirp $chirp): RedirectResponse
    {
        abort_unless($chirp->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:255'],
        ]);

        $chirp->update($validated);

        return redirect()->route('chirps.index')->with('status', 'Įrašas atnaujintas.');
    }

    public function destroy(Request $request, Chirp $chirp): RedirectResponse
    {
        abort_unless($chirp->user_id === $request->user()->id, 403);

        $chirp->delete();

        return redirect()->route('chirps.index')->with('status', 'Įrašas ištrintas.');
    }
}
