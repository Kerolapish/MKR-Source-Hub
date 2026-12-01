<?php

namespace App\Http\Controllers;

use App\Models\HardwareItem;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HardwareItemController extends Controller
{
    private const CATEGORIES = [
        'Sensor',
        'Microcontroller',
        'Fertigation',
        'Network',
        'Machinery',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        $supplierId = (int) $request->query('supplier_id', 0);

        $itemsQuery = HardwareItem::query()->with('supplier');

        if ($search !== '') {
            $itemsQuery->where(function ($query) use ($search) {
                $query->where('item_name', 'like', '%'.$search.'%')
                    ->orWhere('specifications', 'like', '%'.$search.'%')
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery->where('supplier_name', 'like', '%'.$search.'%');
                    });
            });
        }

        if (in_array($category, self::CATEGORIES, true)) {
            $itemsQuery->where('category', $category);
        } else {
            $category = '';
        }

        if ($supplierId > 0) {
            $itemsQuery->where('supplier_id', $supplierId);
        }

        $items = $itemsQuery->orderByDesc('id')->get();
        $suppliers = Supplier::query()->orderBy('supplier_name')->get();
        $editingItem = $request->old('item_id')
            ? HardwareItem::find($request->old('item_id'))
            : null;

        return view('hardware.index', compact(
            'items',
            'suppliers',
            'search',
            'category',
            'supplierId',
            'editingItem'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->validationRules());
        $data['specifications'] = $data['specifications'] ?? '';
        $data['lead_time_days'] = $data['lead_time_days'] ?? 7;

        HardwareItem::create($data);

        return redirect()->route('hardware.index')->with('success', 'Item created successfully.');
    }

    public function update(Request $request, HardwareItem $hardwareItem): RedirectResponse
    {
        $data = $request->validate($this->validationRules());
        $data['specifications'] = $data['specifications'] ?? '';
        $data['lead_time_days'] = $data['lead_time_days'] ?? 7;

        $hardwareItem->update($data);

        return redirect()->route('hardware.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(HardwareItem $hardwareItem): RedirectResponse
    {
        try {
            $hardwareItem->delete();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->route('hardware.index')
                ->with('error', 'This hardware item cannot be deleted while it is in use.');
        }

        return redirect()->route('hardware.index')->with('success', 'Item deleted successfully.');
    }

    private function validationRules(): array
    {
        return [
            'item_name' => ['required', 'string', 'max:200'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'lead_time_days' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'specifications' => ['nullable', 'string'],
        ];
    }
}
