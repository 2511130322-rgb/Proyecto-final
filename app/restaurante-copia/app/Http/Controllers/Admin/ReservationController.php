<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $date = (string) $request->query('date', '');

        $reservations = Reservation::query()
            ->with(['table', 'customer'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($date !== '', fn ($query) => $query->whereDate('reservation_date', $date))
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->paginate(12)
            ->withQueryString();

        $today = now(config('app.timezone'))->toDateString();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'filters' => ['q' => $search, 'status' => $status, 'date' => $date],
            'statuses' => Reservation::statuses(),
            'stats' => [
                'pending' => Reservation::query()->where('status', Reservation::STATUS_PENDING)->count(),
                'confirmed' => Reservation::query()->where('status', Reservation::STATUS_CONFIRMED)->count(),
                'today' => Reservation::query()->whereDate('reservation_date', $today)->whereIn('status', Reservation::ACTIVE_STATUSES)->count(),
                'total' => Reservation::query()->count(),
            ],
        ]);
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load(['table', 'customer']);

        $availableTables = RestaurantTable::query()
            ->where('is_active', true)
            ->where('status', '!=', 'mantenimiento')
            ->where('capacity', '>=', $reservation->people_count)
            ->orderBy('capacity')
            ->orderBy('name')
            ->get();

        return view('admin.reservations.show', [
            'reservation' => $reservation,
            'statuses' => Reservation::statuses(),
            'availableTables' => $availableTables,
        ]);
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Reservation::statuses()))],
            'restaurant_table_id' => ['nullable', 'integer', 'exists:restaurant_tables,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $reservation->notes = filled($data['notes'] ?? null) ? trim((string) $data['notes']) : null;
        $status = $data['status'];

        if (in_array($status, [Reservation::STATUS_CONFIRMED, Reservation::STATUS_PENDING], true)) {
            $tableId = $data['restaurant_table_id'] ?? $reservation->restaurant_table_id;
            if (! $tableId) {
                return back()->withErrors(['restaurant_table_id' => 'Selecciona una mesa para confirmar la reservación.'])->withInput();
            }

            $table = RestaurantTable::query()->where('is_active', true)->find($tableId);
            if (! $table) {
                return back()->withErrors(['restaurant_table_id' => 'La mesa seleccionada no es válida o está inactiva.'])->withInput();
            }
            if ($table->status === 'mantenimiento') {
                return back()->withErrors(['restaurant_table_id' => 'La mesa seleccionada está en mantenimiento.'])->withInput();
            }
            if ((int) $table->capacity < (int) $reservation->people_count) {
                return back()->withErrors(['restaurant_table_id' => 'La mesa seleccionada no tiene capacidad suficiente.'])->withInput();
            }

            if ($this->hasConflict($reservation, (int) $table->id)) {
                return back()->withErrors(['restaurant_table_id' => 'La mesa seleccionada ya tiene una reservación en conflicto para ese horario.'])->withInput();
            }

            $reservation->restaurant_table_id = $table->id;
        }

        if (in_array($status, [Reservation::STATUS_CANCELLED, Reservation::STATUS_COMPLETED], true)) {
            // Mantener mesa asignada como referencia histórica (no borrar).
        }

        $reservation->status = $status;
        $reservation->save();

        return back()->with('success', 'Reservación actualizada correctamente.');
    }

    private function hasConflict(Reservation $reservation, int $tableId): bool
    {
        $startAt = $reservation->reservationDateTime();
        $endAt = $startAt->copy()->addMinutes(120);

        return Reservation::query()
            ->where('id', '!=', $reservation->id)
            ->where('restaurant_table_id', $tableId)
            ->whereDate('reservation_date', $startAt->toDateString())
            ->whereIn('status', Reservation::ACTIVE_STATUSES)
            ->get()
            ->contains(function (Reservation $other) use ($startAt, $endAt) {
                $otherStart = $other->reservationDateTime();
                $otherEnd = $otherStart->copy()->addMinutes(120);
                return $otherStart->lt($endAt) && $otherEnd->gt($startAt);
            });
    }
}
