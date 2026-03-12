<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просроченные проекты</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .container { max-width:700px; margin-top:50px; }
        .project-card { background:#fff; border-left:5px solid #dc3545; padding:20px; margin-bottom:15px; border-radius:8px; display:flex; justify-content:space-between; align-items:center; }
        .project-title { font-weight:600; font-size:1.2rem; }
        .project-deadline { color:#dc3545; }
        .project-actions button { margin-left:5px; }
        h1 { text-align:center; margin-bottom:30px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Просроченные проекты</h1>

        @if($overdueProjects->isEmpty())
            <p class="text-center">Нет просроченных проектов.</p>
        @else
            @foreach($overdueProjects as $project)
                <div class="project-card">
                    <div>
                        <div class="project-title">{{ $project->title }}</div>
                        <div class="project-deadline">Срок выполнения: {{ \Carbon\Carbon::parse($project->deadline)->format('d.m.Y') }}</div>
                    </div>
                    <div class="project-actions">
                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-primary">izmeniniya</a>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Rostdan o‘chirmoqchimisiz?')">Tozakardan</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>
