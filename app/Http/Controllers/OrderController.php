<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrderController extends Controller
{
    /**
     * Display all orders with filter
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Order::query();

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('item_name', 'like', "%{$search}%");
                });
            }

            $orders = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 10));

            return response()->json([
                'success' => true,
                'data' => OrderResource::collection($orders),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'total_pages' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                ],
                'message' => 'Orders retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve orders',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Create a new order
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        try {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'item_name' => $request->item_name,
                'price' => $request->price,
                'status' => $request->status ?? 'pending',
            ]);

            return response()->json([
                'success' => true,
                'data' => new OrderResource($order),
                'message' => 'Order created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Update order status
     */
    public function update(UpdateOrderStatusRequest $request, string $id): JsonResponse
    {
        try {
            $order = Order::findOrFail($id);

            if ($order->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot update order that is already {$order->status}",
                    'current_status' => $order->status
                ], 400);
            }

            $oldStatus = $order->status;
            $order->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'data' => new OrderResource($order->fresh()),
                'message' => "Order status updated from {$oldStatus} to {$request->status}",
                'previous_status' => $oldStatus
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function stats(): JsonResponse
    {
        try {
            $stats = [
                'total_orders' => Order::count(),
                'pending_orders' => Order::pending()->count(),
                'paid_orders' => Order::paid()->count(),
                'cancelled_orders' => Order::cancelled()->count(),
                'total_revenue' => Order::paid()->sum('price'),
                'average_order_value' => Order::paid()->avg('price') ?? 0,
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve statistics'
            ], 500);
        }
    }
}
