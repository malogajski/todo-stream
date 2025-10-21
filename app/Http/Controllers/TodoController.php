<?php

namespace App\Http\Controllers;

use App\Commands\CompleteTodo;
use App\Commands\CreateTodo;
use App\Commands\DeleteTodo;
use App\Commands\ReopenTodo;
use App\Enums\TodoStatus;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::whereNot('status', TodoStatus::DELETED)
            ->latest()
            ->get();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $ip = $request->ip();

        $todoCount = Todo::where('ip', $ip)
            ->whereNot('status', TodoStatus::DELETED)
            ->count();

        if ($todoCount >= 3) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Maximum 3 todos per IP allowed',
                ], 422);
            }

            return back()->withErrors(['title' => 'Maximum 3 todos per IP allowed']);
        }

        $uuid = CreateTodo::handle($request->title, $ip);

        if ($request->expectsJson()) {
            return response()->json([
                'uuid'    => $uuid,
                'message' => 'Todo created successfully',
            ], 201);
        }

        return back()->with('success', 'Todo created successfully');
    }

    public function toggleStatus(Request $request, string $uuid)
    {
        $todo = Todo::where('uuid', $uuid)->firstOrFail();

        if ($todo->status === TodoStatus::COMPLETED) {
            ReopenTodo::handle($uuid);
            $message = 'Todo reopened successfully';
        } else {
            CompleteTodo::handle($uuid);
            $message = 'Todo completed successfully';
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function destroy(Request $request, string $uuid)
    {
        DeleteTodo::handle($uuid);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Todo deleted successfully']);
        }

        return back()->with('success', 'Todo deleted successfully');
    }
}
