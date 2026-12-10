<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'people_count' => ['required', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_name.required' => 'Ingresa tu nombre.',
            'phone.required' => 'Ingresa tu teléfono.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'reservation_date.required' => 'Selecciona la fecha de la reserva.',
            'reservation_date.after_or_equal' => 'La fecha de la reserva no puede ser anterior a hoy.',
            'reservation_time.required' => 'Selecciona la hora de la reserva.',
            'reservation_time.date_format' => 'La hora seleccionada no es válida.',
            'people_count.required' => 'Indica la cantidad de personas.',
            'people_count.min' => 'La cantidad de personas debe ser al menos 1.',
            'people_count.max' => 'Para reservas mayores a 20 personas, contáctanos por teléfono.',
        ]);

        $timezone = config('app.timezone');
        $startAt = Carbon::parse($validated['reservation_date'].' '.$validated['reservation_time'], $timezone);
        $now = Carbon::now($timezone);

        if ($startAt->lessThan($now->copy()->addMinutes(30))) {
            throw ValidationException::withMessages([
                'reservation_time' => 'La reserva debe solicitarse con al menos 30 minutos de anticipación.',
            ]);
        }

        $open = $startAt->copy()->setTime(12, 0, 0);
        $lastStart = $startAt->copy()->setTime(22, 0, 0); // última reserva (cierre 23:00, duración 2h)
        if ($startAt->lt($open) || $startAt->gt($lastStart)) {
            throw ValidationException::withMessages([
                'reservation_time' => 'La hora seleccionada está fuera del horario de atención (12:00 pm a 10:00 pm).',
            ]);
        }

        $durationMinutes = 120;
        $endAt = $startAt->copy()->addMinutes($durationMinutes);

        DB::transaction(function () use ($validated, $startAt, $endAt) {
            $customer = Customer::query()->firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['customer_name'],
                    'phone' => $validated['phone'],
                ]
            );

            $customer->fill([
                'name' => $validated['customer_name'],
                'phone' => $validated['phone'],
            ]);
            if (empty($customer->email)) {
                $customer->email = $validated['email'];
            }
            $customer->save();

            $duplicate = Reservation::query()
                ->where('email', $validated['email'])
                ->whereDate('reservation_date', $startAt->toDateString())
                ->whereIn('status', Reservation::ACTIVE_STATUSES)
                ->get()
                ->first(function (Reservation $reservation) use ($startAt, $endAt) {
                    $existingStart = $reservation->reservationDateTime();
                    $existingEnd = $existingStart->copy()->addMinutes(120);
                    return $existingStart->lt($endAt) && $existingEnd->gt($startAt);
                });

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'reservation_time' => 'Ya existe una reservación activa con este correo para ese horario.',
                ]);
            }

            $tables = RestaurantTable::query()
                ->where('is_active', true)
                ->whereIn('status', ['disponible', 'ocupada', 'reservada'])
                ->where('capacity', '>=', (int) $validated['people_count'])
                ->orderBy('capacity')
                ->orderBy('name')
                ->lockForUpdate()
                ->get();

            $assignedTable = null;
            foreach ($tables as $table) {
                $conflict = Reservation::query()
                    ->where('restaurant_table_id', $table->id)
                    ->whereDate('reservation_date', $startAt->toDateString())
                    ->whereIn('status', Reservation::ACTIVE_STATUSES)
                    ->get()
                    ->contains(function (Reservation $reservation) use ($startAt, $endAt) {
                        $existingStart = $reservation->reservationDateTime();
                        $existingEnd = $existingStart->copy()->addMinutes(120);
                        return $existingStart->lt($endAt) && $existingEnd->gt($startAt);
                    });

                if (! $conflict) {
                    $assignedTable = $table;
                    break;
                }
            }

            if (! $assignedTable) {
                throw ValidationException::withMessages([
                    'reservation_time' => 'No hay mesas disponibles para la fecha, hora y cantidad de personas seleccionadas.',
                ]);
            }

            Reservation::query()->create([
                'customer_id' => $customer->id,
                'restaurant_table_id' => $assignedTable->id,
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'reservation_date' => $startAt->toDateString(),
                'reservation_time' => $startAt->format('H:i:s'),
                'people_count' => (int) $validated['people_count'],
                'status' => Reservation::STATUS_PENDING,
                'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            ]);
        });

        return redirect()
            ->to(route('home').'#reservar')
            ->with('success', 'Tu solicitud de reservación fue enviada correctamente. Te confirmaremos la disponibilidad a la brevedad.');
    }
}
