<?php

namespace App\Http\Controllers;

use App\Data\LogbookDigitalPhoto\LogbookDigitalPhotoData;
use App\Models\LogbookDigitalPhoto;
use App\QueryFilters\DateRangeFilter;
use App\QueryFilters\MultiColumnSearchFilter;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;


class LogbookDigitalPhotoController extends BaseResourceController
{
    use AuthorizesRequests;

    protected string $modelClass = LogbookDigitalPhoto::class;
    protected array $allowedFilters = ['created_at', 'filepath', 'logbook_id', 'search', 'updated_at'];
    protected array $allowedSorts = ['created_at', 'filepath', 'id', 'logbook_id', 'updated_at'];
    protected array $allowedIncludes = ['logbook'];
    protected array $defaultIncludes = ['logbook'];
    protected array $defaultSorts = ['-created_at'];

    public function __construct()
    {
        $this->authorizeResource(LogbookDigitalPhoto::class, 'logbook_digital_photo');
    }

    protected function filters(): array
    {
        return [
            'filepath',
            'logbook_id',
            MultiColumnSearchFilter::make(['filepath']),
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

        $logbookDigitalPhotos = LogbookDigitalPhotoData::collect($items);

        return $this->respond($request, 'logbook-digital-photo/index', [
            'logbookDigitalPhotos' => $logbookDigitalPhotos,
            'filters' => $request->only($this->allowedFilters),
            'filteredData' => $filteredData,
            'sort' => (string) $request->query('sort', $this->defaultSorts[0] ?? '-created_at'),
        ]);
    }
    public function create(): Response
    {
        return Inertia::render('logbook-digital-photo/create');
    }
    public function show(LogbookDigitalPhoto $logbookDigitalPhoto): Response
    {
        return Inertia::render('logbook-digital-photo/show', [
            'record' => LogbookDigitalPhotoData::fromModel($logbookDigitalPhoto)->toArray(),
        ]);
    }
    public function edit(LogbookDigitalPhoto $logbookDigitalPhoto): Response
    {
        return Inertia::render('logbook-digital-photo/edit', [
            'record' => LogbookDigitalPhotoData::fromModel($logbookDigitalPhoto)->toArray(),
        ]);
    }
    public function store(LogbookDigitalPhotoData $logbookDigitalPhotoData): RedirectResponse
    {
        $logbookDigitalPhoto = LogbookDigitalPhoto::create($logbookDigitalPhotoData->toArray());
        return redirect()
            ->route('logbook-digital-photos.index', $logbookDigitalPhoto)
            ->with('flash.success', 'LogbookDigitalPhoto created.');
    }
    public function update(LogbookDigitalPhotoData $logbookDigitalPhotoData, LogbookDigitalPhoto $logbookDigitalPhoto): RedirectResponse
    {
        $logbookDigitalPhoto->update($logbookDigitalPhotoData->toArray());
        return redirect()
            ->route('logbook-digital-photos.index', $logbookDigitalPhoto)
            ->with('flash.success', 'LogbookDigitalPhoto updated.');
    }
    public function destroy(LogbookDigitalPhoto $logbookDigitalPhoto): RedirectResponse
    {
        $logbookDigitalPhoto->delete();
        return redirect()
            ->route('logbook-digital-photos.index')
            ->with('flash.success', 'LogbookDigitalPhoto deleted.');
    }
    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('deleteAny', LogbookDigitalPhoto::class);

        $payload = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $deletedCount = LogbookDigitalPhoto::query()
            ->whereIn('id', $payload['ids'])
            ->delete();

        return response()->json([
            'message' => sprintf('Successfully deleted %d selected items.', $deletedCount),
            'deleted_count' => $deletedCount,
        ]);
    }

}
