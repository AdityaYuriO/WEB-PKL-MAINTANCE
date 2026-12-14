<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan nilai enum 'administrator' pada kolom users.role secara aman
     * tanpa mengubah struktur atau menghapus role lain yang sudah ada.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        $column = $this->fetchRoleColumnMeta();
        if (! $column) {
            return;
        }

        $columnType = (string) ($column->COLUMN_TYPE ?? '');
        if (! str_starts_with(strtolower($columnType), 'enum(')) {
            return;
        }

        $values = $this->extractEnumValues($columnType);
        if (in_array('administrator', $values, true)) {
            return;
        }

        $values[] = 'administrator';
        $this->alterRoleEnum($values, $column);
    }

    /**
     * Menghapus nilai enum 'administrator' jika belum dipakai oleh baris pengguna mana pun.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        $column = $this->fetchRoleColumnMeta();
        if (! $column) {
            return;
        }

        $columnType = (string) ($column->COLUMN_TYPE ?? '');
        if (! str_starts_with(strtolower($columnType), 'enum(')) {
            return;
        }

        $values = $this->extractEnumValues($columnType);
        if (! in_array('administrator', $values, true)) {
            return;
        }

        if (DB::table('users')->where('role', 'administrator')->exists()) {
            return;
        }

        $remaining = array_values(array_filter(
            $values,
            static fn (string $value): bool => $value !== 'administrator'
        ));

        if ($remaining === []) {
            return;
        }

        $this->alterRoleEnum($remaining, $column);
    }

    private function fetchRoleColumnMeta(): ?object
    {
        $database = DB::getDatabaseName();

        return DB::selectOne(
            'SELECT COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?
             LIMIT 1',
            [$database, 'users', 'role']
        );
    }

    /**
     * @return array<int, string>
     */
    private function extractEnumValues(string $columnType): array
    {
        preg_match_all("/'((?:[^'\\\\]|\\\\.|'')*)'/", $columnType, $matches);

        return array_map(
            static fn (string $raw): string => str_replace(["\\'", "''", '\\\\'], ["'", "'", '\\'], $raw),
            $matches[1] ?? []
        );
    }

    /**
     * @param  array<int, string>  $values
     */
    private function alterRoleEnum(array $values, object $column): void
    {
        $pdo = DB::getPdo();
        $quotedValues = implode(',', array_map(
            static fn (string $val): string => $pdo->quote($val),
            $values
        ));

        $nullable = strtoupper((string) ($column->IS_NULLABLE ?? 'NO')) === 'YES' ? 'NULL' : 'NOT NULL';
        $defaultSql = '';

        if ($column->COLUMN_DEFAULT !== null) {
            $rawDefault = (string) $column->COLUMN_DEFAULT;
            $unquotedDefault = $rawDefault;
            if (preg_match("/^'(.*)'$/s", $rawDefault, $m) === 1) {
                $unquotedDefault = str_replace(["\\'", "''", '\\\\'], ["'", "'", '\\'], $m[1]);
            }

            if (in_array($unquotedDefault, $values, true)) {
                $defaultSql = ' DEFAULT ' . $pdo->quote($unquotedDefault);
            }
        }

        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM({$quotedValues}) {$nullable}{$defaultSql}");
    }
};
