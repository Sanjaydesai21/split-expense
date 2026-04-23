@extends('layout')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
    }

    .settle-container {
        max-width: 950px;
        margin: 3rem auto;
        background: #fff;
        padding: 2.5rem;
        border-radius: 1.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    h2 {
        text-align: center;
        font-weight: bold;
        color: #333;
        margin-bottom: 2rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    thead {
        background-color: #e9ecef;
    }

    table th,
    table td {
        padding: 0.85rem 1rem;
        vertical-align: middle;
        text-align: center;
        font-size: 0.95rem;
        border: 1px solid #dee2e6;
    }

    tbody tr:nth-child(odd) {
        background-color: #f8f9fa;
    }

    .text-success {
        font-weight: 600;
        color: #28a745 !important;
    }

    .text-danger {
        font-weight: 600;
        color: #dc3545 !important;
    }

    .text-muted {
        font-weight: 600;
        color: #6c757d !important;
    }

    .btn-secondary {
        display: inline-block;
        background-color: #f1f1f1;
        color: #333;
        padding: 0.65rem 1.4rem;
        font-size: 0.95rem;
        font-weight: 600;
        border: none;
        border-radius: 0.7rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background-color: #d6d6d6;
        color: #000;
    }

    h4 {
        font-weight: 600;
        color: #444;
        margin-top: 2.5rem;
    }

    .mt-5.text-success {
        text-align: center;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .text-center {
        text-align: center;
    }

    @media (max-width: 768px) {

        table th,
        table td {
            font-size: 0.85rem;
            padding: 0.6rem;
        }
    }
</style>

<div class="settle-container">
    <h2>💰 Settle Up for Group: {{ $group->name }}</h2>

    {{-- Net Balance Table --}}
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Paid (₹)</th>
                <th>Owes (₹)</th>
                <th>Net Balance (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($balances as $b)
            <tr>
                <td>{{ $b['name'] }}</td>
                <td>{{ number_format($b['paid'], 2) }}</td>
                <td>{{ number_format($b['owed'], 2) }}</td>
                <td>
                    @if($b['net'] > 0)
                    <span class="text-success">Gets ₹{{ number_format($b['net'], 2) }}</span>
                    @elseif($b['net'] < 0)
                        <span class="text-danger">Owes ₹{{ number_format(abs($b['net']), 2) }}</span>
                        @else
                        <span class="text-muted">Settled</span>
                        @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Settlement Table --}}
    @if(isset($settlements) && count($settlements) > 0)
    <h4>📊 Who Owes Whom</h4>
    <table>
        <thead>
            <tr>
                <th>From</th>
                <th>To</th>
                <th>Amount (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($settlements as $s)
            <tr>
                <td>{{ $s['from'] }}</td>
                <td>{{ $s['to'] }}</td>
                <td><strong>₹{{ number_format($s['amount'], 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="mt-5 text-success">🎉 Everyone is already settled up!</p>
    @endif

    {{-- Back Button --}}
    <div class="mt-4 text-center">
        <a href="{{ url('/groups/' . $group->id) }}" class="btn-secondary">🔙 Back to Group</a>
    </div>
</div>
@endsection