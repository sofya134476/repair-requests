<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    // Страница создания заявки (доступна всем)
    public function create()
    {
        return view('requests.create');
    }

    // Сохранение новой заявки
    public function store(HttpRequest $request)
    {
        $validated = $request->validate([
            'clientName' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'problemText' => 'required|string',
        ]);

        Request::create([
            'clientName' => $validated['clientName'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'problemText' => $validated['problemText'],
            'status' => 'new',
            'assigned_to' => null
        ]);

        return redirect()->route('requests.create')
            ->with('success', 'Заявка успешно создана!');
    }

    // Панель диспетчера
    public function dispatcherPanel()
    {
        $requests = Request::with('master')->get();
        $masters = User::where('role', 'master')->get();
        
        return view('dispatcher.panel', [
            'requests' => $requests,
            'masters' => $masters
        ]);
    }

    // Назначить мастера (диспетчер)
    public function assign(HttpRequest $request, $id)
    {
        $repairRequest = Request::findOrFail($id);
        
        $validated = $request->validate([
            'master_id' => 'required|exists:users,id'
        ]);

        $repairRequest->update([
            'assigned_to' => $validated['master_id'],
            'status' => 'assigned'
        ]);

        return redirect()->route('dispatcher.panel')
            ->with('success', 'Мастер назначен');
    }

    // Отменить заявку (диспетчер)
    public function cancel($id)
    {
        $repairRequest = Request::findOrFail($id);
        $repairRequest->update(['status' => 'canceled']);

        return redirect()->route('dispatcher.panel')
            ->with('success', 'Заявка отменена');
    }

    // Панель мастера
    public function masterPanel()
    {
        // Используем сессию вместо Auth
        $masterId = session('user_id');
        $master = User::find($masterId);
        
        $requests = Request::where('assigned_to', $masterId)->get();
        
        return view('master.panel', [
            'requests' => $requests,
            'master' => $master
        ]);
    }

    // Взять в работу (мастер) - ЗАЩИТА ОТ ГОНОК!
public function take($id)
{
    return \DB::transaction(function () use ($id) {
        $masterId = session('user_id');
        
        // Блокируем строку для обновления
        $repairRequest = Request::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
        
        // Проверяем, что заявка назначена и еще не в работе
        if ($repairRequest->status !== 'assigned') {
            return redirect()->back()
                ->with('error', 'Заявка уже взята в работу или недоступна');
        }
        
        // Проверяем, что заявка назначена на текущего мастера
        if ($repairRequest->assigned_to !== $masterId) {
            return redirect()->back()
                ->with('error', 'Эта заявка назначена другому мастеру');
        }
        
        // Обновляем статус
        $repairRequest->update([
            'status' => 'in_progress'
        ]);
        
        return redirect()->route('master.panel')
            ->with('success', 'Заявка взята в работу');
    });
}

// Завершить заявку (мастер)
public function complete($id)
{
    $masterId = session('user_id');
    
    $repairRequest = Request::where('id', $id)
        ->where('assigned_to', $masterId)
        ->firstOrFail();

    if ($repairRequest->status !== 'in_progress') {
        return redirect()->back()
            ->with('error', 'Можно завершить только заявки в работе');
    }

    $repairRequest->update(['status' => 'done']);

    return redirect()->route('master.panel')
        ->with('success', 'Заявка завершена');
}
}