<?php

namespace App\Data\Shift;

use App\Models\Shift;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ShiftData extends Data
{
    public function __construct(
        public int|Optional $id,
        public ?string $name,
        public ?string $start_time,
        public ?string $end_time,
        public ?string $created_at,
        public ?string $updated_at,
    ) {}


    public static function fromModel(Shift $model): self
    {
        return new self(
            id: $model->getKey(),
            name: $model->name,
            start_time: $model->start_time?->toIso8601String(),
            end_time: $model->end_time?->toIso8601String(),
            created_at: $model->created_at?->toIso8601String(),
            updated_at: $model->updated_at?->toIso8601String(),
        );
    }
}
