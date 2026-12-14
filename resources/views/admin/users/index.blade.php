@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Пользователи</h1>

@if($users->isEmpty())
    <div class="alert alert-info">Пользователей пока нет.</div>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Логин</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="client" {{ $user->role === 'client' ? 'selected' : '' }}>Клиент</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Админ</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        @if($user->is_banned)
                            <form action="{{ route('admin.users.unban', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Разбанить</button>
                            </form>
                        @else
                            @if($user->id !== Auth::id())
                                <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Заблокировать пользователя?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Заблокировать</button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection