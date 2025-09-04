<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\Request;

class NotesController extends Controller
{
    /**
     * Display a listing of the user's notes.
     */
    public function index()
    {
        $notes = auth()->user()->notes()->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Notes retrieved successfully',
            'data' => $notes
        ]);
    }

    /**
     * Store a newly created note.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $note = auth()->user()->notes()->create($data);

        return response()->json([
            'status' => true,
            'message' => 'Note created successfully',
            'data' => $note
        ], 201);
    }

    /**
     * Display the specified note.
     */
    public function show($id)
    {
        $note = auth()->user()->notes()->find($id);

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Note not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Note retrieved successfully',
            'data' => $note
        ]);
    }

    /**
     * Update the specified note.
     */
    public function update(Request $request, $id)
    {
        $note = auth()->user()->notes()->find($id);

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Note not found'
            ], 404);
        }

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        $note->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Note updated successfully',
            'data' => $note->fresh()
        ]);
    }

    /**
     * Remove the specified note.
     */
    public function destroy($id)
    {
        $note = auth()->user()->notes()->find($id);

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Note not found'
            ], 404);
        }

        $note->delete();

        return response()->json([
            'status' => true,
            'message' => 'Note deleted successfully'
        ]);
    }

    /**
     * Search through user's notes.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (!$query) {
            return response()->json([
                'status' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $notes = auth()->user()->notes()
            ->search($query)
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Search completed successfully',
            'data' => $notes,
            'search_query' => $query
        ]);
    }
}
