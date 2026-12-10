<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\AdjustSparepartStockRequest;
use App\Http\Requests\MasterData\StoreSparepartRequest;
use App\Http\Requests\MasterData\UpdateSparepartRequest;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Sparepart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function index(Request $request): View
    {
        $branches = Branch::orderBy('code')->get();
        $categories = Category::orderBy('name')->get();
        $spareparts = Sparepart::with(['category', 'branches'])->orderBy('sku')->get();

        $editingSparepart = null;
        if ($request->filled('edit')) {
            $editingSparepart = Sparepart::find($request->integer('edit'));
        }

        return view('master-data.spareparts.index', compact(
            'branches',
            'categories',
            'spareparts',
            'editingSparepart'
        ));
    }

    public function store(StoreSparepartRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $sparepart = Sparepart::create([
            'sku' => strtoupper(trim($validated['sku'])),
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'unit' => trim($validated['unit']),
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'install_fee' => $validated['install_fee'],
            'description' => $validated['description'] ?? null,
        ]);

        $syncData = [];
        foreach (Branch::pluck('id') as $branchId) {
            $syncData[$branchId] = [
                'stock' => (int) ($validated['branch_stocks'][$branchId] ?? 0),
            ];
        }

        if (!empty($syncData)) {
            $sparepart->branches()->sync($syncData);
        }

        return redirect()
            ->route('master.spareparts.index')
            ->with('success', 'Sparepart dan stok cabang berhasil disimpan.');
    }

    public function update(UpdateSparepartRequest $request, Sparepart $sparepart): RedirectResponse
    {
        $validated = $request->validated();

        $sparepart->update([
            'sku' => strtoupper(trim($validated['sku'])),
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'unit' => trim($validated['unit']),
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'install_fee' => $validated['install_fee'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('master.spareparts.index')
            ->with('success', 'Data sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        $sparepart->branches()->detach();
        $sparepart->delete();

        return redirect()
            ->route('master.spareparts.index')
            ->with('success', 'Data sparepart berhasil dihapus.');
    }

    public function updateStock(AdjustSparepartStockRequest $request, Sparepart $sparepart): RedirectResponse
    {
        $validated = $request->validated();

        $branchId = (int) $validated['branch_id'];
        $qty = (int) $validated['quantity'];
        $existing = $sparepart->branches()->where('branch_id', $branchId)->first();
        $currentStock = $existing ? (int) $existing->pivot->stock : 0;

        $newStock = match ($validated['mode']) {
            'add' => $currentStock + $qty,
            'subtract' => max(0, $currentStock - $qty),
            'set' => $qty,
        };

        $sparepart->branches()->syncWithoutDetaching([
            $branchId => ['stock' => $newStock],
        ]);

        return redirect()
            ->route('master.spareparts.index')
            ->with('success', 'Stok cabang berhasil diperbarui.');
    }
}