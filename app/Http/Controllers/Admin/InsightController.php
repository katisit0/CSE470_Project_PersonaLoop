<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    // List all insights
    public function index()
    {
        $insights = Insight::latest()->paginate(10);

        return view('admin.insights.index', compact('insights'));
    }

    // Show create form
    public function create()
    {
        return view('admin.insights.create');
    }

    // Store new insight
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Insight::create($request->only('message'));

        return redirect()->route('admin.insights.index')->with('success', 'Insight created successfully.');
    }

    // Show edit form
    public function edit(Insight $insight)
    {
        return view('admin.insights.edit', compact('insight'));
    }

    // Update existing insight
    public function update(Request $request, Insight $insight)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $insight->update($request->only('message'));

        return redirect()->route('admin.insights.index')->with('success', 'Insight updated successfully.');
    }

    // Delete insight
    public function destroy(Insight $insight)
    {
        $insight->delete();

        return redirect()->route('admin.insights.index')->with('success', 'Insight deleted successfully.');
    }
}
