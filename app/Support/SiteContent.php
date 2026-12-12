<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SiteContent
{
    private const CONTENT_FILE = 'site-content/content.json';

    public function sections(): array
    {
        $content = require resource_path('views/Admin/Login/Content.blade.php');

        return $content['sections'];
    }

    public function value(string $key, mixed $fallback = null): mixed
    {
        [$section, $field] = array_pad(explode('.', $key, 2), 2, null);
        $definition = $section && $field
            ? Arr::get($this->sections(), "$section.fields.$field")
            : null;
        $default = $definition['default'] ?? $fallback ?? '';

        return Arr::get($this->saved(), $key, $default);
    }

    public function image(string $key): string
    {
        $saved = Arr::get($this->saved(), $key);

        if (is_string($saved) && $saved !== '') {
            return Storage::disk('public')->url($saved);
        }

        $default = $this->value($key, '');

        return is_string($default) && $default !== '' ? asset($default) : '';
    }

    public function update(array $submitted, array $files, array $removals): bool
    {
        $original = $this->saved();
        $updated = $original;
        $filesToDelete = [];

        foreach ($this->sections() as $sectionKey => $section) {
            foreach ($section['fields'] as $fieldKey => $definition) {
                $key = "$sectionKey.$fieldKey";

                if ($definition['type'] === 'image') {
                    $file = $files[$sectionKey][$fieldKey] ?? null;
                    $oldPath = Arr::get($updated, $key);

                    if ($file) {
                        $newPath = $file->store('site-content', 'public');

                        if ($newPath === false) {
                            throw new RuntimeException("Unable to store uploaded image for [$key].");
                        }

                        Arr::set($updated, $key, $newPath);

                        if (is_string($oldPath) && str_starts_with($oldPath, 'site-content/')) {
                            $filesToDelete[] = $oldPath;
                        }
                    } elseif (($removals[$sectionKey][$fieldKey] ?? false) && is_string($oldPath)) {
                        Arr::forget($updated, $key);

                        if (str_starts_with($oldPath, 'site-content/')) {
                            $filesToDelete[] = $oldPath;
                        }
                    }

                    continue;
                }

                if (! array_key_exists($sectionKey, $submitted)
                    || ! array_key_exists($fieldKey, $submitted[$sectionKey])) {
                    continue;
                }

                $value = (string) ($submitted[$sectionKey][$fieldKey] ?? '');
                $current = (string) Arr::get($updated, $key, $definition['default'] ?? '');

                if ($value === $current) {
                    continue;
                }

                if ($value === (string) ($definition['default'] ?? '')) {
                    Arr::forget($updated, $key);
                } else {
                    Arr::set($updated, $key, $value);
                }
            }
        }

        foreach ($updated as $sectionKey => $values) {
            if ($values === []) {
                unset($updated[$sectionKey]);
            }
        }

        if ($updated === $original) {
            return false;
        }

        $encoded = json_encode(
            $updated,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        );

        if (! Storage::disk('local')->put(self::CONTENT_FILE, $encoded)) {
            throw new RuntimeException('Unable to save site content.');
        }

        foreach (array_unique($filesToDelete) as $path) {
            $disk = Storage::disk('public');

            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException("Unable to delete replaced image [$path].");
            }
        }

        return true;
    }

    private function saved(): array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::CONTENT_FILE)) {
            return [];
        }

        $saved = json_decode($disk->get(self::CONTENT_FILE), true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($saved)) {
            throw new RuntimeException('Saved site content must be a JSON object.');
        }

        return $saved;
    }
}
