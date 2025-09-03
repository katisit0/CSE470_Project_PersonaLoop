<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Persona;
use Illuminate\Support\Facades\File;


class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('admin.personas.index', compact('personas'));
    }

    public function create()
    {
        return view('admin.personas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $persona = new Persona();
        $persona->name = $request->name;
        $persona->description = $request->description;

        if ($request->hasFile('image')) {
            $filename = $request->name . '.' . $request->file('image')->getClientOriginalExtension();
            $path = public_path('images/' . $filename);

            // delete old file if exists
            if (File::exists($path)) {
                File::delete($path);
            }

            $request->file('image')->move(public_path('images'), $filename);
            $persona->image = 'images/' . $filename;
        }

        $persona->save();

        return redirect()->route('admin.personas.index')->with('success', 'Persona created successfully.');
    }

    public function edit(Persona $persona)
    {
        return view('admin.personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $persona->name = $request->name;
        $persona->description = $request->description;

        if ($request->hasFile('image')) {
            $filename = $request->name . '.' . $request->file('image')->getClientOriginalExtension();
            $path = public_path('images/' . $filename);

            // delete old file if exists
            if (File::exists($path)) {
                File::delete($path);
            }

            $request->file('image')->move(public_path('images'), $filename);
            $persona->image = 'images/' . $filename;
        }

        $persona->save();

        return redirect()->route('admin.personas.index')->with('success', 'Persona updated successfully.');
    }

    public function destroy(Persona $persona)
    {
        if ($persona->image && File::exists(public_path($persona->image))) {
            File::delete(public_path($persona->image));
        }

        $persona->delete();
        return redirect()->route('admin.personas.index')->with('success', 'Persona deleted successfully.');
    }
}
