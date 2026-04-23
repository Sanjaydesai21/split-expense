@extends('layout')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .add-member-card {
        max-width: 600px;
        margin: 3rem auto;
        background: #ffffff;
        padding: 2.5rem;
        border-radius: 1.5rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .add-member-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
    }

    h2 {
        font-weight: 700;
        text-align: center;
        margin-bottom: 2rem;
        color: #2c3e50;
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 0.5rem;
        color: #444;
    }

    .form-control {
        width: 100%;
        padding: 0.7rem 1rem;
        border: 1px solid #ccc;
        border-radius: 0.75rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        outline: none;
    }

    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.2);
    }

    .alert-danger {
        background-color: #ffe5e5;
        border-left: 4px solid #e74c3c;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 0.75rem;
        color: #c0392b;
        font-size: 0.95rem;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .form-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 2rem;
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
        background-color: #d3d3d3;
        color: #333;
        padding: 0.6rem 1.6rem;
        border: none;
        border-radius: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary:hover {
        background-color: #bcbcbc;
    }
</style>

<div class="container">
    <div class="add-member-card">
        <h2>Add Member to Group: {{ $group->name }}</h2>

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

        <form action="{{ url('/groups/' . $group->id . '/add-member') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="member_name">Member Name</label>
                <input
                    type="text"
                    name="member_name"
                    id="member_name"
                    class="form-control"
                    placeholder="Enter member name"
                    required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-success">➕ Add Member</button>
                <a href="{{ url('/groups/' . $group->id) }}" class="btn-secondary">🔙 Back to Group</a>
            </div>
        </form>
    </div>
</div>
@endsection