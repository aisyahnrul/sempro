<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class SipolarRoleSeeder extends Seeder {
    public function run(): void {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permissions = [
            'users.manage', 'bimbingan.record', 'bimbingan.view.all','bimbingan.view.own',
            'pergantian.monitor','pergantian.decide','pergantian.request',
            'proposal.submit','proposal.review','proposal.approve',
            'jadwal.manage','jadwal.view.own','monitoring.view',
        ];
        foreach ($permissions as $name) { Permission::firstOrCreate(['name'=>$name,'guard_name'=>'web']); }
        $map = [
            'admin'=>['users.manage','bimbingan.record','bimbingan.view.all','pergantian.monitor','pergantian.request','jadwal.manage','monitoring.view'],
            'kaprodi'=>['bimbingan.view.all','pergantian.monitor','pergantian.decide','monitoring.view'],
            'dosen'=>['proposal.review','proposal.approve', 'bimbingan.view.own'],
            'mahasiswa'=>['pergantian.request','proposal.submit','jadwal.view.own'],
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
        // Role kaprodi diberikan secara eksplisit melalui inisialisasi yang berwenang.
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
