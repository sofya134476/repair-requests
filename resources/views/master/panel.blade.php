<!DOCTYPE html>
<html>
<head>
    <title>Панель мастера</title>
    <style>
        body { font-family: Arial; max-width: 1000px; margin: 20px auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        button { padding: 5px 15px; cursor: pointer; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .status { padding: 3px 8px; border-radius: 3px; font-size: 12px; }
        .status-assigned { background: #ffc107; }
        .status-in_progress { background: #17a2b8; color: white; }
        .status-done { background: #28a745; color: white; }
    </style>
</head>
<body>
    <h1>Панель мастера</h1>
    <p>Добро пожаловать, {{ $master->name }}!</p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Адрес</th>
                <th>Телефон</th>
                <th>Проблема</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $request)
            <tr>
                <td>{{ $request->id }}</td>
                <td>{{ $request->clientName }}</td>
                <td>{{ $request->address }}</td>
                <td>{{ $request->phone }}</td>
                <td>{{ $request->problemText }}</td>
                <td>
                    <span class="status status-{{ $request->status }}">
                        {{ $request->status }}
                    </span>
                </td>
                <td>
                    @if($request->status == 'assigned')
                    <form method="POST" action="{{ route('requests.take', $request->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit">Взять в работу</button>
                    </form>
                    @endif

                    @if($request->status == 'in_progress')
                    <form method="POST" action="{{ route('requests.complete', $request->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit">Завершить</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>