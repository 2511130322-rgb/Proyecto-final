<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $this->parseDate($request->query('from'), now()->startOfMonth()->toDateString());
        $to = $this->parseDate($request->query('to'), now()->toDateString());
        if ($from->greaterThan($to)) {
            [$from, $to] = [$to, $from];
        }

        $fromDate = $from->toDateString();
        $toDate = $to->toDateString();
        $fromDateTime = $from->copy()->startOfDay();
        $toDateTime = $to->copy()->endOfDay();

        $paidPayments = Payment::query()
            ->where('status', 'pagado')
            ->whereBetween('paid_at', [$fromDateTime, $toDateTime]);

        $totalSales = (float) (clone $paidPayments)->sum('amount');
        $salesCount = (clone $paidPayments)->count();
        $averageTicket = $salesCount > 0 ? round($totalSales / $salesCount, 2) : 0.0;

        $ordersBase = Order::query()->whereBetween('order_date', [$fromDateTime, $toDateTime]);
        $ordersCount = (clone $ordersBase)->count();
        $cancelledOrders = (clone $ordersBase)->where('status', 'cancelado')->count();

        $salesByMethod = Payment::query()
            ->select('method', DB::raw('COUNT(*) as total_count'), DB::raw('SUM(amount) as total_amount'))
            ->where('status', 'pagado')
            ->whereBetween('paid_at', [$fromDateTime, $toDateTime])
            ->groupBy('method')
            ->orderByDesc('total_amount')
            ->get();

        $ordersByStatus = Order::query()
            ->select('status', DB::raw('COUNT(*) as total_count'), DB::raw('SUM(total) as total_amount'))
            ->whereBetween('order_date', [$fromDateTime, $toDateTime])
            ->groupBy('status')
            ->orderByDesc('total_count')
            ->get();

        $topProducts = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_details.product_id')
            ->select(
                'order_details.product_id',
                DB::raw("COALESCE(products.name, order_details.product_name) as name"),
                DB::raw('SUM(order_details.quantity) as quantity'),
                DB::raw('SUM(order_details.subtotal) as amount')
            )
            ->whereBetween('orders.order_date', [$fromDateTime, $toDateTime])
            ->where('orders.status', '!=', 'cancelado')
            ->groupBy('order_details.product_id', 'products.name', 'order_details.product_name')
            ->orderByDesc('quantity')
            ->limit(8)
            ->get();

        $recentSales = Payment::query()
            ->with(['order.customer', 'cashier'])
            ->where('status', 'pagado')
            ->whereBetween('paid_at', [$fromDateTime, $toDateTime])
            ->latest('paid_at')
            ->limit(10)
            ->get();

        $days = [];
        $cursor = $from->copy();
        while ($cursor->lte($to)) {
            $days[$cursor->toDateString()] = ['date' => $cursor->toDateString(), 'label' => $cursor->format('d/m'), 'amount' => 0.0, 'count' => 0];
            $cursor->addDay();
        }

        $salesByDay = Payment::query()
            ->select(DB::raw('DATE(paid_at) as day'), DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as total_count'))
            ->where('status', 'pagado')
            ->whereBetween('paid_at', [$fromDateTime, $toDateTime])
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->orderBy('day')
            ->get();

        foreach ($salesByDay as $row) {
            $day = (string) $row->day;
            if (isset($days[$day])) {
                $days[$day]['amount'] = (float) $row->total_amount;
                $days[$day]['count'] = (int) $row->total_count;
            }
        }

        return view('admin.reports.index', [
            'filters' => ['from' => $fromDate, 'to' => $toDate],
            'summary' => [
                'total_sales' => $totalSales,
                'sales_count' => $salesCount,
                'average_ticket' => $averageTicket,
                'orders_count' => $ordersCount,
                'cancelled_orders' => $cancelledOrders,
            ],
            'salesByMethod' => $salesByMethod,
            'ordersByStatus' => $ordersByStatus,
            'topProducts' => $topProducts,
            'recentSales' => $recentSales,
            'salesByDay' => array_values($days),
            'methodLabels' => [
                'efectivo' => 'Efectivo',
                'tarjeta' => 'Tarjeta',
                'transferencia' => 'Transferencia',
            ],
            'statusLabels' => [
                'pendiente' => 'Pendiente',
                'en_preparacion' => 'En preparación',
                'listo' => 'Listo',
                'entregado' => 'Entregado',
                'cancelado' => 'Cancelado',
            ],
        ]);
    }

    private function parseDate(mixed $value, string $fallback): Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return Carbon::parse($fallback);
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->startOfDay();
        } catch (\Throwable) {
            return Carbon::parse($fallback);
        }
    }
}
