<?php

namespace App\Http\Controllers\Api;

use App\Models\Sensei;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SenseiController extends Controller
{
    public function index()
    {
        return Sensei::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'required|string',
            'image_url' => 'required|string',
        ]);

        return Sensei::create($data);
    }

    public function update(Request $request, $id)
    {
        $sensei = Sensei::findOrFail($id);
        $sensei->update($request->all());

        return response()->json($sensei);
    }

    public function destroy($id)
    {
        Sensei::destroy($id);

        return response()->json(['message' => 'Sensei deleted']);
    }
}
