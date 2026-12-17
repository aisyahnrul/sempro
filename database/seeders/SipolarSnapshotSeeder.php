<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SipolarSnapshotSeeder extends Seeder
{
    public function run(): void
    {
        $path = 'sipolar-seed-data.json';

        if (!Storage::disk('local')->exists($path)) {
            throw new RuntimeException(
                'Snapshot SIPOLAR tidak ditemukan.'
            );
        }

        $snapshot = json_decode(
            Storage::disk('local')->get($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (
            ($snapshot['metadata']['database'] ?? null) !== 'ini_test2'
            || !isset($snapshot['tables'])
        ) {
            throw new RuntimeException(
                'Snapshot tidak valid atau bukan berasal dari database SIPOLAR.'
            );
        }

        $primaryKeys = [
            'prodi' => ['id_prodi'],
            'users' => ['id_user'],
            'dosen' => ['id_dosen'],
            'mahasiswa' => ['id_mhs'],
            'bimbingan' => ['id_bimbingan'],
            'proposal' => ['id_prop'],
            'proposal_ver' => ['id_ver'],
            'review' => ['id_review'],
            'status_histori' => ['id_histori'],
            'jadwal' => ['id_jadwal'],
            'riwayat_bimbingan' => ['id_riwayat'],
            'pengajuan_ganti_bimbingan' => ['id_pengajuan'],
        ];

        // Roles, permissions, dan pivot permission
        // dikelola oleh SipolarRoleSeeder.
        $order = [
            'prodi',
            'users',
            'dosen',
            'mahasiswa',
            'bimbingan',
            'proposal',
            'proposal_ver',
            'review',
            'status_histori',
            'jadwal',
            'riwayat_bimbingan',
            'pengajuan_ganti_bimbingan',
        ];

        DB::transaction(function () use (
            $snapshot,
            $primaryKeys,
            $order
        ) {
            $userIds = collect($snapshot['tables']['users'] ?? [])
                ->pluck('id_user')
                ->map(fn ($id) => (string) $id)
                ->all();

            $inserted = 0;
            $skipped = 0;

            foreach ($order as $table) {
                $rows = $snapshot['tables'][$table] ?? [];

                if (!Schema::hasTable($table)) {
                    throw new RuntimeException(
                        "Tabel {$table} tidak ditemukan."
                    );
                }

                $columns = Schema::getColumnListing($table);
                $keys = $primaryKeys[$table];

                foreach ($rows as $row) {
                    $row = (array) $row;

                    $unknown = array_diff(
                        array_keys($row),
                        $columns
                    );

                    if ($unknown) {
                        throw new RuntimeException(
                            "Kolom tidak cocok pada tabel {$table}: "
                            . implode(', ', $unknown)
                        );
                    }

                    foreach ($keys as $key) {
                        if (!array_key_exists($key, $row)) {
                            throw new RuntimeException(
                                "Primary key {$key} tidak ditemukan."
                            );
                        }
                    }

                    $existing = DB::table($table)
                        ->where(function ($query) use ($keys, $row) {
                            foreach ($keys as $key) {
                                $query->where($key, $row[$key]);
                            }
                        })
                        ->first();

                    if ($existing) {
                        $existing = (array) $existing;

                        foreach ($row as $column => $value) {
                            if (in_array($column, [
                                'created_at',
                                'updated_at',
                            ], true)) {
                                continue;
                            }

                            $current = $existing[$column] ?? null;

                            if (
                                $current === null
                                    ? $value !== null
                                    : ($value === null
                                        || (string) $current !== (string) $value)
                            ) {
                                throw new RuntimeException(
                                    "Konflik data pada {$table}, ID "
                                    . implode(', ', $keys)
                                    . '. Import dibatalkan.'
                                );
                            }
                        }

                        $skipped++;
                        continue;
                    }

                    DB::table($table)->insert($row);
                    $inserted++;
                }
            }

            // Pastikan seluruh akun tersedia sebelum
            // mengimpor relasi role.
            $roleRows = $snapshot['tables']['model_has_roles'] ?? [];

            $sourceRoles = collect($snapshot['tables']['roles'] ?? [])
                ->keyBy('id');

            $roleNames = DB::table('roles')
                ->where('guard_name', 'web')
                ->pluck('id', 'name');

            
foreach ($roleRows as $row) {
    $row = (array) $row;

    if (
        ($row['model_type'] ?? null) !== 'App\Models\User'
        || !in_array(
            (string) ($row['model_id'] ?? ''),
            $userIds,
            true
        )
    ) {
        continue;
    }

    $sourceRole = $sourceRoles->get($row['role_id']);

    if (!$sourceRole) {
        throw new RuntimeException(
            'Role sumber tidak ditemukan dalam snapshot.'
        );
    }

    $roleName = $sourceRole['name'];

    if (!isset($roleNames[$roleName])) {
        throw new RuntimeException(
            "Role {$roleName} tidak tersedia di production."
        );
    }

    $targetRoleId = $roleNames[$roleName];

    $existing = DB::table('model_has_roles')
        ->where('role_id', $targetRoleId)
        ->where('model_id', $row['model_id'])
        ->where('model_type', $row['model_type'])
        ->exists();

    if (!$existing) {
        DB::table('model_has_roles')->insert([
            'role_id' => $targetRoleId,
            'model_id' => $row['model_id'],
            'model_type' => $row['model_type'],
        ]);

        $inserted++;
    } else {
        $skipped++;
    }
}


            $this->command->info(
                "Snapshot selesai. Data baru: {$inserted}, "
                . "data dilewati: {$skipped}."
            );
        });

        $this->command->warn(
            'Notifikasi tidak diimpor.'
        );
    }
}
