<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Generate a unique slug for the given Eloquent model table.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function generate(string $modelClass, string $source, ?int $ignoreId = null, int $maxLength = 220): string
    {
        $baseSlug = Str::slug($source);

        if ($baseSlug === '') {
            $baseSlug = 'item';
        }

        $baseSlug = Str::limit($baseSlug, $maxLength, '');
        $slug = $baseSlug;
        $counter = 2;

        while (static::exists($modelClass, $slug, $ignoreId)) {
            $suffix = '-'.$counter;
            $slug = Str::limit($baseSlug, $maxLength - strlen($suffix), '').$suffix;
            $counter++;
        }

        return $slug;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    protected static function exists(string $modelClass, string $slug, ?int $ignoreId = null): bool
    {
        return $modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }
}
