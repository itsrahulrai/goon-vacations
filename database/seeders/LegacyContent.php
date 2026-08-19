<?php

namespace Database\Seeders;

/** Loads the content extracted from the original static PHP website. */
trait LegacyContent
{
    protected function legacy(): array
    {
        static $data;

        return $data ??= json_decode(
            file_get_contents(database_path('data/legacy-content.json')),
            true
        );
    }
}
