<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Split Expense Tracker - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e3f2fd);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .hero {
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .hero p {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 30px;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border: none;
            background-color: #ffffff;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .list-group-item {
            font-size: 1rem;
            border: none;
            padding: 12px 20px;
            background-color: #f9f9f9;
            color: #333;
        }

        .list-group-item:nth-child(odd) {
            background-color: #f1f1f1;
        }

        .btn-primary {
            padding: 12px 30px;
            font-size: 1rem;
            border-radius: 8px;
            font-weight: 500;
            background-color: #54a5c6ff;
            border-color: #54a5c6ff;
        }

        .btn-primary:hover {
            background-color: #54a5c6ff;
            border-color: #54a5c6ff;
        }

        .btn-outline-primary {
            padding: 12px 30px;
            font-size: 1rem;
            border-radius: 8px;
            font-weight: 500;
            color: #54a5c6ff;
            border: 2px solid #54a5c6ff;
            background-color: transparent;
        }

        .btn-outline-primary:hover {
            background-color: #54a5c6ff;
            color: white;
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .btn-primary,
            .btn-outline-primary {
                width: 100%;
                margin-bottom: 10px;
            }

            .list-group-item {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>

    <div class="container hero text-center">
        <h1 class="mb-3">Split Expense Tracker</h1>
        <p class="mb-4">Track and split group expenses effortlessly with your friends, roommates, or travel buddies.</p>

        <div class="row justify-content-center mb-4">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body text-start">
                        <h5 class="card-title text-center mb-3">✨ Features</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">✔️ Create and manage groups</li>
                            <li class="list-group-item">✔️ Add members to your group</li>
                            <li class="list-group-item">✔️ Record and split expenses</li>
                            <li class="list-group-item">✔️ Track balances in real-time</li>
                            <li class="list-group-item">✔️ Easy settlement tracking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex flex-column flex-sm-row justify-content-center gap-3">
            <a href="{{ url('/groups/group_create') }}" class="btn btn-primary">➕ Create a Group</a>
            <a href="{{ url('/groups') }}" class="btn btn-outline-primary">📃 View All Groups</a>
        </div>
    </div>

</body>

</html>