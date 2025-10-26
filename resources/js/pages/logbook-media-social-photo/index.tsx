import AppLayout from '@/layouts/app-layout';
import LogbookController from '@/actions/App/Http/Controllers/LogbookController';
import LogbookMediaSocialPhotoController from '@/actions/App/Http/Controllers/LogbookMediaSocialPhotoController';
import type { ColumnDef } from '@tanstack/react-table';
import type { ColumnFilterMeta } from '@/components/ui/data-table-types';
import type { DataTableFilters } from '@/components/ui/data-table-types';
import type { PaginationMeta } from '@/components/ui/data-table-types';
import { Button } from '@/components/ui/button';
import { DataTable } from '@/components/ui/data-table';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Head, Link, router } from '@inertiajs/react';
import { MoreHorizontal } from 'lucide-react';
import { confirm } from '@/lib/confirmation-utils';
import { useCallback, useMemo } from 'react';



export type LogbookMediaSocialPhotoRecord = App.Data.LogbookMediaSocialPhoto.LogbookMediaSocialPhotoData;

export type LogbookMediaSocialPhotoCollection = PaginationMeta & {
  data: App.Data.LogbookMediaSocialPhoto.LogbookMediaSocialPhotoData[];
};

interface LogbookMediaSocialPhotoIndexProps {
  logbookMediaSocialPhotos: LogbookMediaSocialPhotoCollection;
  filters?: DataTableFilters | null;
  sort?: string | null;
  filteredData?: Record<string, unknown> | null;
}

export default function LogbookMediaSocialPhotoIndex({ logbookMediaSocialPhotos, filters = null, sort = null, filteredData: initialFilteredData = null }: LogbookMediaSocialPhotoIndexProps) {
  const resolveDestroyUrl = useCallback((id: number) => LogbookMediaSocialPhotoController.destroy(id).url, []);
  const handleDelete = useCallback(
    (id: number) => {
      confirm.delete(
        'This action cannot be undone. Delete this logbook media social photo?',
        () => {
          router.delete(resolveDestroyUrl(id), {
            preserveScroll: true,
            preserveState: false,
          });
        }
      );
    },
    [resolveDestroyUrl]
  );

  const filteredData = initialFilteredData ?? undefined;
  const searchValue = typeof filters?.search === 'string' ? filters.search : '';
  const activeSort = typeof sort === 'string' ? sort : undefined;
  const columnFilters =
    filters?.columnFilters && typeof filters.columnFilters === 'object' && !Array.isArray(filters.columnFilters)
      ? (filters.columnFilters as Record<string, unknown>)
      : {};
  const columns = useMemo<(ColumnDef<LogbookMediaSocialPhotoRecord> & ColumnFilterMeta)[]>(() => [
    {
      id: 'id',
      accessorKey: 'id',
      header: 'ID',
      cell: ({ row }) => (
        <span className="text-sm font-medium text-foreground">{row.original.id}</span>
      ),
      enableSorting: true,
      enableFiltering: false,
    },
    {
      id: 'filepath',
      accessorKey: 'filepath',
      header: 'Filepath',
      cell: ({ getValue }) => {
        const value = getValue() as unknown;
        if (value === null || value === undefined) {
          return '—';
        }
        return String(value);
      },
      enableSorting: true,
      enableFiltering: true,
      filter: { type: 'text', placeholder: 'Filter by filepath...' },
    },
    {
      id: 'created_at',
      accessorKey: 'created_at',
      header: 'Created At',
      cell: ({ getValue }) => {
        const value = getValue() as unknown;
        if (value === null || value === undefined) {
          return '—';
        }
        return String(value);
      },
      enableSorting: true,
      enableFiltering: true,
      filter: { type: 'daterange', placeholder: 'Filter by created at...' },
    },
    {
      id: 'updated_at',
      accessorKey: 'updated_at',
      header: 'Updated At',
      cell: ({ getValue }) => {
        const value = getValue() as unknown;
        if (value === null || value === undefined) {
          return '—';
        }
        return String(value);
      },
      enableSorting: true,
      enableFiltering: true,
      filter: { type: 'daterange', placeholder: 'Filter by updated at...' },
    },
    {
      id: 'logbook_id',
      accessorKey: 'logbook_id',
      header: 'Logbook',
      enableSorting: false,
      enableFiltering: true,
      filterOnly: true,
      filter: {
        type: 'selector',
        placeholder: 'Filter by logbook...',
        searchPlaceholder: 'Search logbook...',
        fetchDataUrl: LogbookController.index().url,
        valueMapKey: 'logbookOptions',
        idField: 'id',
        labelField: 'name',
      },
    },
    {
      id: 'actions',
      header: 'Actions',
      cell: ({ row }) => (
        <div className="flex justify-end">
          <DropdownMenu>
            <DropdownMenuTrigger asChild>
              <Button variant="ghost" size="icon" className="h-8 w-8">
                <MoreHorizontal className="h-4 w-4" />
                <span className="sr-only">Open menu</span>
              </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" className="w-40">
              <DropdownMenuItem asChild>
                <Link href={LogbookMediaSocialPhotoController.show(row.original.id).url} className="flex items-center gap-2 text-sm">
                  View
                </Link>
              </DropdownMenuItem>
              <DropdownMenuItem asChild>
                <Link href={LogbookMediaSocialPhotoController.edit(row.original.id).url} className="flex items-center gap-2 text-sm">
                  Edit
                </Link>
              </DropdownMenuItem>
              <DropdownMenuItem
                onSelect={(event) => {
                  event.preventDefault();
                  handleDelete(row.original.id);
                }}
                className="flex items-center gap-2 text-sm text-destructive focus:text-destructive"
              >
                Delete
              </DropdownMenuItem>
            </DropdownMenuContent>
          </DropdownMenu>
        </div>
      ),
      enableSorting: false,
      enableFiltering: false,
    },
  ], [handleDelete]);

  return (
    <AppLayout>
      <Head title="Logbook Media Social Photos" />
      <div className="container mx-auto py-8">
        <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <div>
            <h1 className="text-3xl font-bold tracking-tight">Logbook Media Social Photos</h1>
            <p className="text-muted-foreground">Manage logbook media social photos in one place.</p>
          </div>
          <div className='flex flex-wrap items-center gap-2 md:flex-nowrap'>
            <Button asChild>
              <Link href={LogbookMediaSocialPhotoController.create().url}>
                New Logbook Media Social Photo
              </Link>
            </Button>
          </div>
        </div>
        <DataTable<LogbookMediaSocialPhotoRecord>
          title="Logbook Media Social Photos"
          data={logbookMediaSocialPhotos.data}
          columns={columns}
          pagination={logbookMediaSocialPhotos}
          filters={{
            search: searchValue,
            sort: activeSort,
            columnFilters,
          }}
          filteredData={filteredData}
          searchPlaceholder="Search logbook media social photos..."
          enableSearch
          enableColumnFilters
          enableMultiSort
          routeFunction={LogbookMediaSocialPhotoController.index}
          resetRoute={LogbookMediaSocialPhotoController.index().url}
          emptyMessage="No logbook media social photos found"
          emptyDescription="Try adjusting your filters or create a new logbook media social photo"
        />
      </div>
    </AppLayout>
  );
}
