<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Taskline Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .bg-dark-custom {
            background: #0f172a;
        }

        .navbar-custom {
            background: #1e293b;
        }

        .sidebar {
            background: #111827;
            min-height: 100vh;
            padding: 20px;
        }

        .sidebar .nav-link {
            color: #94a3b8;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            color: #ffffff;
            background: #2563eb;
            border-radius: 8px;
        }

        .bg-modal {
            background: #1e293b;
            color: white;
        }

        .task-card {
            background: #1e293b;
            border-radius: 12px;
            padding: 20px;
            color: white;
            transition: 0.3s;
        }

        .task-card:hover {
            transform: translateY(-3px);
            background: #334155;
        }
    </style>
</head>

<body class="bg-dark-custom">

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
        <a class="navbar-brand fw-bold" href="#">Taskline</a>

        <div class="ms-auto d-flex align-items-center">
            <span class="me-3 text-light" id="userName"></span>
            <button class="btn btn-outline-light btn-sm" onclick="logout()">Logout</button>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h6 class="text-muted">Filters</h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="loadTasks()">All Tasks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="filterStatus('pending')">Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="filterStatus('completed')">Completed</a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">

                <div class="d-flex justify-content-between mb-4">
                    <h3 class="text-light">My Tasks</h3>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal">
                        + Add Task
                    </button>
                </div>

                <div id="taskList" class="row g-3"></div>

            </div>
        </div>
    </div>

    <!-- Create / Edit Modal -->
    <div class="modal fade" id="taskModal">
        <div class="modal-dialog">
            <div class="modal-content bg-modal">
                <div class="modal-header">
                    <h5 class="modal-title">Task</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="taskId">

                    <input type="text" id="title" class="form-control mb-3" placeholder="Task Title">

                    <textarea id="description" class="form-control mb-3" placeholder="Description"></textarea>

                    <select id="priority" class="form-select mb-3">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>

                    <input type="date" id="due_date" class="form-control">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" onclick="saveTask()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/api.js"></script>
    <script src="js/auth.js"></script>
    <script src="js/tasks.js"></script>
    <script src="js/dashboard.js"></script>

</body>

</html>
