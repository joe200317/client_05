@extends('layouts.admin')

@section('title', 'Session Bookings')

@push('styles')
<style>
    tr.booking-row { cursor:pointer; transition:background .15s ease; }
    tr.booking-row:hover { background:#f7faf3; }
    .badge { display:inline-block; padding:3px 9px; border-radius:999px; font-size:11px; font-weight:700; background:var(--brand-soft); color:var(--brand-deep); }
    .empty-note { color:var(--text-muted); font-size:14px; margin:0; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Inbox</p>
            <h1 class="page-title">Session bookings</h1>
            <p class="page-subtitle">Requests submitted from the Book a Session modal.</p>
        </div>
    </div>

    <div class="card">
        @if($bookings->isEmpty())
            <p class="empty-note">No session bookings yet.</p>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Program</th>
                            <th>Date / Timing</th>
                            <th>Mode</th>
                            <th>Received</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr class="booking-row" onclick="window.location='{{ route('admin.bookings.show', $booking) }}'">
                                <td>
                                    <strong>{{ $booking->name }}</strong>
                                    <div style="color:var(--text-muted);font-size:12px;margin-top:3px;">{{ $booking->email }}</div>
                                    @if ($booking->phone)
                                        <div style="color:var(--text-muted);font-size:12px;margin-top:2px;">{{ $booking->phone }}</div>
                                    @endif
                                </td>
                                <td>{{ $booking->program }}</td>
                                <td>
                                    <div>{{ $booking->preferred_date?->format('d M Y') ?: '—' }}</div>
                                    <div style="color:var(--text-muted);font-size:12px;margin-top:3px;">{{ $booking->timing }}</div>
                                </td>
                                <td>{{ $booking->consultation_mode ?: '—' }}</td>
                                <td>{{ $booking->created_at?->format('d M Y, h:i A') }}</td>
                                <td><span class="badge">{{ ucfirst($booking->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
