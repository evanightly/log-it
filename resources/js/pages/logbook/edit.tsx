import AppLayout from '@/layouts/app-layout';
import GenericDataSelector from '@/components/generic-data-selector';
import InputError from '@/components/input-error';
import LogbookController from '@/actions/App/Http/Controllers/LogbookController';
import ShiftController from '@/actions/App/Http/Controllers/ShiftController';
import UserController from '@/actions/App/Http/Controllers/UserController';
import WorkLocationController from '@/actions/App/Http/Controllers/WorkLocationController';
import axios from 'axios';
import type { PaginationMeta } from '@/components/ui/data-table-types';
import { Button } from '@/components/ui/button';
import { Form, Head } from '@inertiajs/react';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { LoaderCircle } from 'lucide-react';
import { Textarea } from '@/components/ui/textarea';
import { useState } from 'react';



export type LogbookRecord = App.Data.Logbook.LogbookData;

export type LogbookCollection = PaginationMeta & {
  data: App.Data.Logbook.LogbookData[];
};

interface LogbookEditProps {
  record: LogbookRecord;
}

export default function LogbookEdit({ record }: LogbookEditProps) {
  const normalizeFieldValue = (value: unknown): string => {
    if (value === null || value === undefined) {
      return '';
    }

    if (typeof value === 'object') {
      try {
        return JSON.stringify(value, null, 2);
      } catch (_error) {
        return '';
      }
    }

    return String(value);
  };

  const normalizeSelectorItems = (payload: unknown): Array<Record<string, unknown>> => {
    if (Array.isArray(payload)) {
      return payload as Array<Record<string, unknown>>;
    }

    if (payload && typeof payload === 'object') {
      const record = payload as Record<string, unknown>;
      const candidateKeys = ['data', 'records', 'items', 'results'];

      for (const key of candidateKeys) {
        const value = record[key];

        if (Array.isArray(value)) {
          return value as Array<Record<string, unknown>>;
        }

        if (
          value &&
          typeof value === 'object' &&
          Array.isArray((value as Record<string, unknown>).data)
        ) {
          return (value as Record<string, unknown>).data as Array<Record<string, unknown>>;
        }
      }

      for (const value of Object.values(record)) {
        if (Array.isArray(value)) {
          return value as Array<Record<string, unknown>>;
        }

        if (
          value &&
          typeof value === 'object' &&
          Array.isArray((value as Record<string, unknown>).data)
        ) {
          return (value as Record<string, unknown>).data as Array<Record<string, unknown>>;
        }
      }
    }

    return [];
  };

  const mapTechnicianSelectorResponse = (response: unknown): Array<Record<string, unknown>> => {
    if (response && typeof response === 'object' && 'data' in (response as Record<string, unknown>)) {
      const data = (response as Record<string, unknown>).data;
      const normalized = normalizeSelectorItems(data);

      if (normalized.length > 0) {
        return normalized;
      }
    }

    const fallback = normalizeSelectorItems(response);

    if (fallback.length > 0) {
      return fallback;
    }

    return [];
  };

  const mapWorkLocationSelectorResponse = (response: unknown): Array<Record<string, unknown>> => {
    if (response && typeof response === 'object' && 'data' in (response as Record<string, unknown>)) {
      const data = (response as Record<string, unknown>).data;
      const normalized = normalizeSelectorItems(data);

      if (normalized.length > 0) {
        return normalized;
      }
    }

    const fallback = normalizeSelectorItems(response);

    if (fallback.length > 0) {
      return fallback;
    }

    return [];
  };

  const mapShiftSelectorResponse = (response: unknown): Array<Record<string, unknown>> => {
    if (response && typeof response === 'object' && 'data' in (response as Record<string, unknown>)) {
      const data = (response as Record<string, unknown>).data;
      const normalized = normalizeSelectorItems(data);

      if (normalized.length > 0) {
        return normalized;
      }
    }

    const fallback = normalizeSelectorItems(response);

    if (fallback.length > 0) {
      return fallback;
    }

    return [];
  };

  const fetchUserOptions = async ({ search }: { search?: string }) => {
    const params: Record<string, unknown> = {};

    if (search && search.trim().length > 0) {
      params['filter[search]'] = search.trim();
    }

    const response = await axios.get(UserController.index().url, { params });

    return response;
  };

  const fetchWorkLocationOptions = async ({ search }: { search?: string }) => {
    const params: Record<string, unknown> = {};

    if (search && search.trim().length > 0) {
      params['filter[search]'] = search.trim();
    }

    const response = await axios.get(WorkLocationController.index().url, { params });

    return response;
  };

  const fetchShiftOptions = async ({ search }: { search?: string }) => {
    const params: Record<string, unknown> = {};

    if (search && search.trim().length > 0) {
      params['filter[search]'] = search.trim();
    }

    const response = await axios.get(ShiftController.index().url, { params });

    return response;
  };

  const [technicianId, setTechnicianId] = useState<number | string | null>(() => {
    const direct = record?.technician_id;

    if (typeof direct === 'number' || typeof direct === 'string') {
      return direct;
    }

    const related = record?.technician;

    if (related && typeof related === 'object' && 'id' in related) {
      return (related as { id?: number | string }).id ?? null;
    }

    return null;
  });
  const [workLocationId, setWorkLocationId] = useState<number | string | null>(() => {
    const direct = record?.work_location_id;

    if (typeof direct === 'number' || typeof direct === 'string') {
      return direct;
    }

    const related = record?.work_location;

    if (related && typeof related === 'object' && 'id' in related) {
      return (related as { id?: number | string }).id ?? null;
    }

    return null;
  });
  const [shiftId, setShiftId] = useState<number | string | null>(() => {
    const direct = record?.shift_id;

    if (typeof direct === 'number' || typeof direct === 'string') {
      return direct;
    }

    const related = record?.shift;

    if (related && typeof related === 'object' && 'id' in related) {
      return (related as { id?: number | string }).id ?? null;
    }

    return null;
  });

  return (
    <AppLayout>
      <Head title="Edit Logbook" />
      <Form {...LogbookController.update.form(record.id)}
        transform={(data) => ({ ...data, technician_id: (() => {
    if (technicianId === null) {
      return null;
    }

    if (typeof technicianId === 'number') {
      return technicianId;
    }

    const numeric = Number.parseInt(String(technicianId), 10);
    return Number.isNaN(numeric) ? null : numeric;
  })(),
        work_location_id: (() => {
    if (workLocationId === null) {
      return null;
    }

    if (typeof workLocationId === 'number') {
      return workLocationId;
    }

    const numeric = Number.parseInt(String(workLocationId), 10);
    return Number.isNaN(numeric) ? null : numeric;
  })(),
        shift_id: (() => {
    if (shiftId === null) {
      return null;
    }

    if (typeof shiftId === 'number') {
      return shiftId;
    }

    const numeric = Number.parseInt(String(shiftId), 10);
    return Number.isNaN(numeric) ? null : numeric;
  })() })}
        options={{ preserveScroll: true }}
        className="p-8"
      >
        {({ errors, processing }) => (
          <div className="space-y-6 rounded-xl border bg-card p-8 shadow-sm">
            <div className="space-y-2">
              <h1 className="text-2xl font-semibold tracking-tight">Edit Logbook</h1>
              <p className="text-sm text-muted-foreground">
                Provide the necessary information below and submit when you're ready.
              </p>
            </div>
            <div className="grid gap-6">
              <div className="grid gap-2">
                <Label htmlFor="date">Date</Label>
                <Input
                  id="date"
                  name="date"
                  type="date"
                  required
                  defaultValue={normalizeFieldValue(record.date)}
                />
                <InputError message={errors.date} />
              </div>

              <div className="grid gap-2">
                <Label htmlFor="additional_notes">Additional Notes</Label>
                <Textarea
                  id="additional_notes"
                  name="additional_notes"
                  rows={4}
                  defaultValue={normalizeFieldValue(record.additional_notes) as string}
                />
                <InputError message={errors.additional_notes} />
              </div>

              <div className="grid gap-2">
                <Label htmlFor="technician_id">Technician</Label>
                <GenericDataSelector<Record<string, unknown>>
                  id="technician-selector"
                  placeholder={`Select Technician`}
                  fetchData={fetchUserOptions}
                  dataMapper={mapTechnicianSelectorResponse}
                  selectedDataId={technicianId}
                  setSelectedData={(value) => setTechnicianId(value)}
                  renderItem={(item) => String((item as any).name ?? (item as any).title ?? (item as any).email ?? (item as any).id)}
                />
                <InputError message={errors.technician_id} />
              </div>

              <div className="grid gap-2">
                <Label htmlFor="work_location_id">Work Location</Label>
                <GenericDataSelector<Record<string, unknown>>
                  id="work_location-selector"
                  placeholder={`Select Work Location`}
                  fetchData={fetchWorkLocationOptions}
                  dataMapper={mapWorkLocationSelectorResponse}
                  selectedDataId={workLocationId}
                  setSelectedData={(value) => setWorkLocationId(value)}
                  renderItem={(item) => String((item as any).name ?? (item as any).title ?? (item as any).email ?? (item as any).id)}
                />
                <InputError message={errors.work_location_id} />
              </div>

              <div className="grid gap-2">
                <Label htmlFor="shift_id">Shift</Label>
                <GenericDataSelector<Record<string, unknown>>
                  id="shift-selector"
                  placeholder={`Select Shift`}
                  fetchData={fetchShiftOptions}
                  dataMapper={mapShiftSelectorResponse}
                  selectedDataId={shiftId}
                  setSelectedData={(value) => setShiftId(value)}
                  nullable
                  renderItem={(item) => String((item as any).name ?? (item as any).title ?? (item as any).email ?? (item as any).id)}
                />
                <InputError message={errors.shift_id} />
              </div>
            </div>
            <Button type="submit" disabled={processing} className="w-full sm:w-auto">
              {processing && <LoaderCircle className="mr-2 h-4 w-4 animate-spin" />}
              {processing ? 'Saving…' : 'Save changes'}
            </Button>
          </div>
        )}
      </Form>
    </AppLayout>
  );
}
