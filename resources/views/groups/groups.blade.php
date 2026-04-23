@extends('layout')

@section('content')
<style>
    body {
        background: #f4f6f9;
    }

    .group-container {
        max-width: 700px;
        margin: auto;
        padding: 2rem;
        background: #ffffff;
        border-radius: 1.25rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease-in-out;
    }

    .group-container:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    h2 {
        font-weight: bold;
        color: #333333;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .list-group-item {
        border: none;
        background-color: #f9fafb;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        transition: 0.2s ease-in-out;
    }

    .list-group-item:hover {
        background-color: #f1f5f9;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .text-muted.small {
        font-size: 0.85rem;
        color: #888;
    }

    .alert-success {
        border-radius: 0.75rem;
        font-weight: 500;
    }

    .action-buttons {
        margin-top: 1.5rem;
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .action-buttons a {
        font-size: 0.9rem;
        padding: 0.5rem 1.2rem;
        border: 1.5px solid transparent;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-custom-success {
        background-color: #e6f4ea;
        color: #2e7d32;
        border-color: #c8e6c9;
    }

    .btn-custom-success:hover {
        background-color: #c8e6c9;
        color: #1b5e20;
    }

    .btn-custom-primary {
        background-color: #e3f2fd;
        color: #1565c0;
        border-color: #bbdefb;
    }

    .btn-custom-primary:hover {
        background-color: #bbdefb;
        color: #0d47a1;
    }

    .btn-custom-dark {
        background-color: #f1f1f1;
        color: #2c2c2c;
        border-color: #ccc;
        padding: 0.6rem 1.4rem;
        border-radius: 0.65rem;

    }

    .btn-custom-dark:hover {
        background-color: #dcdcdc;
        color: #000;
    }

    .back-home-container a {
        font-size: 1rem;
        font-weight: 500;
        padding: 0.6rem 1.5rem;
        border-radius: 0.6rem;
        text-decoration: none;
        transition: 0.3s ease;
    }
</style>

<div class="container mt-5">
    <a href="{{ url('/') }}" class="btn-custom-dark">
        🔙 Back to Home
    </a>
    <div class="group-container">
        <h2>All Groups</h2>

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

        <ol class="list-group mt-4">
            @foreach($groups as $group)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    {{ $group->name }}
                    <div class="action-buttons mt-2">
                        <a href="{{ url('/groups/' . $group->id . '/add-member') }}" class="btn-custom-success">
                            ➕ Add Member
                        </a>
                        <a href="{{ url('/groups/' . $group->id) }}" class="btn-custom-primary">
                            👁️ View
                        </a>
                    </div>
                </div>
                <span class="text-muted small">{{ \Carbon\Carbon::parse($group->created_at)->diffForHumans() }}</span>
            </li>
            @endforeach
        </ol>
    </div>
</div>
@endsection