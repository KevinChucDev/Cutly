<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClientController extends Controller
{
    public function explore(): Response
    {
        $shops = Shop::query()
            ->where('active', true)
            ->orderBy('id')
            ->get();

        return Inertia::render('Client/Explore', [
            'shops' => $shops,
        ]);
    }

    public function showShop(Shop $shop): Response
    {
        $bookedSlots = Appointment::query()
            ->where('shop_id', $shop->id)
            ->where('status', '!=', 'cancelled')
            ->get(['date', 'time'])
            ->groupBy(fn ($item) => (string)$item->date->format('Y-m-d'))
            ->map(fn ($group) =>$group->pluck('time')->values());

        $suggestions = Shop::query()
            ->where('active', true)
            ->where('id', '!=', $shop->id)
            ->limit(3)
            ->get();

        return Inertia::render('Client/ShopDetail', [
            'shop' => $shop,
            'bookedSlots' => $bookedSlots,
            'suggestions' => $suggestions,
        ]);
    }

    public function storeAppointment(Request $request): RedirectResponse
    {
        $validated =$request->validate([
            'shop_id' => ['required', 'integer', 'exists:shops,id'],
            'service_name' => ['required', 'string', 'max:120'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'string', 'max:10'],
            'client_name' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $shop = Shop::query()->where('id',$validated['shop_id'])->where('active', true)->firstOrFail();

        $alreadyBooked = Appointment::query()
            ->where('shop_id', $shop->id)
            ->whereDate('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($alreadyBooked) {
            return back()->withErrors([
                'time' => 'Ese horario ya está ocupado en esta barbería.',
            ]);
        }

        $services = collect($shop->services ?? []);
        $matched = $services->firstWhere('name',$validated['service_name']);

        Appointment::create([
            'client_id' => $request->user()->id,
            'shop_id' => $shop->id,
            'service_name' => $validated['service_name'],
            'price' => (float) ($matched['price'] ?? 150),
            'duration_minutes' => (int) ($matched['duration'] ?? 40), 'date' =>$validated['date'],
            'time' => $validated['time'],
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        return back()->with('success', '¡Reservación confirmada!');
    }

    public function appointments(Request $request): Response
    {
        $appointments = Appointment::query()
            ->with('shop:id,name,barber_name,location')
            ->where('client_id', $request->user()->id)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        return Inertia::render('Client/Appointments', [
            'appointments' => $appointments,
        ]);
    }

    public function cancelAppointment(Request $request, Appointment$appointment): RedirectResponse
    {
        if ($appointment->client_id !==$request->user()->id) {
            abort(403);
        }

        if (! in_array($appointment->status, ['pending', 'confirmed'], true)) {
            return back()->withErrors(['appointment' => 'Solo puedes cancelar citas pendientes o confirmadas.']);
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservación cancelada.');
    }

    public function profile(Request $request): Response
    {
        return Inertia::render('Client/Profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated =$request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $request->user()->update([
            'name' => $validated['name'],
        ]);

        return back()->with('success', 'Perfil actualizado.');
    }
}