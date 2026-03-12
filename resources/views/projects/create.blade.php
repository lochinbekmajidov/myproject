<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить проект</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 600px; margin-top: 50px; background: #fff; padding: 30px; border-radius: 10px; box-shadow:0 4px 15px rgba(0,0,0,0.1);}
        h1 { text-align: center; margin-bottom: 30px; }
        .btn-submit { width: 100%; }
        .success-message { background-color:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:20px; text-align:center;}
        .error-message { background-color:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:20px;}
    </style>
</head>
<body>
    <div class="container">
        <h1>Добавить проект</h1>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error-message">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title">Название проекта:</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="Введите название проекта" required>
            </div>

            <div class="mb-3">
                <label for="manager_id">Менеджер:</label>
                <select class="form-select" id="manager_id" name="manager_id" required>
                    <option value="">Выберите менеджера</option>
                    @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                            {{ $manager->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="deadline">Срок выполнения:</label>
                <input type="text" class="form-control" id="deadline" name="deadline" value="{{ old('deadline') }}" placeholder="Выберите дату" required>
            </div>

            <button type="submit" class="btn btn-primary btn-submit">Сохранить</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#deadline", {
            dateFormat: "d.m.Y",
            minDate: "today",
            allowInput: false
        });
    </script>
</body>
</html>
