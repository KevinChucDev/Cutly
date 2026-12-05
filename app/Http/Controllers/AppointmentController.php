<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function create(Request $request): Response
    {
        $user = $request->user();

        $shops = Shop::query()
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $selectedShopId = (int) ($request->integer('shop') ?: ($shops->first()?->id ?? 0));

        $bookedSlots = Appointment::query()
            ->where('shop_id', $selectedShopId)
            ->where('status', '!=', 'cancelled')
            ->get(['date', 'time'])
            ->groupBy(fn ($item) => (string) $item->date->format('Y-m-d'))
            ->map(fn ($group) => $group->pluck('time')->values());

        $myAppointments = Appointment::query()
            ->with('shop:id,name,barber_name,location')
            ->where('client_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        return Inertia::render('Client/BookAppointment', [
            'shops' => $shops,
            'selectedShopId' => $selectedShopId,
            'bookedSlots' => $bookedSlots,
            'myAppointments' => $myAppointments,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_id' => ['required', 'integer', 'exists:shops,id'],
            'service_name' => ['required', 'string', 'max:120'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $shop = Shop::query()->where('id', $validated['shop_id'])->where('active', true)->firstOrFail();

        $alreadyBooked = Appointment::query()
            ->where('shop_id', $shop->id)
            ->whereDate('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($alreadyBooked) {
            return back()->withErrors([
                'time' => 'Ese horario ya está ocupado en esta barbería. Elige otro disponible.',
            ]);
        }

        $services = collect($shop->services ?? []);
        $matchedService = $services->firstWhere('name', $validated['service_name']);

        Appointment::create([
            'client_id' => $request->user()->id,
            'shop_id' => $shop->id,
            'service_name' => $validated['service_name'],
            'price' => (float) ($matchedService['price'] ?? 150),
            'duration_minutes' => (int) ($matchedService['duration'] ?? 40),
            'date' => $validated['date'],
            'time' => $validated['time'],
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('client.book', ['shop' => $shop->id])
            ->with('success', '¡Cita reservada con éxito!');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        if ($appointment->client_id !== $request->user()->id) {
            abort(403);
        }

        if (! in_array($appointment->status, ['pending', 'confirmed'], true)) {
            return back()->withErrors([
                'appointment' => 'Solo puedes cancelar citas pendientes o confirmadas.',
            ]);
        }

        $appointment->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'La cita ha sido cancelada.');
    }
}