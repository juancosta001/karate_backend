<?php

namespace App\Http\Controllers\Api;

use App\Models\News;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NewsController extends Controller
{
    public function index()
    {
        // Obtener las noticias ordenadas por 'order' y solo las activas
        return News::where('status', 'active')->orderBy('order')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'order' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        return News::create($data);
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'order' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $news->update($data);

        return response()->json($news);
    }

    public function destroy($id)
    {
        News::destroy($id);

        return response()->json(['message' => 'News deleted']);
    }
}
