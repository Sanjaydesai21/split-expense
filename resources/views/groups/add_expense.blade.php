@extends('layout')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
    }

    .add-expense-card {
        max-width: 700px;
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
        color: #333;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 0.4rem;
        display: block;
        color: #555;
    }

    .form-control {
        border-radius: 0.75rem;
        padding: 0.6rem 1rem;
        font-size: 1rem;
        border: 1px solid #ccc;
        width: 100%;
        box-sizing: border-box;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.15rem rgba(40, 167, 69, 0.15);
        outline: none;
    }

    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 0.6rem;
    }

    .form-check input[type="checkbox"] {
        margin-right: 0.6rem;
        transform: scale(1.2);
    }

    .btn-success {
        padding: 0.6rem 1.4rem;
        font-weight: 600;
        border: none;
        border-radius: 0.65rem;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
        text-decoration: none;
        display: inline-block;
        font-size: 0.95rem;
        background-color: #e6f4ea;
        color: #28a745;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #ccebd6;
        color: #1e7e34;
    }

    .btn-secondary {
        background-color: #e0e0e0;
        color: #333;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 0.75rem;
        margin-left: 1rem;
        transition: background-color 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary:hover {
        background-color: #cccccc;
        color: #000;
    }

    .alert-danger {
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        font-size: 0.95rem;
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .alert-danger ul {
        margin-bottom: 0;
        padding-left: 1.2rem;
    }

    .text-center {
        text-align: center;
    }
</style>

<div class="add-expense-card">
    <h2>Add Expense in Group: {{ $group->name }}</h2>
    @if ($errors->any())
    <div class="alert alert-danger mt-3" id="error-alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

    <script>
        setTimeout(function() {
            let errorAlert = document.getElementById('error-alert');
            if (errorAlert) {
                errorAlert.style.display = 'none';
            }
        }, 3000);
    </script>
    @endif
    <form action="{{ url('/groups/' . $group->id . '/add_expense') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Title (optional)</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="E.g. Lunch, Cab fare">
        </div>

        <div class="form-group">
            <label for="amount">Total Amount</label>
            <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="paid_by">Paid By</label>
            <select name="paid_by" id="paid_by" class="form-control" required>
                <option value="">-- Select Member --</option>
                @foreach($members as $member)
                <option value="{{ $member->id }}">{{ $member->member_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Split Among (select who shares this expense)</label>
            @foreach($members as $member)
            <div class="form-check">
                <input type="checkbox" name="split_among[]" value="{{ $member->id }}" id="member_{{ $member->id }}" checked>
                <label for="member_{{ $member->id }}">{{ $member->member_name }}</label>
            </div>
            @endforeach
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success">➕ Add Expense</button>
            <a href="{{ url('/groups/' . $group->id) }}" class="btn btn-secondary">🔙 Back to Group</a>
        </div>
    </form>
</div>
@endsection