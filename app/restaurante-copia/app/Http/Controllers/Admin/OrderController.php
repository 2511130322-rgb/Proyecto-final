<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\RestaurantTable;
use App\Support\RoleAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $user = $request->user();

        $orders = Order::query()
            ->with(['table', 'customer', 'user'])
            ->withCount('details')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('code', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('table', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($user?->roleSlug() === RoleAccess::ROLE_WAITER, fn ($query) => $query->where('user_id', $user->id))
            ->latest('order_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $countsBase = Order::query()->when($user?->roleSlug() === RoleAccess::ROLE_WAITER, fn ($query) => $query->where('user_id', $user->id));

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => ['q' => $search, 'status' => $status],
            'statuses' => self::statuses(),
            'statusColors' => self::statusColors(),
            'stats' => [
                'total' => (clone $countsBase)->count(),
                'pending' => (clone $countsBase)->where('status', 'pendiente')->count(),
                'preparing' => (clone $countsBase)->where('status', 'en_preparacion')->count(),
                'ready' => (clone $countsBase)->where('status', 'listo')->count(),
            ],
            'canCreate' => $user?->hasAnyRole([RoleAccess::ROLE_ADMIN, RoleAccess::ROLE_WAITER]) ?? false,
        ]);
    }

    public function create(Request $request): View
    {
        $this->ensureCanCreate($request);
        return view('admin.orders.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureCanCreate($request);
        $validated = $this->validatedOrder($request);
        $items = $this->normalizeItems($request);

        DB::transaction(function () use ($request, $validated, $items) {
            $order = new Order();
            $order->fill($validated);
            $order->user_id = $request->user()->id;
            $order->order_date = now();
            $order->status = 'pendiente';
            $order->code = $this->generateCode();
            $order->subtotal = 0;
            $order->tax = 0;
            $order->total = 0;
            $order->save();

            $this->syncDetails($order, $items);
            $this->syncTableStatus($order->restaurant_table_id, $order->status);
        });

        return redirect()->route('admin.orders.index')->with('success', 'Pedido creado correctamente.');
    }

    public function show(Request $request, Order $order): View
    {
        $this->ensureCanView($request, $order);
        $order->load(['details.product', 'table', 'customer', 'user', 'payment']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => self::statuses(),
            'statusColors' => self::statusColors(),
            'canManage' => $request->user()?->hasAnyRole([RoleAccess::ROLE_ADMIN, RoleAccess::ROLE_WAITER]) ?? false,
        ]);
    }

    public function edit(Request $request, Order $order): View
    {
        $this->ensureCanManage($request, $order);
        $order->load('details');
        return view('admin.orders.edit', $this->formData($order));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->ensureCanManage($request, $order);

        if (in_array($order->status, ['entregado', 'cancelado'], true)) {
            return back()->with('error', 'No se puede editar un pedido entregado o cancelado.');
        }

        $validated = $this->validatedOrder($request);
        $items = $this->normalizeItems($request);
        $oldTableId = $order->restaurant_table_id;

        DB::transaction(function () use ($order, $validated, $items, $oldTableId) {
            $order->fill($validated);
            $order->save();

            $order->details()->delete();
            $this->syncDetails($order, $items);
            $this->syncTableStatus($order->restaurant_table_id, $order->status);

            if ($oldTableId && (int) $oldTableId !== (int) $order->restaurant_table_id) {
                $this->refreshTableStatus((int) $oldTableId);
            }
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Pedido actualizado correctamente.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->ensureCanUpdateStatus($request, $order);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::statuses()))],
        ]);

        $from = $order->status;
        $to = $data['status'];
        $user = $request->user();

        if (! $this->canTransition($from, $to, $user?->roleSlug())) {
            return back()->with('error', 'No tienes permiso para cambiar el pedido a ese estado.');
        }

        $order->status = $to;
        $order->save();
        $this->syncTableStatus($order->restaurant_table_id, $order->status);

        return back()->with('success', 'Estado del pedido actualizado.');
    }

    public function destroy(Request $request, Order $order): RedirectResponse
    {
        $this->ensureCanManage($request, $order);

        if ($order->status === 'entregado') {
            return back()->with('error', 'No se puede eliminar un pedido entregado.');
        }

        $tableId = $order->restaurant_table_id;
        DB::transaction(function () use ($order, $tableId) {
            $order->delete();
            if ($tableId) {
                $this->refreshTableStatus((int) $tableId);
            }
        });

        return redirect()->route('admin.orders.index')->with('success', 'Pedido eliminado correctamente.');
    }

    private function formData(?Order $order = null): array
    {
        $products = Product::query()
            ->with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get(['id', 'category_id', 'name', 'price']);

        $tables = RestaurantTable::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'capacity', 'status']);

        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone']);

        $items = [];
        if ($order) {
            $items = $order->details->map(fn ($d) => [
                'product_id' => $d->product_id,
                'quantity' => $d->quantity,
                'notes' => $d->notes,
            ])->values()->all();
        }

        return compact('order', 'products', 'tables', 'customers', 'items') + ['statuses' => self::statuses()];
    }

    private function validatedOrder(Request $request): array
    {
        return $request->validate([
            'restaurant_table_id' => ['nullable', 'integer', 'exists:restaurant_tables,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ], [
            'items.required' => 'Agrega al menos un producto al pedido.',
            'items.min' => 'Agrega al menos un producto al pedido.',
            'items.*.product_id.required' => 'Selecciona un producto.',
            'items.*.quantity.required' => 'Ingresa la cantidad.',
            'items.*.quantity.min' => 'La cantidad mínima es 1.',
        ]);
    }

    private function normalizeItems(Request $request): array
    {
        $items = collect($request->input('items', []))
            ->filter(fn ($row) => is_array($row) && ! empty($row['product_id']))
            ->map(fn ($row) => [
                'product_id' => (int) $row['product_id'],
                'quantity' => max(1, (int) ($row['quantity'] ?? 1)),
                'notes' => filled($row['notes'] ?? null) ? trim((string) $row['notes']) : null,
            ])
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Agrega al menos un producto al pedido.']);
        }

        $duplicates = $items->pluck('product_id')->duplicates();
        if ($duplicates->isNotEmpty()) {
            throw ValidationException::withMessages(['items' => 'No repitas el mismo producto en varias filas. Ajusta la cantidad en una sola fila.']);
        }

        return $items->all();
    }

    private function syncDetails(Order $order, array $items): void
    {
        $products = Product::query()->whereIn('id', collect($items)->pluck('product_id'))->get()->keyBy('id');
        $subtotal = 0;

        foreach ($items as $item) {
            $product = $products->get($item['product_id']);
            if (! $product) {
                throw ValidationException::withMessages(['items' => 'Uno de los productos seleccionados no existe.']);
            }
            if (! $product->is_available) {
                throw ValidationException::withMessages(['items' => "El producto {$product->name} no está disponible."]);
            }

            $lineSubtotal = round(((float) $product->price) * $item['quantity'], 2);
            $subtotal += $lineSubtotal;

            $order->details()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->price,
                'quantity' => $item['quantity'],
                'subtotal' => $lineSubtotal,
                'notes' => $item['notes'],
            ]);
        }

        $order->subtotal = round($subtotal, 2);
        $order->tax = 0;
        $order->total = round($subtotal, 2);
        $order->save();
    }

    private function generateCode(): string
    {
        $date = now()->format('Ymd');
        $prefix = 'PED-' . $date . '-';

        for ($i = 0; $i < 20; $i++) {
            $seq = (int) Order::query()->whereDate('created_at', now()->toDateString())->count() + $i + 1;
            $code = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            if (! Order::query()->where('code', $code)->exists()) {
                return $code;
            }
        }

        return $prefix . strtoupper(substr(uniqid(), -6));
    }

    private function syncTableStatus(?int $tableId, string $orderStatus): void
    {
        if (! $tableId) {
            return;
        }

        $table = RestaurantTable::query()->find($tableId);
        if (! $table || ! $table->is_active || $table->status === 'mantenimiento') {
            return;
        }

        $occupies = in_array($orderStatus, ['pendiente', 'en_preparacion', 'listo'], true);
        if ($occupies) {
            $table->status = 'ocupada';
            $table->save();
            return;
        }

        $stillOccupied = Order::query()
            ->where('restaurant_table_id', $tableId)
            ->whereIn('status', ['pendiente', 'en_preparacion', 'listo'])
            ->exists();
        $table->status = $stillOccupied ? 'ocupada' : 'disponible';
        $table->save();
    }

    private function refreshTableStatus(int $tableId): void
    {
        $this->syncTableStatus($tableId, 'entregado');
    }

    private function ensureCanCreate(Request $request): void
    {
        if (! $request->user()?->hasAnyRole([RoleAccess::ROLE_ADMIN, RoleAccess::ROLE_WAITER])) {
            abort(403, 'No tienes permisos para crear pedidos.');
        }
    }

    private function ensureCanView(Request $request, Order $order): void
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }
        if ($user->isAdmin() || $user->roleSlug() === RoleAccess::ROLE_CASHIER) {
            return;
        }
        if ($user->roleSlug() === RoleAccess::ROLE_WAITER && (int) $order->user_id === (int) $user->id) {
            return;
        }
        abort(403, 'No tienes permisos para ver este pedido.');
    }

    private function ensureCanManage(Request $request, Order $order): void
    {
        $user = $request->user();
        if ($user?->isAdmin()) {
            return;
        }
        if ($user?->roleSlug() === RoleAccess::ROLE_WAITER && (int) $order->user_id === (int) $user->id) {
            return;
        }
        abort(403, 'No tienes permisos para modificar este pedido.');
    }

    private function ensureCanUpdateStatus(Request $request, Order $order): void
    {
        $user = $request->user();
        $role = $user?->roleSlug();

        if (in_array($role, [RoleAccess::ROLE_ADMIN, RoleAccess::ROLE_COOK], true)) {
            return;
        }
        if ($role === RoleAccess::ROLE_WAITER && (int) $order->user_id === (int) $user->id) {
            return;
        }

        abort(403, 'No tienes permisos para actualizar el estado de este pedido.');
    }

    private function canTransition(string $from, string $to, ?string $role): bool
    {
        if ($from === $to) {
            return true;
        }
        if ($role === RoleAccess::ROLE_ADMIN) {
            return in_array($to, array_keys(self::statuses()), true);
        }
        if ($role === RoleAccess::ROLE_COOK) {
            return in_array([$from, $to], [
                ['pendiente', 'en_preparacion'],
                ['en_preparacion', 'listo'],
                ['listo', 'en_preparacion'],
            ], true);
        }
        if ($role === RoleAccess::ROLE_WAITER) {
            return in_array([$from, $to], [
                ['pendiente', 'cancelado'],
                ['listo', 'entregado'],
            ], true);
        }
        return false;
    }

    public static function statuses(): array
    {
        return [
            'pendiente' => 'Pendiente',
            'en_preparacion' => 'En preparación',
            'listo' => 'Listo',
            'entregado' => 'Entregado',
            'cancelado' => 'Cancelado',
        ];
    }

    public static function statusColors(): array
    {
        return [
            'pendiente' => 'warning text-dark',
            'en_preparacion' => 'primary',
            'listo' => 'info text-dark',
            'entregado' => 'success',
            'cancelado' => 'danger',
        ];
    }
}
