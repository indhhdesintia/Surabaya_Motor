<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreBranchRequest;
use App\Http\Requests\MasterData\UpdateBranchRequest;
use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(Request $request): View
    {
        $branches = Branch::orderBy('code')->get();
        $editingBranch = null;

        if ($request->filled('edit')) {
            $editingBranch = Branch::find($request->integer('edit'));
        }

        return view('master-data.branches.index', compact('branches', 'editingBranch'));
    }

    public function store(StoreBranchRequest $request): RedirectResponse
    {
        Branch::create($request->validated());

        return redirect()
            ->route('master.branches.index')
            ->with('success', 'Data cabang berhasil ditambahkan.');
    }

    public function update(UpdateBranchRequest $request, Branch $branch): RedirectResponse
    {
        $branch->update($request->validated());

        return redirect()
            ->route('master.branches.index')
            ->with('success', 'Data cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        $branch->delete();

        return redirect()
            ->route('master.branches.index')
            ->with('success', 'Data cabang berhasil dihapus.');
    }
}