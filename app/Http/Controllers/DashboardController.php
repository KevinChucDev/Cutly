<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Shop;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function client(Request $request): Response
    {
        $user = $request->user();

        $shops = Shop::query()
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $appointments = Appointment::query()
            ->with('shop:id,name,barber_name,location')
            ->where('client_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        $upcomingCount = $appointments
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('date', '>=', now()->toDateString())
            ->count();

        return Inertia::render('Client/Dashboard', [
            'shops' => $shops,
            'appointments' => $appointments,
            'upcomingCount' => $upcomingCount,
        ]);
    }

    public function barber(Request $request): Response
    {
        $user = $request->user();
        $shop = Shop::query()->where('user_id', $user->id)->first();

        $appointments = $shop
            ? Appointment::query()
                ->with('client:id,name,email')
                ->where('shop_id', $shop->id)
                ->orderBy('date')
                ->orderBy('time')
                ->get()
            : collect();

        $today = now()->toDateString();

        return Inertia::render('Barber/Dashboard', [
            'shop' => $shop,
            'appointments' => $appointments,
            'todayCount' => $appointments->where('date', $today)->where('status', '!=', 'cancelled')->count(),
            'pendingCount' => $appointments->where('status', 'pending')->count(),
            'confirmedCount' => $appointments->where('status', 'confirmed')->count(),
            'estimatedIncome' => $appointments->whereIn('status', ['confirmed', 'completed'])->sum('price'),
        ]);
    }
}