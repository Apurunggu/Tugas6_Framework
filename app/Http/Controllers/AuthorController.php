<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // 🔹 GET /api/authors
    public function index()
    {
        return response()->json(Author::all(), 200);
    }

    // 🔹 GET /api/authors/{id}
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        return response()->json($author, 200);
    }

    // 🔹 POST /api/authors
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'country' => 'nullable|string|max:100',
        ]);

        $author = Author::create($request->only(['name', 'country']));
        return response()->json(['message' => 'Author berhasil ditambahkan', 'data' => $author], 201);
    }

    // 🔹 PUT /api/authors/{id}
    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'country' => 'nullable|string|max:100',
        ]);

        $author->update($request->only(['name', 'country']));
        return response()->json(['message' => 'Author berhasil diperbarui', 'data' => $author], 200);
    }

    // 🔹 DELETE /api/authors/{id}
    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        $author->delete();
        return response()->json(['message' => 'Author berhasil dihapus'], 200);
    }
}
