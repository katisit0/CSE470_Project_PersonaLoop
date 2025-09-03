<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Achievement;

class AdminAchievementController extends Controller
{
    // Show all achievements
    public function index()
    {
        $achievements = Achievement::all();
        return view('admin.achievements.index', compact('achievements'));
    }

    // Show form to create a new achievement
    public function create()
    {
        return view('admin.achievements.create');
    }

    // Store a new achievement
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:xp,quest,streak,journal,persona_lvl',
            'xp_reward' => 'nullable|integer|min:0',
            'icon' => 'nullable|string|max:255'
        ]);

        Achievement::create($request->all());

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Achievement created successfully.');
    }

    // Show form to edit an achievement
    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', compact('achievement'));
    }

    // Update an achievement
    public function update(Request $request, Achievement $achievement)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:xp,quest,streak,journal,persona_lvl',
            'xp_reward' => 'nullable|integer|min:0',
            'icon' => 'nullable|string|max:255'
        ]);

        $achievement->update($request->all());

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Achievement updated successfully.');
    }

    // Delete an achievement
    public function destroy(Achievement $achievement)
    {
        $achievement->delete();

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Achievement deleted successfully.');
    }
}