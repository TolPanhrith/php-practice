<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') === false || Schema::hasColumn('users', 'email') === false) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['pgsql', 'mysql'], true) && $this->indexExists($driver)) {
            return;
        }

        $duplicates = DB::table('users')
            ->selectRaw('LOWER(email) AS normalized, COUNT(*) AS total')
            ->groupByRaw('LOWER(email)')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('normalized');

        if ($duplicates->isNotEmpty()) {
            // Lowercasing or indexing now would violate users_email_unique and abort the
            // deploy, so leave the data alone and let the application-level checks handle
            // case-insensitive duplicates until these rows are merged by hand.
            Log::warning('Skipped users.email lowercasing: these addresses exist more than once '
                .'differing only by letter case, so the migration cannot run: '
                .$duplicates->implode(', '));

            return;
        }

        DB::table('users')->update([
            'email' => DB::raw('LOWER(email)'),
        ]);

        if ($driver === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS users_email_lower_unique ON users (LOWER(email))');
        } elseif ($driver === 'mysql') {
            DB::statement('CREATE UNIQUE INDEX users_email_lower_unique ON users (LOWER(email))');
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS users_email_lower_unique');
        } elseif ($driver === 'mysql') {
            DB::statement('DROP INDEX users_email_lower_unique ON users');
        }
    }

    private function indexExists(string $driver): bool
    {
        if ($driver === 'mysql') {
            return DB::selectOne(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() '
                .'AND table_name = ? AND index_name = ?',
                ['users', 'users_email_lower_unique']
            ) !== null;
        }

        return DB::selectOne(
            'SELECT 1 FROM pg_indexes WHERE schemaname = current_schema() '
            .'AND tablename = ? AND indexname = ?',
            ['users', 'users_email_lower_unique']
        ) !== null;
    }
};
