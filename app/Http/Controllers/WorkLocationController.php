<?php

namespace App\Http\Controllers;

use App\Data\WorkLocation\WorkLocationData;
use App\Models\WorkLocation;
use App\QueryFilters\DateRangeFilter;
use App\QueryFilters\MultiColumnSearchFilter;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;


class WorkLocationController extends BaseResourceController
{
    use AuthorizesRequests;

    protected string $modelClass = WorkLocation::class;
    protected array $allowedFilters = ['created_at', 'name', 'search', 'updated_at'];
    protected array $allowedSorts = ['created_at', 'id', 'name', 'updated_at'];
    protected array $allowedIncludes = [];
    protected array $defaultIncludes = [];
    protected array $defaultSorts = ['-created_at'];

    public function __construct()
    {
        $this->authorizeResource(WorkLocation::class, 'work_location');
    }

    protected function filters(): array
    {
        return [
            'name',
            MultiColumnSearchFilter::make(['name']),
            DateRangeFilter::make('created_at'),
            DateRangeFilter::make('updated_at'),
        ];
    }
    public function index(Request $request): Response|JsonResponse
    {
        $filteredData = [];

        $query = $this->buildIndexQuery($request);

        $items = $query
            ->paginate($request->input('per_page'))
            ->appends($request->query());

        $workLocations = WorkLocationData::collect($items);

        return $this->respond($request, 'work-location/index', [
            'workLocations' => $workLocations,
            'filters' => $request->only($this->allowedFilters),
            'filteredData' => $filteredData,
            'sort' => (string) $request->query('sort', $this->defaultSorts[0] ?? '-created_at'),
        ]);
    }
    public function create(): Response
    {
        return Inertia::render('work-location/create');
    }
    public function show(WorkLocation $workLocation): Response
    {
        return Inertia::render('work-location/show', [
            'record' => WorkLocationData::fromModel($workLocation)->toArray(),
        ]);
    }
    public function edit(WorkLocation $workLocation): Response
    {
        return Inertia::render('work-location/edit', [
            'record' => WorkLocationData::fromModel($workLocation)->toArray(),
        ]);
    }
    public function store(WorkLocationData $workLocationData): RedirectResponse
    {
        $workLocation = WorkLocation::create($workLocationData->toArray());
        return redirect()
            ->route('work-locations.index', $workLocation)
            ->with('flash.success', 'WorkLocation created.');
    }
    public function update(WorkLocationData $workLocationData, WorkLocation $workLocation): RedirectResponse
    {
        $workLocation->update($workLocationData->toArray());
        return redirect()
            ->route('work-locations.index', $workLocation)
            ->with('flash.success', 'WorkLocation updated.');
    }
    public function destroy(WorkLocation $workLocation): RedirectResponse
    {
        $workLocation->delete();
        return redirect()
            ->route('work-locations.index')
            ->with('flash.success', 'WorkLocation deleted.');
    }
    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('deleteAny', WorkLocation::class);

        $payload = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $deletedCount = WorkLocation::query()
            ->whereIn('id', $payload['ids'])
            ->delete();

        return response()->json([
            'message' => sprintf('Successfully deleted %d selected items.', $deletedCount),
            'deleted_count' => $deletedCount,
        ]);
    }

}
