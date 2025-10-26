<?php

namespace App\Http\Controllers;

use App\Data\Logbook\LogbookData;
use App\Models\Logbook;
use App\QueryFilters\DateRangeFilter;
use App\QueryFilters\MultiColumnSearchFilter;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;


class LogbookController extends BaseResourceController
{
    use AuthorizesRequests;

    protected string $modelClass = Logbook::class;
    protected array $allowedFilters = ['additional_notes', 'created_at', 'date', 'search', 'shift_id', 'technician_id', 'updated_at', 'work_location_id'];
    protected array $allowedSorts = ['additional_notes', 'created_at', 'date', 'id', 'shift_id', 'technician_id', 'updated_at', 'work_location_id'];
    protected array $allowedIncludes = ['shift', 'technician', 'work_location'];
    protected array $defaultIncludes = ['shift', 'technician', 'work_location'];
    protected array $defaultSorts = ['-created_at'];

    public function __construct()
    {
        $this->authorizeResource(Logbook::class, 'logbook');
    }

    protected function filters(): array
    {
        return [
            'additional_notes',
            'shift_id',
            'technician_id',
            'work_location_id',
            MultiColumnSearchFilter::make(['additional_notes']),
            DateRangeFilter::make('created_at'),
            DateRangeFilter::make('date'),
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

        $logbooks = LogbookData::collect($items);

        return $this->respond($request, 'logbook/index', [
            'logbooks' => $logbooks,
            'filters' => $request->only($this->allowedFilters),
            'filteredData' => $filteredData,
            'sort' => (string) $request->query('sort', $this->defaultSorts[0] ?? '-created_at'),
        ]);
    }
    public function create(): Response
    {
        return Inertia::render('logbook/create');
    }
    public function show(Logbook $logbook): Response
    {
        return Inertia::render('logbook/show', [
            'record' => LogbookData::fromModel($logbook)->toArray(),
        ]);
    }
    public function edit(Logbook $logbook): Response
    {
        return Inertia::render('logbook/edit', [
            'record' => LogbookData::fromModel($logbook)->toArray(),
        ]);
    }
    public function store(LogbookData $logbookData): RedirectResponse
    {
        $logbook = Logbook::create($logbookData->toArray());
        return redirect()
            ->route('logbooks.index', $logbook)
            ->with('flash.success', 'Logbook created.');
    }
    public function update(LogbookData $logbookData, Logbook $logbook): RedirectResponse
    {
        $logbook->update($logbookData->toArray());
        return redirect()
            ->route('logbooks.index', $logbook)
            ->with('flash.success', 'Logbook updated.');
    }
    public function destroy(Logbook $logbook): RedirectResponse
    {
        $logbook->delete();
        return redirect()
            ->route('logbooks.index')
            ->with('flash.success', 'Logbook deleted.');
    }
    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('deleteAny', Logbook::class);

        $payload = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $deletedCount = Logbook::query()
            ->whereIn('id', $payload['ids'])
            ->delete();

        return response()->json([
            'message' => sprintf('Successfully deleted %d selected items.', $deletedCount),
            'deleted_count' => $deletedCount,
        ]);
    }

}
