<?php

namespace App\Http\Controllers;

use App\Data\LogbookMediaSocialPhoto\LogbookMediaSocialPhotoData;
use App\Models\LogbookMediaSocialPhoto;
use App\QueryFilters\DateRangeFilter;
use App\QueryFilters\MultiColumnSearchFilter;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;


class LogbookMediaSocialPhotoController extends BaseResourceController
{
    use AuthorizesRequests;

    protected string $modelClass = LogbookMediaSocialPhoto::class;
    protected array $allowedFilters = ['created_at', 'filepath', 'logbook_id', 'search', 'updated_at'];
    protected array $allowedSorts = ['created_at', 'filepath', 'id', 'logbook_id', 'updated_at'];
    protected array $allowedIncludes = ['logbook'];
    protected array $defaultIncludes = ['logbook'];
    protected array $defaultSorts = ['-created_at'];

    public function __construct()
    {
        $this->authorizeResource(LogbookMediaSocialPhoto::class, 'logbook_media_social_photo');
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

        $logbookMediaSocialPhotos = LogbookMediaSocialPhotoData::collect($items);

        return $this->respond($request, 'logbook-media-social-photo/index', [
            'logbookMediaSocialPhotos' => $logbookMediaSocialPhotos,
            'filters' => $request->only($this->allowedFilters),
            'filteredData' => $filteredData,
            'sort' => (string) $request->query('sort', $this->defaultSorts[0] ?? '-created_at'),
        ]);
    }
    public function create(): Response
    {
        return Inertia::render('logbook-media-social-photo/create');
    }
    public function show(LogbookMediaSocialPhoto $logbookMediaSocialPhoto): Response
    {
        return Inertia::render('logbook-media-social-photo/show', [
            'record' => LogbookMediaSocialPhotoData::fromModel($logbookMediaSocialPhoto)->toArray(),
        ]);
    }
    public function edit(LogbookMediaSocialPhoto $logbookMediaSocialPhoto): Response
    {
        return Inertia::render('logbook-media-social-photo/edit', [
            'record' => LogbookMediaSocialPhotoData::fromModel($logbookMediaSocialPhoto)->toArray(),
        ]);
    }
    public function store(LogbookMediaSocialPhotoData $logbookMediaSocialPhotoData): RedirectResponse
    {
        $logbookMediaSocialPhoto = LogbookMediaSocialPhoto::create($logbookMediaSocialPhotoData->toArray());
        return redirect()
            ->route('logbook-media-social-photos.index', $logbookMediaSocialPhoto)
            ->with('flash.success', 'LogbookMediaSocialPhoto created.');
    }
    public function update(LogbookMediaSocialPhotoData $logbookMediaSocialPhotoData, LogbookMediaSocialPhoto $logbookMediaSocialPhoto): RedirectResponse
    {
        $logbookMediaSocialPhoto->update($logbookMediaSocialPhotoData->toArray());
        return redirect()
            ->route('logbook-media-social-photos.index', $logbookMediaSocialPhoto)
            ->with('flash.success', 'LogbookMediaSocialPhoto updated.');
    }
    public function destroy(LogbookMediaSocialPhoto $logbookMediaSocialPhoto): RedirectResponse
    {
        $logbookMediaSocialPhoto->delete();
        return redirect()
            ->route('logbook-media-social-photos.index')
            ->with('flash.success', 'LogbookMediaSocialPhoto deleted.');
    }
    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('deleteAny', LogbookMediaSocialPhoto::class);

        $payload = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $deletedCount = LogbookMediaSocialPhoto::query()
            ->whereIn('id', $payload['ids'])
            ->delete();

        return response()->json([
            'message' => sprintf('Successfully deleted %d selected items.', $deletedCount),
            'deleted_count' => $deletedCount,
        ]);
    }

}
