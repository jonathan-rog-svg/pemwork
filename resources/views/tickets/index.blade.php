@extends('layouts.app')

@php
  $statusLabels = [
      'open' => 'Open',
      'in_progress' => 'In Progress',
      'resolved' => 'Resolved',
  ];
@endphp

@section('content')
  <h1>Daftar tiket</h1>

  <p><a href="{{ route('tickets.create') }}">Buat tiket baru</a></p>

  <p>
    <strong>Ringkasan status:</strong>
    <span>[Open: {{ $statusSummary['open'] }}]</span>
    <span>[In Progress: {{ $statusSummary['in_progress'] }}]</span>
    <span>[Resolved: {{ $statusSummary['resolved'] }}]</span>
    <br>
    <small>Catatan: Ringkasan menghitung seluruh data sesuai filter aktif (bukan hanya 5 baris halaman aktif).</small>
  </p>

  <form method="get" action="{{ route('tickets.index') }}">
    <label>
      Cari judul
      <input name="q" value="{{ $q }}" maxlength="120">
    </label>

    <label>
      Kategori
      <select name="category_id">
        <option value="">Semua kategori</option>
        @foreach($categories as $category)
          <option value="{{ $category->id }}" @selected((string)$categoryId === (string)$category->id)>
            {{ $category->name }}
          </option>
        @endforeach
      </select>
    </label>

    <button type="submit">Cari</button>
  </form>

  @if($selectedCategory)
    <p>Filter kategori: <strong>{{ $selectedCategory->name }}</strong></p>
  @endif

  <table>
    <thead>
      <tr>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Prioritas</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($tickets as $ticket)
        <tr>
          <td>
            <a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a>
          </td>
          <td>{{ $ticket->category?->name ?? '-' }}</td>
          <td>{{ $ticket->priority }}</td>
          <td>
            <span>[{{ $statusLabels[$ticket->status] ?? $ticket->status }}]</span>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4">Belum ada tiket yang sesuai.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  @if($tickets->previousPageUrl())
    <a href="{{ $tickets->previousPageUrl() }}">Sebelumnya</a>
  @endif

  @if($tickets->nextPageUrl())
    <a href="{{ $tickets->nextPageUrl() }}">Berikutnya</a>
  @endif
@endsection