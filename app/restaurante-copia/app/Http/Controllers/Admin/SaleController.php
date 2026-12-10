<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $method = (string) $request->query('method', '');
        $status = (string) $request->query('status', '');
        $date = (string) $request->query('date', '');

        $payments = Payment::query()
            ->with(['order.table', 'order.customer', 'cashier'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('reference', 'like', "%{$search}%")
                        ->orWhereHas('order', function ($orderQuery) use ($search) {
                            $orderQuery->where('code', 'like', "%{$search}%")
                                ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                        });
                });
            })
            ->when($method !== '', fn ($query) => $query->where('method', $method))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($date !== '', fn ($query) => $query->whereDate('paid_at', $date))
            ->latest('paid_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $today = now()->toDateString();
        $paidBase = Payment::query()->where('status', 'pagado');

        return view('admin.sales.index', [
            'payments' => $payments,
            'filters' => ['q' => $search, 'method' => $method, 'status' => $status, 'date' => $date],
            'methods' => self::methods(),
            'statuses' => self::statuses(),
            'stats' => [
                'today_amount' => (float) (clone $paidBase)->whereDate('paid_at', $today)->sum('amount'),
                'today_count' => (clone $paidBase)->whereDate('paid_at', $today)->count(),
                'month_amount' => (float) (clone $paidBase)->whereYear('paid_at', now()->year)->whereMonth('paid_at', now()->month)->sum('amount'),
                'total_count' => (clone $paidBase)->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $orders = $this->payableOrdersQuery()->get();
        $selectedOrder = null;
        $orderId = $request->query('order_id');
        if ($orderId) {
            $selectedOrder = $orders->firstWhere('id', (int) $orderId);
        }

        return view('admin.sales.create', [
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'methods' => self::methods(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'method' => ['required', Rule::in(array_keys(self::methods()))],
            'received_amount' => ['nullable', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'order_id.required' => 'Selecciona un pedido para registrar el pago.',
            'method.required' => 'Selecciona el método de pago.',
        ]);

        $payment = DB::transaction(function () use ($request, $validated) {
            $order = Order::query()->with('payment')->lockForUpdate()->findOrFail($validated['order_id']);

            if ($order->status === 'cancelado') {
                throw ValidationException::withMessages(['order_id' => 'No se puede cobrar un pedido cancelado.']);
            }

            if ($order->payment && $order->payment->status === 'pagado') {
                throw ValidationException::withMessages(['order_id' => 'Este pedido ya tiene un pago registrado.']);
            }

            $amount = round((float) $order->total, 2);
            $received = $validated['method'] === 'efectivo'
                ? round((float) ($validated['received_amount'] ?? 0), 2)
                : $amount;

            if ($validated['method'] === 'efectivo' && $received < $amount) {
                throw ValidationException::withMessages([
                    'received_amount' => 'El monto recibido debe ser igual o mayor al total del pedido.',
                ]);
            }

            if (in_array($validated['method'], ['tarjeta', 'transferencia'], true) && blank($validated['reference'] ?? null)) {
                throw ValidationException::withMessages([
                    'reference' => 'Ingresa la referencia/operación para pagos con tarjeta o transferencia.',
                ]);
            }

            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'user_id' => $request->user()->id,
                    'method' => $validated['method'],
                    'amount' => $amount,
                    'received_amount' => $received,
                    'change_amount' => $validated['method'] === 'efectivo' ? round($received - $amount, 2) : 0,
                    'reference' => filled($validated['reference'] ?? null) ? trim((string) $validated['reference']) : null,
                    'status' => 'pagado',
                    'paid_at' => now(),
                    'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
                ]
            );

            // Si el pedido estaba listo, al cobrarlo lo marcamos como entregado.
            if ($order->status === 'listo') {
                $order->status = 'entregado';
                $order->save();
                $this->releaseTableIfFree($order->restaurant_table_id);
            } elseif ($order->status === 'entregado') {
                $this->releaseTableIfFree($order->restaurant_table_id);
            }

            return $payment;
        });

        return redirect()->route('admin.sales.show', $payment)->with('success', 'Pago registrado correctamente.');
    }

    public function show(Payment $sale): View
    {
        $sale->load(['order.details', 'order.table', 'order.customer', 'order.user', 'cashier']);

        return view('admin.sales.show', [
            'payment' => $sale,
            'methods' => self::methods(),
            'statuses' => self::statuses(),
        ]);
    }

    public function void(Request $request, Payment $sale): RedirectResponse
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Solo el administrador puede anular un pago.');
        }

        if ($sale->status === 'anulado') {
            return back()->with('error', 'Este pago ya está anulado.');
        }

        $sale->update([
            'status' => 'anulado',
            'notes' => trim((string) (($sale->notes ? $sale->notes . ' | ' : '') . 'Anulado por ' . ($request->user()->name ?? 'administrador') . ' el ' . now()->format('d/m/Y H:i'))),
        ]);

        return back()->with('success', 'Pago anulado correctamente.');
    }

    private function payableOrdersQuery()
    {
        return Order::query()
            ->with(['table', 'customer', 'payment'])
            ->where('status', '!=', 'cancelado')
            ->where(function ($query) {
                $query->whereDoesntHave('payment')
                    ->orWhereHas('payment', fn ($q) => $q->where('status', '!=', 'pagado'));
            })
            ->orderByRaw("FIELD(status, 'listo', 'entregado', 'en_preparacion', 'pendiente')")
            ->latest('order_date')
            ->latest('id');
    }

    private function releaseTableIfFree(?int $tableId): void
    {
        if (! $tableId) {
            return;
        }

        $table = \App\Models\RestaurantTable::query()->find($tableId);
        if (! $table || ! $table->is_active || $table->status === "mantenimiento") {
            return;
        }

        $stillOccupied = Order::query()
            ->where("restaurant_table_id", $tableId)
            ->whereIn("status", ["pendiente", "en_preparacion", "listo"])
            ->exists();

        $table->status = $stillOccupied ? "ocupada" : "disponible";
        $table->save();
    }

    public static function methods(): array
    {
        return [
            "efectivo" => "Efectivo",
            "tarjeta" => "Tarjeta",
            "transferencia" => "Transferencia",
        ];
    }

    public static function statuses(): array
    {
        return [
            "pagado" => "Pagado",
            "anulado" => "Anulado",
        ];
    }
}
