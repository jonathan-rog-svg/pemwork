@extends('layouts.app')

@php
  $statusLabels = [
      'open' => 'Open (Baru / Menunggu)',
      'in_progress' => 'In Progress (Sedang Diproses)',
      'resolved' => 'Resolved (Selesai)',
  ];
@endphp

@section('content')
  <h1>{{ $ticket->title }}</h1>

  <p><strong>Kategori:</strong> {{ $ticket->category?->name ?? '-' }}</p>
  <p><strong>Prioritas:</strong> {{ $ticket->priority }}</p>
  <p>
    <strong>Status:</strong>
    <span>[{{ $statusLabels[$ticket->status] ?? $ticket->status }}]</span>
  </p>

  <h2>Deskripsi</h2>
  <p>{{ $ticket->description }}</p>

  <p>
    <a href="{{ route('tickets.edit', $ticket) }}">Edit</a>
  </p>

  <form method="post" action="{{ route('tickets.destroy', $ticket) }}"
        onsubmit="return confirm('Hapus tiket ini?')">
    @csrf
    @method('DELETE')
    <button type="submit">Hapus</button>
  </form>

  <p><a href="{{ route('tickets.index') }}">Kembali ke daftar tiket</a></p>
@endsection