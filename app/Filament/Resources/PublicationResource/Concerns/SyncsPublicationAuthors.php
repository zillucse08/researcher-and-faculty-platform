<?php

namespace App\Filament\Resources\PublicationResource\Concerns;

use App\Models\Publication;

trait SyncsPublicationAuthors
{
    /**
     * The Authors repeater is deliberately a plain array field, not a
     * ->relationship() repeater: Filament's relationship-repeater treats
     * non-pivot fields as attributes to create/update on the related
     * model itself, which doesn't fit "pick an existing Author by id and
     * attach with pivot metadata". We sync the pivot manually instead.
     *
     * @param  array<int, array{author_id?: mixed, author_role?: ?string, is_corresponding?: mixed}>  $items
     */
    protected function syncAuthorsFromRepeaterState(Publication $publication, array $items): void
    {
        $sync = [];

        foreach (array_values($items) as $index => $item) {
            if (blank($item['author_id'] ?? null)) {
                continue;
            }

            $sync[$item['author_id']] = [
                'author_order' => $index + 1,
                'author_role' => $item['author_role'] ?? null,
                'is_corresponding' => (bool) ($item['is_corresponding'] ?? false),
            ];
        }

        $publication->authors()->sync($sync);
    }
}
