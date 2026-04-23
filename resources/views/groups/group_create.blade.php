@extends('layout')

@section('content')
<style>
    body {
        background: #f0f2f5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        margin-top: 60px;
        display: flex;
        justify-content: center;
    }

    .group-card {
        background: #fff;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        transition: transform 0.3s ease;
    }

    .group-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    h2 {
        text-align: center;
        font-size: 24px;
        margin-bottom: 1.8rem;
        color: #222;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 0.6rem 1rem;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 16px;
        margin-bottom: 1.5rem;
        transition: border-color 0.2s ease-in-out;
    }

    .form-control:focus {
        border-color: #ff7f50;
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 127, 80, 0.2);
    }

    .btn-primary {
        display: inline-block;
        background-color: #ff7f50;
        color: #fff;
        padding: 0.65rem 2rem;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #ff5722;
    }

    .text-center {
        text-align: center;
    }
</style>

<div class="container">
    <div class="group-card">
        <h2>Create a New Group</h2>

        <form method="POST" action="{{ url('/groups/store') }}">
            @csrf
            <div>
                <label for="group_name" class="form-label">Group Name</label>
                <input type="text" name="group_name" id="group_name" class="form-control" placeholder="Enter group name" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn-primary">Create Group</button>
            </div>
        </form>
    </div>
</div>
@endsection