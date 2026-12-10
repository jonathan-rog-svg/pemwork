<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $q = $validated['q'] ?? null;
        $categoryId = $validated['category_id'] ?? null;

        $tickets = Ticket::with('category')
            ->when($q, fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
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
            'selectedCategory'
        ));
    }

    public function create()
    {
        $ticket = new Ticket(['priority' => 'medium', 'status' => 'open']);
        $categories = Category::orderBy('name')->get();

        return view('tickets.create', compact('ticket', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'title.required' => 'Judul tiket wajib diisi.',
            'title.min' => 'Judul tiket minimal :min karakter.',
            'title.max' => 'Judul tiket maksimal :max karakter.',
            'description.required' => 'Deskripsi tiket wajib diisi.',
            'description.min' => 'Deskripsi tiket minimal :min karakter.',
            'description.max' => 'Deskripsi tiket maksimal :max karakter.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'priority.in' => 'Prioritas harus bernilai low, medium, atau high.',
        ]);

        $data['user_id'] = User::where('email', 'alya@example.test')
            ->firstOrFail()
            ->id;
        $data['status'] = 'open';

        $ticket = Ticket::create($data);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }
}