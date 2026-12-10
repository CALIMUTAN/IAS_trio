<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $r): View
    {
        Gate::authorize('viewAny', Item::class);

        $items = Item::with('category')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")
                ->orWhere('serial_number_index', Item::blindIndex($s))
                ->orWhere('location', 'like', "%$s%")))
            ->when($r->category, fn ($q, $c) => $q->where('category_id', $c))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('items.index', [
            'items'      => $items,
            'categories' => Category::orderBy('name')->get(),
            'counts'     => Item::selectRaw('status, count(*) as c')
                ->groupBy('status')
                ->pluck('c', 'status'),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Item::class);

        return view('items.form', [
            'item' => new Item([
                'quantity' => 0,
                'status'   => 'out_of_stock',
            ]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $r): RedirectResponse
    {
        Gate::authorize('create', Item::class);

        $item = Item::create($this->data($r));

        ActivityLog::record("Added new item: {$item->name} ({$item->quantity} units)");

        return redirect()->route('items.index')
            ->with('ok', 'Item added successfully.');
    }

    public function edit(Item $item): View
    {
        Gate::authorize('update', $item);

        return view('items.form', [
            'item'       => $item,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $r, Item $item): RedirectResponse
    {
        Gate::authorize('update', $item);

        $item->update($this->data($r, $item));

        ActivityLog::record("Edited item details: {$item->name}");

        return redirect()->route('items.index')
            ->with('ok', 'Item updated successfully.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        Gate::authorize('delete', $item);

        $name = $item->name;
        $item->delete();

        ActivityLog::record("Deleted item: {$name}");

        return back()->with('ok', 'Item deleted.');
    }

    public function stockIn(Request $r, Item $item): RedirectResponse
    {
        Gate::authorize('stockIn', $item);

        $d = $r->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item->increment('quantity', $d['quantity']);
        $this->syncStatus($item);

        ActivityLog::record(
            "Added {$d['quantity']} unit(s) to {$item->name}. New quantity: {$item->quantity}"
        );

        return back()->with('ok', 'Stock added successfully.');
    }

    public function stockOut(Request $r, Item $item): RedirectResponse
    {
        Gate::authorize('stockOut', $item);

        $d = $r->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($d['quantity'] > $item->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        $item->decrement('quantity', $d['quantity']);
        $this->syncStatus($item);

        ActivityLog::record(
            "Deducted {$d['quantity']} unit(s) from {$item->name}. New quantity: {$item->quantity}"
        );

        return back()->with('ok', 'Stock deducted successfully.');
    }

    public function checkout(Request $r, Item $item): RedirectResponse
    {
        Gate::authorize('viewAny', Item::class);

        $d = $r->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $qty = $d['quantity'] ?? 1;

        if ($item->status === 'repair') {
            return back()->withErrors(['quantity' => 'This item is under repair and cannot be checked out.']);
        }

        if ($qty > $item->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        $item->decrement('quantity', $qty);
        $this->syncStatus($item);

        ActivityLog::record(
            "Checked out {$qty} unit(s) of {$item->name}. Remaining: {$item->quantity}"
        );

        return back()->with('ok', 'Item checked out successfully.');
    }

    public function return(Request $r, Item $item): RedirectResponse
    {
        Gate::authorize('viewAny', Item::class);

        $d = $r->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $qty = $d['quantity'] ?? 1;

        $item->increment('quantity', $qty);
        $this->syncStatus($item);

        ActivityLog::record(
            "Returned {$qty} unit(s) of {$item->name}. Quantity now: {$item->quantity}"
        );

        return back()->with('ok', 'Item returned successfully.');
    }

    /**
     * Keep status in sync with quantity, unless the item is under repair.
     */
    private function syncStatus(Item $item): void
    {
        $item->refresh();

        if ($item->status !== 'repair') {
            $item->update([
                'status' => $item->quantity > 0 ? 'in_stock' : 'out_of_stock',
            ]);
        }
    }

    private function data(Request $r, ?Item $item = null): array
    {
        $d = $r->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                // serial_number is encrypted, so uniqueness is checked
                // against the keyed hash (blind index), not the column itself.
                function ($attribute, $value, $fail) use ($item) {
                    if (! $value) {
                        return;
                    }

                    $exists = Item::where('serial_number_index', Item::blindIndex($value))
                        ->when($item, fn ($q) => $q->whereKeyNot($item->id))
                        ->exists();

                    if ($exists) {
                        $fail('This serial number already exists.');
                    }
                },
            ],
            'quantity' => ['required', 'integer', 'min:0'],
            'status'   => ['nullable', Rule::in(array_keys(Item::STATUSES))],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $d['status'] = ($d['status'] ?? null) === 'repair'
            ? 'repair'
            : ($d['quantity'] > 0 ? 'in_stock' : 'out_of_stock');

        return $d;
    }
}