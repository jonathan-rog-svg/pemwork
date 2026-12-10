<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $q = trim((string) ($validated['q'] ?? ''));
        $categoryId = $validated['category_id'] ?? null;

        $tickets = Ticket::with('category')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
            ->when($categoryId !== null, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $selectedCategory = $categoryId !== null
            ? $categories->firstWhere('id', (int) $categoryId)
            : null;

        return view('tickets.index', compact(
            'tickets',
            'q',
            'categories',
            'categoryId',
            'selectedCategory'
        ));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }
}
