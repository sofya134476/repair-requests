<!DOCTYPE html>
<html>
<head>
    <title>Вход в систему</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .user-list {
            list-style: none;
            padding: 0;
        }
        .user-item {
            margin: 10px 0;
            padding: 15px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s;
        }
        .user-item:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .user-item.dispatcher {
            border-left: 5px solid #007bff;
        }
        .user-item.master {
            border-left: 5px solid #28a745;
        }
        .user-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .user-email {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        .user-role {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            margin-top: 5px;
        }
        .role-dispatcher {
            background: #007bff;
            color: white;
        }
        .role-master {
            background: #28a745;
            color: white;
        }
        form {
            display: none; /* Скрываем форму, будем использовать клик по пользователю */
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>🚀 Ремонтная служба</h1>
    <h2>Выберите пользователя для входа</h2>
    
    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif
    
    <div class="user-list">
        @foreach($users as $user)
        <div class="user-item {{ $user->role }}" onclick="loginAsUser({{ $user->id }})">
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-email">{{ $user->email }}</div>
            <div class="user-role role-{{ $user->role }}">
                {{ $user->role === 'dispatcher' ? '👨‍💼 Диспетчер' : '🔧 Мастер' }}
            </div>
        </div>
        @endforeach
    </div>
    
    <form id="login-form" method="POST" action="{{ route('login') }}">
        @csrf
        <input type="hidden" name="user_id" id="user_id">
    </form>
    
    <script>
        function loginAsUser(userId) {
            document.getElementById('user_id').value = userId;
            document.getElementById('login-form').submit();
        }
    </script>
</body>
</html>