<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Services\DailyPersonaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonaSelectionController extends Controller
{
    public function index(Request $request): View
    {
        return view('persona.select', [
            'personas' => Persona::all(),
            'selected' => $request->user()->selectedPersona(),
        ]);
    }

    public function store(Request $request, DailyPersonaService $dailyPersona): RedirectResponse
    {
        $validated = $request->validate([
            'persona_id' => 'required|exists:personas,id',
        ]);

        $user = $request->user();

        if ($user->selectedPersona()) {
            return back()->with('error', 'You have already chosen a persona today.');
        }

        $persona = Persona::findOrFail($validated['persona_id']);
        $selection = $dailyPersona->select($user, $persona);

        return redirect()->route('dashboard')
            ->with('success', "You are {$persona->name} today. You earned {$selection->xp_earned} XP!");
    }
}
