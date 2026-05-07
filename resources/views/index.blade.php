<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspace | To-do</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .notion-card { border-radius: 12px; border: 1px solid var(--bs-border-color); }
        .todo-card { border-left: 5px solid #dee2e6; transition: 0.3s; }
        .border-not_started { border-left-color: #dc3545; }
        .border-in_progress { border-left-color: #ffc107; }
        .border-completed { border-left-color: #198754; opacity: 0.7; }
    </style>
</head>
<body class="bg-body-tertiary">

<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">🚀 Project Dashboard</h2>
        <button id="themeToggle" class="btn btn-outline-secondary rounded-pill">Mode Gelap/Terang</button>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            
            <div class="card notion-card border-0 mb-4 p-3 shadow-sm">
                <form action="/todo" method="POST">
                    @csrf
                    <input type="text" name="title" class="form-control mb-2" placeholder="Judul Tugas..." required>
                    <input type="date" name="due_date" class="form-control mb-3" required>
                    <button type="submit" class="btn btn-primary w-100">Simpan Ke Not Started</button>
                </form>
            </div>

            <ul class="nav nav-pills mb-3 gap-2 justify-content-center" id="pills-tab" role="tablist">
                <li class="nav-item"><button class="nav-link active rounded-pill" data-bs-toggle="pill" data-bs-target="#not-started">Not Started</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill" data-bs-toggle="pill" data-bs-target="#in-progress">In Progress</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill" data-bs-toggle="pill" data-bs-target="#completed">Completed</button></li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                @php $statusList = ['not_started', 'in_progress', 'completed']; @endphp

                @foreach($statusList as $status)
                <div class="tab-pane fade {{ $status == 'not_started' ? 'show active' : '' }}" id="{{ str_replace('_', '-', $status) }}">
                    @foreach($todos->where('status', $status) as $td)
                    <div class="card mb-2 p-3 todo-card border-{{ $status }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $td->title }}</h6>
                                <small class="text-muted">📅 {{ $td->due_date }}</small>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <form action="/todo/{{ $td->id }}" method="POST" class="m-0">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 110px; font-size: 11px;">
                                        <option value="not_started" {{ $td->status == 'not_started' ? 'selected' : '' }}>Not Started</option>
                                        <option value="in_progress" {{ $td->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="completed" {{ $td->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </form>

                                <form action="/todo/{{ $td->id }}" method="POST" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-7">
            <div class="card notion-card border-0 p-3 h-100 shadow-sm">
                <div id="calendar"></div>
            </div>
        </div>

        </div> <div class="text-center mt-5 mb-3 text-muted" style="font-size: 0.85rem;">
        <span>Dibuat dengan ☕ oleh <strong>Carlo Octavianus Lim</strong> | POLITEKNIK ATMI</span>
    </div>
</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dark Mode
        const btn = document.getElementById('themeToggle');
        btn.addEventListener('click', () => {
            const html = document.documentElement;
            html.setAttribute('data-bs-theme', html.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light');
        });

        // Calendar
        const todos = @json($todos);
        const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
            initialView: 'dayGridMonth',
            events: todos.map(t => ({
                title: t.title,
                start: t.due_date,
                color: t.status === 'completed' ? '#198754' : (t.status === 'in_progress' ? '#ffc107' : '#dc3545')
            }))
        });
        calendar.render();
    });
</script>
</body>
</html>