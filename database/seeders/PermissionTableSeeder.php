<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{

    public function run(): void
    {
        $permissions = [
           'category-list',
           'category-create',
           'category-edit',
           'category-delete',
           'category-forcedelete',
           'service-list',
           'service-create',
           'service-edit',
           'service-delete',
           'service-forcedelete',
           'video-list',
           'video-create',
           'video-edit',
           'video-delete',
           'video-forcedelete',
           'project-list',
           'project-create',
           'project-edit',
           'project-delete',
           'project-forcedelete',
           'banner-list',
           'banner-create',
           'banner-edit',
           'banner-delete',
           'banner-forcedelete',
           'partner-list',
           'partner-create',
           'partner-edit',
           'partner-delete',
           'partner-forcedelete',
           'team-list',
           'team-create',
           'team-edit',
           'team-delete',
           'team-forcedelete',
           'testimonial-list',
           'testimonial-create',
           'testimonial-edit',
           'testimonial-delete',
           'testimonial-forcedelete',
           'admin-list',
           'admin-create',
           'admin-edit',
           'admin-delete',
           'admin-forcedelete',
           'client-list',
           'client-create',
           'client-edit',
           'client-delete',
           'client-forcedelete'
        ];
        foreach ($permissions as $permission) {
             Permission::create(['name' => $permission]);
        }

    }

}