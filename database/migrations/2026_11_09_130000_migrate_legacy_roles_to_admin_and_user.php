
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Mengubah superadmin menjadi admin.
     * Menghapus akun role lama hanya jika tidak
     * memiliki keterkaitan dengan data surat.
     */
    public function up(): void
    {
        DB::transaction(function (): void {

            $legacyAdmins = DB::table('users')
                ->whereIn('role', [
                    'admin',
                    'kepala_desa'
                ])
                ->pluck('id');

            $superadminCount = DB::table('users')
                ->where('role', 'superadmin')
                ->count();

            if (
                $superadminCount === 0 &&
                $legacyAdmins->isNotEmpty()
            ) {
                throw new RuntimeException(
                    'Migrasi dibatalkan: akun superadmin lama tidak ditemukan, '
                    . 'tetapi akun admin/kepala_desa lama masih ada. '
                    . 'Periksa data akun sebelum melanjutkan.'
                );
            }

            if ($legacyAdmins->isNotEmpty()) {

                $hasOwnedRequests = DB::table('pengajuan_surats')
                    ->whereIn('user_id', $legacyAdmins)
                    ->exists();

                $hasEditedRequests = DB::table('pengajuan_surats')
                    ->whereIn('last_edited_by', $legacyAdmins)
                    ->exists();

                if (
                    $hasOwnedRequests ||
                    $hasEditedRequests
                ) {
                    throw new RuntimeException(
                        'Migrasi dibatalkan: akun admin/kepala_desa lama '
                        . 'masih memiliki pengajuan atau riwayat edit surat. '
                        . 'Akun tersebut tidak dihapus demi menjaga integritas data. '
                        . 'Catat ID akun dan selesaikan penanganan relasinya terlebih dahulu.'
                    );
                }

                DB::table('users')
                    ->whereIn('id', $legacyAdmins)
                    ->delete();
            }

            DB::table('users')
                ->where('role', 'superadmin')
                ->update([
                    'role' => 'admin',
                    'updated_at' => now()
                ]);

            $unexpectedRoles = DB::table('users')
                ->whereNotIn('role', [
                    'admin',
                    'user'
                ])
                ->count();

            if ($unexpectedRoles > 0) {
                throw new RuntimeException(
                    'Migrasi dibatalkan: masih terdapat role '
                    . 'selain admin dan user. '
                    . 'Periksa tabel users sebelum mencoba lagi.'
                );
            }
        });
    }

    /**
     * Rollback otomatis dinonaktifkan karena
     * akun lama dapat terhapus selama migrasi.
     */
    public function down(): void
    {
        throw new RuntimeException(
            'Migrasi role tidak dapat di-rollback otomatis. '
            . 'Pulihkan database dari backup jika diperlukan.'
        );
    }
};
