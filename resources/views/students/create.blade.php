<!-- resources/views/students/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Добавить студента</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Имя</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Фамилия</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Возраст</label>
            <input type="number" name="age" class="form-control" required min="1">
        </div>
        <div class="mb-3">
            <label>Телефон</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection