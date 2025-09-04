<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as Pdf;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('orderItems.menu')->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all();
        return view('orders.create', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|integer|min:1',
            'menu_ids' => 'required|array',
            'quantities' => 'required|array',
        ]);

        // Validate that arrays are not empty and have the same length
        if (empty($request->menu_ids) || empty($request->quantities)) {
            return back()->withErrors(['menu_ids' => 'Minimal satu item menu diperlukan.']);
        }

        if (count($request->menu_ids) !== count($request->quantities)) {
            return back()->withErrors(['menu_ids' => 'Item menu dan jumlah tidak cocok.']);
        }

        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->menu_ids as $index => $menuId) {
            $menu = Menu::findOrFail($menuId);
            $quantity = $request->quantities[$index];

            if ($quantity < 1) {
            return back()->withErrors(['quantities' => 'Jumlah harus minimal 1.']);
            }

            $subtotal = $menu->price * $quantity;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menuId,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => $totalPrice,
        ]);

        foreach ($orderItems as $item) {
            $order->orderItems()->create($item);
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    /**
     * Generate PDF receipt for the specified order.
     */
    public function receipt(string $id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);

        $pdf = Pdf::loadView('orders.receipt_pdf', compact('order'));

        return $pdf->download('struk-pesanan-' . $order->id . '.pdf');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);
        $menus = Menu::all();
        return view('orders.edit', compact('order', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|integer|min:1',
            'menu_ids' => 'required|array',
            'quantities' => 'required|array',
        ]);

        // Validate that arrays are not empty and have the same length
        if (empty($request->menu_ids) || empty($request->quantities)) {
            return back()->withErrors(['menu_ids' => 'Minimal satu item menu diperlukan.']);
        }

        if (count($request->menu_ids) !== count($request->quantities)) {
            return back()->withErrors(['menu_ids' => 'Item menu dan jumlah tidak cocok.']);
        }

        $order = Order::findOrFail($id);
        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->menu_ids as $index => $menuId) {
            $menu = Menu::findOrFail($menuId);
            $quantity = $request->quantities[$index];

            if ($quantity < 1) {
                return back()->withErrors(['quantities' => 'Jumlah harus minimal 1.']);
            }

            $subtotal = $menu->price * $quantity;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menuId,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        // Update order
        $order->update([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => $totalPrice,
        ]);

        // Delete existing order items and create new ones
        $order->orderItems()->delete();
        foreach ($orderItems as $item) {
            $order->orderItems()->create($item);
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
