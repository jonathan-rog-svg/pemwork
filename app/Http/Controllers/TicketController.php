<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $q = trim($filters['q'] ?? '');
        $categoryId = $filters['category_id'] ?? null;

        $baseQuery = $request->user()->tickets()
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%' . $q . '%'))
            ->when($categoryId, fn ($query, $id) => $query->where('category_id', $id));

        $statusCountsRaw = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusSummary = [
            'open' => (int) ($statusCountsRaw['open'] ?? 0),
            'in_progress' => (int) ($statusCountsRaw['in_progress'] ?? 0),
            'resolved' => (int) ($statusCountsRaw['resolved'] ?? 0),
        ];

        $tickets = (clone $baseQuery)
            ->with('category')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $selectedCategory = $categoryId
            ? $categories->firstWhere('id', (int) $categoryId)
            : null;

        return view('tickets.index', compact(
            'tickets',
            'categories',
            'q',
            'categoryId',
            'selectedCategory',
            'statusSummary'
        ));
    }

    public function create()
    {
        $ticket = new Ticket(['priority' => 'medium', 'status' => 'open']);
        $categories = Category::orderBy('name')->get();

        return view('tickets.create', compact('ticket', 'categories'));
    }

    private function rules(bool $updating = false): array
    {
        $rules = [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
        ];

        if ($updating) {
            $rules['status'] = ['required', 'in:open,in_progress,resolved'];
        }

        return $rules;
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['status'] = 'open';

        $ticket = $request->user()->tickets()->create($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $categories = Category::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->update($request->validate($this->rules(true)));

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Tiket dihapus.');
    }
}