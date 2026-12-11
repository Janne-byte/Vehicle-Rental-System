<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Exceptions\ModelInUseException;
use App\Http\Controllers\Controller;
use App\Http\Requests\BranchRequest;
use App\Models\Branch;
use App\Services\BranchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BranchController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Branch::class);

        $search = $request->string('search')->trim()->value();

        $branches = Branch::query()
            ->withCount([
                'vehicles',
                'users as staff_count' => fn ($query) => $query->where('role', UserRole::Staff),
            ])
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%")))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/branches/Index', [
            'branches' => $branches,
            'filters' => ['search' => $search],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Branch::class);

        return Inertia::render('admin/branches/Form', ['branch' => null]);
    }

    public function store(BranchRequest $request): RedirectResponse
    {
        $branch = Branch::create($request->validated());

        $this->toast("Branch {$branch->name} created.");

        return to_route('admin.branches.index');
    }

    public function edit(Branch $branch): Response
    {
        Gate::authorize('update', $branch);

        return Inertia::render('admin/branches/Form', ['branch' => $branch]);
    }

    public function update(BranchRequest $request, Branch $branch): RedirectResponse
    {
        $branch->update($request->validated());

        $this->toast("Branch {$branch->name} updated.");

        return to_route('admin.branches.index');
    }

    public function destroy(Branch $branch, BranchService $branches): RedirectResponse
    {
        Gate::authorize('delete', $branch);

        try {
            $branches->delete($branch);
        } catch (ModelInUseException $e) {
            $this->toast($e->getMessage(), 'error');

            return back();
        }

        $this->toast("Branch {$branch->name} deleted.");

        return to_route('admin.branches.index');
    }
}
