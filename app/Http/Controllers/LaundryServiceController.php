<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaundryServiceRequest;
use App\Http\Requests\UpdateLaundryServiceRequest;
use App\Models\LaundryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LaundryServiceController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', LaundryService::class);

        $services = LaundryService::query()
            ->when(
                $request->filled('search'),
                fn ($query) => $query->where('name', 'like', '%'.$request->string('search')->toString().'%'),
            )
            ->withCount('transactions')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('services.index', [
            'services' => $services,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', LaundryService::class);

        return view('services.create');
    }

    public function store(StoreLaundryServiceRequest $request): RedirectResponse
    {
        LaundryService::query()->create($request->validated());

        return redirect()->route('services.index')
            ->with('status', 'Layanan dan tarif berhasil ditambahkan.');
    }

    public function show(LaundryService $service): View
    {
        Gate::authorize('viewAny', LaundryService::class);

        return view('services.show', ['service' => $service]);
    }

    public function edit(LaundryService $service): View
    {
        Gate::authorize('update', $service);

        return view('services.edit', ['service' => $service]);
    }

    public function update(UpdateLaundryServiceRequest $request, LaundryService $service): RedirectResponse
    {
        $service->update($request->validated());

        return redirect()->route('services.index')
            ->with('status', 'Layanan dan tarif berhasil diperbarui.');
    }

    public function destroy(LaundryService $service): RedirectResponse
    {
        Gate::authorize('delete', $service);

        $service->update(['is_active' => false]);

        return back()->with('status', 'Layanan berhasil dinonaktifkan.');
    }
}
