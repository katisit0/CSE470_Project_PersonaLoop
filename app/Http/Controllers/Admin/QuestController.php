<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quest;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class QuestController extends Controller
{
    public function index()
    {
        $quests = Quest::with('persona')->get();
        return view('admin.quests.index', compact('quests'));
    }

    public function create()
    {
        $personas = Persona::all();
        return view('admin.quests.create', compact('personas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bondpoints_reward' => 'required|integer|min:0',
            'persona_id' => 'required|exists:personas,id',
        ]);

        Quest::create($request->all());

        return redirect()->route('admin.quests.index')->with('success', 'Quest created successfully.');
    }

    public function edit(Quest $quest)
    {
        $personas = Persona::all();
        return view('admin.quests.edit', compact('quest', 'personas'));
    }

    public function update(Request $request, Quest $quest)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bondpoints_reward' => 'required|integer|min:0',
            'persona_id' => 'required|exists:personas,id',
        ]);

        $quest->update($request->all());

        return redirect()->route('admin.quests.index')->with('success', 'Quest updated successfully.');
    }

    public function destroy(Quest $quest)
    {
        $quest->delete();
        return redirect()->route('admin.quests.index')->with('success', 'Quest deleted successfully.');
    }

}
