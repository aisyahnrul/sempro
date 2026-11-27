<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\RiwayatJabatan;

class SipolarRoleSeeder extends Seeder {
    public function run(): void {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permissions = [
            'users.manage', 'bimbingan.record', 'bimbingan.view.all',
            'pergantian.monitor','pergantian.decide','pergantian.request',
            'proposal.submit','proposal.review','proposal.approve',
            'jadwal.manage','monitoring.view','jabatan.manage',
        ];
        foreach ($permissions as $name) { Permission::firstOrCreate(['name'=>$name,'guard_name'=>'web']); }
        $map = [
            'admin'=>['users.manage','bimbingan.record','bimbingan.view.all','pergantian.monitor','jadwal.manage','monitoring.view'],
            'kaprodi'=>['bimbingan.view.all','pergantian.monitor','pergantian.decide','monitoring.view'],
            'dosen'=>['proposal.review','proposal.approve'],
            'mahasiswa'=>['pergantian.request','proposal.submit'],
            // dashboard IT belum dibangun; tidak diberikan akses akademik otomatis
            'superadmin_it'=>['jabatan.manage','users.manage'],
        ];
        foreach ($map as $role=>$names) {
            Role::firstOrCreate(['name'=>$role,'guard_name'=>'web'])->syncPermissions($names);
        }
        User::query()->whereNotNull('role_legacy')->orderBy('id_user')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                $old = $user->role_legacy;
                if (in_array($old,['admin','dosen','mahasiswa'],true)) {
                    $user->assignRole($old);
                }
            }
        }, 'id_user');
        // Hanya penugasan jabatan yang aktif yang mendapat role kaprodi.
        // Jangan mengangkat sembarang dosen otomatis tanpa keputusan penetapan.
        $activeUsers = RiwayatJabatan::aktif()->where('jabatan','kaprodi')->with('dosen')->get()->pluck('dosen.id_user')->filter()->unique();
        foreach ($activeUsers as $userId) {
            User::find($userId)?->assignRole('kaprodi');
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
