<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $tables = RestaurantTable::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tables.index', [
            'tables' => $tables,
            'filters' => ['q' => $search, 'status' => $status],
            'statuses' => self::statuses(),
            'stats' => [
                'total' => RestaurantTable::query()->count(),
                'available' => RestaurantTable::query()->where('status', 'disponible')->count(),
                'occupied' => RestaurantTable::query()->where('status', 'ocupada')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.tables.create', [
            'table' => new RestaurantTable(['status' => 'disponible', 'is_active' => true, 'capacity' => 4]),
            'statuses' => self::statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['is_active'] = $request->boolean('is_active');
        RestaurantTable::query()->create($data);

        return redirect()->route('admin.tables.index')->with('success', 'Mesa creada correctamente.');
    }

    public function edit(RestaurantTable $table): View
    {
        return view('admin.tables.edit', [
            'table' => $table,
            'statuses' => self::statuses(),
        ]);
    }

    public function update(Request $request, RestaurantTable $table): RedirectResponse
    {
        $data = $this->validatedData($request, $table);
        $data['is_active'] = $request->boolean('is_active');
        $table->update($data);

        return redirect()->route('admin.tables.index')->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
        if ($table->orders()->exists()) {
            return back()->with('error', 'No se puede eliminar la mesa porque tiene pedidos asociados. Puedes desactivarla o cambiar su estado.');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Mesa eliminada correctamente.');
    }

    private function validatedData(Request $request, ?RestaurantTable $table = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('restaurant_tables', 'name')->ignore($table?->id)],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'location' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(array_keys(self::statuses()))],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'El nombre de la mesa es obligatorio.',
            'name.unique' => 'Ya existe una mesa con este nombre.',
            'capacity.required' => 'La capacidad es obligatoria.',
            'capacity.min' => 'La capacidad debe ser al menos 1.',
            'status.required' => 'Selecciona un estado.',
            'status.in' => 'El estado seleccionado no es válido.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            'disponible' => 'Disponible',
            'ocupada' => 'Ocupada',
            'reservada' => 'Reservada',
            'mantenimiento' => 'Mantenimiento',
        ];
    }
}
