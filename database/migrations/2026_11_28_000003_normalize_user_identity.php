<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->normalizeColumn('username');
        $this->normalizeColumn('email');

        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS users_username_nocase_unique ON users (lower(username))');
        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS users_email_nocase_unique ON users (lower(email))');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_username_nocase_unique');
        DB::statement('DROP INDEX IF EXISTS users_email_nocase_unique');
    }

    private function normalizeColumn(string $column): void
    {
        $seen = [];

        foreach (DB::table('users')->select('id', $column)->orderBy('id')->get() as $user) {
            $normalized = strtolower(trim((string) $user->{$column}));

            if (isset($seen[$normalized])) {
                throw new \RuntimeException(
                    "Cannot normalize {$column}: multiple existing users would become '{$normalized}'."
                );
            }

            $seen[$normalized] = $user->id;

            if ($user->{$column} !== $normalized) {
                DB::table('users')->where('id', $user->id)->update([$column => $normalized]);
            }
        }
    }
};
