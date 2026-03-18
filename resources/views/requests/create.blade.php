<!DOCTYPE html>
<html>
<head>
    <title>Создание заявки</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Создание заявки в ремонтную службу</h1>
    
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('requests.store') }}">
        @csrf
        <div class="form-group">
            <label>Имя клиента:</label>
            <input type="text" name="clientName" required value="{{ old('clientName') }}">
            @error('clientName') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Телефон:</label>
            <input type="text" name="phone" required value="{{ old('phone') }}">
            @error('phone') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Адрес:</label>
            <input type="text" name="address" required value="{{ old('address') }}">
            @error('address') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Описание проблемы:</label>
            <textarea name="problemText" required rows="4">{{ old('problemText') }}</textarea>
            @error('problemText') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <button type="submit">Создать заявку</button>
    </form>
</body>
</html>