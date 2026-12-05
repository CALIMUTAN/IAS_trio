<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $r)
    {
        Gate::authorize('viewAny', Item::class);

        $items = Item::with('holder')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")
                ->orWhere('serial_number', 'like', "%$s%")
                ->orWhere('location', 'like', "%$s%")))
            ->when($r->category, fn ($q, $c) => $q->where('category', $c))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('items.index', [
            'items'      => $items,
            'categories' => Item::distinct()->orderBy('category')->pluck('category'),
            'counts'     => Item::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Item::class);

        return view('items.form', [
            'item'  => new Item(['status' => 'in_stock']),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $r)
    {
        Gate::authorize('create', Item::class);

        $item = Item::create($this->data($r));
        ActivityLog::record("Added {$item->name}");

        return redirect()->route('items.index')->with('ok', 'Item added.');
    }

    public function edit(Item $item)
    {
        Gate::authorize('update', $item);

        return view('items.form', [
            'item'  => $item,
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function update(Request $r, Item $item)
    {
        Gate::authorize('update', $item);

        $item->update($this->data($r, $item));
        ActivityLog::record("Edited {$item->name}");

        return redirect()->route('items.index')->with('ok', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        Gate::authorize('delete', $item);

        $item->delete();
        ActivityLog::record("Deleted {$item->name}");

        return back()->with('ok', 'Item deleted.');
    }

    // Staff, admin, super admin
    public function checkout(Item $item)
    {
        Gate::authorize('checkout', $item);

        $item->update(['status' => 'checked_out', 'holder_id' => auth()->id()]);
        ActivityLog::record("Checked out {$item->name}");

        return back()->with('ok', 'Item checked out.');
    }

    // Staff (own items only), admin and super admin (any item)
    public function return(Item $item)
    {
        Gate::authorize('return', $item);

        $item->update(['status' => 'in_stock', 'holder_id' => null]);
        ActivityLog::record("Returned {$item->name}");

        return back()->with('ok', 'Item returned.');
    }

    private function data(Request $r, ?Item $item = null): array
    {
        $d = $r->validate([
            'name'          => ['required', 'string', 'max:255'],
            'category'      => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100', Rule::unique('items')->ignore($item)],
            'status'        => ['required', Rule::in(array_keys(Item::STATUSES))],
            'holder_id'     => ['nullable', 'exists:users,id'],
            'location'      => ['nullable', 'string', 'max:255'],
        ]);

        $d['category'] = $d['category'] ?: 'Other';

        // Only checked-out items have a holder
        if ($d['status'] !== 'checked_out') {
            $d['holder_id'] = null;
        } elseif (empty($d['holder_id'])) {
            $d['holder_id'] = auth()->id();
        }

        return $d;
    }
}