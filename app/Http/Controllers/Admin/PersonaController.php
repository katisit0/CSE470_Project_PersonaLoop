<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PersonaController extends Controller
{
    public function index(): View
    {
        return view('admin.personas.index', ['personas' => Persona::all()]);
    }

    public function create(): View
    {
        return view('admin.personas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Persona);

        return redirect()->route('admin.personas.index')->with('success', 'Persona created successfully.');
    }

    public function edit(Persona $persona): View
    {
        return view('admin.personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona): RedirectResponse
    {
        $this->save($request, $persona);

        return redirect()->route('admin.personas.index')->with('success', 'Persona updated successfully.');
    }

    public function destroy(Persona $persona): RedirectResponse
    {
        $this->deleteImage($persona);
        $persona->delete();

        return redirect()->route('admin.personas.index')->with('success', 'Persona deleted successfully.');
    }

    private function save(Request $request, Persona $persona): void
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $persona->fill(['name' => $validated['name'], 'description' => $validated['description']]);

        if ($image = $request->file('image')) {
            $this->deleteImage($persona);
            $filename = Str::slug($validated['name']).'-'.Str::random(8).'.'.$image->extension();
            $image->move(public_path('images'), $filename);
            $persona->image = 'images/'.$filename;
        }

        $persona->save();
    }

    private function deleteImage(Persona $persona): void
    {
        if ($persona->image) {
            File::delete(public_path($persona->image));
        }
    }
}
