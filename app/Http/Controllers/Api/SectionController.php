<?php

namespace App\Http\Controllers\Api;

use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SectionController extends Controller
{
    public function index()
    {
        return Section::orderBy('order')->get(); // Obtener las secciones ordenadas por "order"
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        return Section::create($data);
    }

    public function update(Request $request, $id)
    {
        $section = Section::findOrFail($id);
        $section->update($request->all());

        return response()->json($section);
    }

    public function destroy($id)
    {
        Section::destroy($id);

        return response()->json(['message' => 'Section deleted']);
    }
}
