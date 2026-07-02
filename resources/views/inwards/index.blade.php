@extends('layout')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Inward / Outward Entries</h2>
        <a href="{{ route('inwards.create') }}" class="btn btn-primary">+ Add Entry</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:120px;">Inward ID</th>
                <th>Date</th>
                <th>Category</th>
                <th>Material</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inwards as $inward)
                <tr>
                    <td>{{ $inward->id }}</td>
                    <td>{{ $inward->date->format('Y-m-d') }}</td>
                    <td>{{ $inward->category?->name ?? '—' }}</td>
                    <td>{{ $inward->material?->name ?? '—' }}</td>
                    {{-- Colour negative quantities red so outward movements are visible at a glance. --}}
                    <td class="{{ $inward->quantity < 0 ? 'neg' : 'pos' }}">
                        {{ number_format($inward->quantity, 2) }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No entries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
