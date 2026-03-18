<!DOCTYPE html>
<html>
<head>
    <title>Панель диспетчера</title>
    <style>
        body { font-family: Arial; max-width: 1200px; margin: 20px auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        select, button { padding: 5px 10px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .filter { margin-bottom: 20px; }
        .status { padding: 3px 8px; border-radius: 3px; font-size: 12px; }
        .status-new { background: #007bff; color: white; }
        .status-assigned { background: #ffc107; }
        .status-in_progress { background: #17a2b8; color: white; }
        .status-done { background: #28a745; color: white; }
        .status-canceled { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <h1>Панель диспетчера</h1>
    
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="filter">
        <label>Фильтр по статусу:</label>
        <select onchange="window.location.href = '?status=' + this.value">
            <option value="">Все</option>
            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новые</option>
            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Назначенные</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>В работе</option>
            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Выполненные</option>
            <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Отмененные</option>
        </select>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Проблема</th>
                <th>Статус</th>
                <th>Мастер</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $request)
            <tr>
                <td>{{ $request->id }}</td>
                <td>{{ $request->clientName }}</td>
                <td>{{ $request->phone }}</td>
                <td>{{ $request->address }}</td>
                <td>{{ $request->problemText }}</td>
                <td>
                    <span class="status status-{{ $request->status }}">
                        {{ $request->status }}
                    </span>
                </td>
                <td>{{ $request->master->name ?? 'Не назначен' }}</td>
                <td>
                    @if($request->status == 'new')
                    <form method="POST" action="{{ route('requests.assign', $request->id) }}" style="display: inline;">
                        @csrf
                        <select name="master_id" required>
                            <option value="">Выбрать мастера</option>
                            @foreach($masters as $master)
                                <option value="{{ $master->id }}">{{ $master->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit">Назначить</button>
                    </form>
                    @endif

                    @if($request->status != 'canceled' && $request->status != 'done')
                    <form method="POST" action="{{ route('requests.cancel', $request->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" onclick="return confirm('Отменить заявку?')">Отменить</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p><a href="{{ route('requests.create') }}">Создать новую заявку</a></p>
</body>
</html>