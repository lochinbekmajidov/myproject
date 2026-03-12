@extends('projects.create')

@section('title', 'Редактировать проект')

<form action="{{ route('projects.update', $project->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="title">Название проекта:</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $project->title) }}" required>
    </div>

    <div class="mb-3">
        <label for="manager_id">Менеджер:</label>
        <select class="form-select" id="manager_id" name="manager_id" required>
            @foreach($managers as $manager)
                <option value="{{ $manager->id }}" {{ (old('manager_id', $project->manager_id) == $manager->id) ? 'selected' : '' }}>
                    {{ $manager->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label for="deadline">Срок выполнения:</label>
        <input type="text" class="form-control" id="deadline" name="deadline" value="{{ old('deadline', \Carbon\Carbon::parse($project->deadline)->format('d.m.Y')) }}" required>
    </div>

    <button type="submit" class="btn btn-primary btn-submit">Сохранить изменения</button>
</form>
