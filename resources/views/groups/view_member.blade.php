@extends('layout')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
    }

    .group-page {
        max-width: 850px;
        margin: 3rem auto;
        background: #ffffff;
        padding: 2.5rem;
        border-radius: 1.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    h2 {
        text-align: center;
        font-weight: bold;
        margin-bottom: 2rem;
    }

    h4 {
        font-weight: 600;
        color: #444;
        margin-top: 2.5rem;
    }

    .list-group-item {
        border: none;
        background-color: #f8f9fa;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }

    .list-group-item ul {
        padding-left: 1.2rem;
        margin-top: 0.5rem;
    }

    .list-group-item ul li {
        font-size: 0.95rem;
        color: #555;
    }

    .alert-success {
        border-radius: 0.75rem;
        font-weight: 500;
        text-align: center;
    }

    .expense-title {
        font-weight: bold;
        color: #222;
    }

    .small-text {
        font-size: 0.9rem;
        color: #777;
    }

    .btn-group-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
    }

    .custom-btn {
        padding: 0.6rem 1.4rem;
        font-weight: 600;
        border: none;
        border-radius: 0.65rem;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
        text-decoration: none;
        display: inline-block;
        font-size: 0.95rem;
    }

    .btn-blue {
        background-color: #e3f2fd;
        color: #0d6efd;
    }

    .btn-blue:hover {
        background-color: #cfe6fd;
        color: #084298;
    }

    .btn-green {
        background-color: #e6f4ea;
        color: #28a745;
    }

    .btn-green:hover {
        background-color: #ccebd6;
        color: #1e7e34;
    }

    .btn-gray {
        background-color: #f1f1f1;
        color: #555;
    }

    .btn-gray:hover {
        background-color: #e0e0e0;
        color: #222;
    }

    .btn-yellow {
        background-color: #fff9e6;
        color: #e0a800;
    }

    .btn-yellow:hover {
        background-color: #fff3cd;
        color: #c69500;
    }
</style>

<div class="group-page">
    <h2>Group: {{ $group->name }}</h2>

    @if(session('success'))
    <div class="alert alert-success mt-2" id="success-alert">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function() {
            let alertBox = document.getElementById('success-alert');
            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }, 3000);
    </script>
    @endif

    <h4>👥 Members</h4>
    @if(count($members) > 0)
    <ul class="list-group mt-3">
        @foreach($members as $member)
        <li class="list-group-item">{{ $member->member_name }}</li>
        @endforeach
    </ul>
    @else
    <p class="text-muted mt-3">No members in this group.</p>
    @endif

    <h4>💸 Expenses</h4>
    @if(count($expenses) > 0)
    <ul class="list-group mt-3">
        @foreach($expenses as $expense)
        <li class="list-group-item">
            <div class="expense-title">₹{{ number_format($expense->amount, 2) }} - {{ $expense->title ?? 'No Description' }}</div>
            <div class="small-text">Paid by: <strong>{{ $expense->paid_by }}</strong></div>
            <div class="small-text mt-2">Split among:</div>
            <ul>
                @foreach($expense->shares as $share)
                <li>{{ $share->member_name }} owes {{ $expense->paid_by }} ₹{{ number_format($share->share_amount, 2) }}</li>
                @endforeach
            </ul>
        </li>
        @endforeach
    </ul>
    @else
    <p class="text-muted mt-3">No expenses recorded.</p>
    @endif

    <div class="btn-group-actions">
        <a href="{{ url('/groups/' . $group->id . '/add-member') }}" class="custom-btn btn-blue">➕ Add Member</a>
        <a href="{{ url('/groups/' . $group->id . '/add_expense') }}" class="custom-btn btn-green">➕ Add Expense</a>
        <a href="{{ url('/groups') }}" class="custom-btn btn-gray">🔙 Back to Groups</a>
        <a href="{{ url('/groups/' . $group->id . '/settle-up') }}" class="custom-btn btn-yellow">💰 Settle Up</a>
    </div>
</div>
@endsection