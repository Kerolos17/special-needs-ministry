<?php

namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\CriticalCase;
use App\Models\ScheduledVisit;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view_beneficiaries',
            'create_beneficiaries',
            'edit_beneficiaries',
            'delete_beneficiaries',
            'view_visits',
            'create_visits',
            'edit_visits',
            'delete_visits',
            'view_cases',
            'create_cases',
            'edit_cases',
            'delete_cases',
            'view_scheduled_visits',
            'create_scheduled_visits',
            'edit_scheduled_visits',
            'delete_scheduled_visits',
            'view_reports',
            'manage_users',
            'manage_roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'view_beneficiaries', 'create_beneficiaries', 'edit_beneficiaries', 'delete_beneficiaries',
            'view_visits', 'create_visits', 'edit_visits', 'delete_visits',
            'view_cases', 'create_cases', 'edit_cases', 'delete_cases',
            'view_scheduled_visits', 'create_scheduled_visits', 'edit_scheduled_visits', 'delete_scheduled_visits',
            'view_reports',
        ]);

        $volunteer = Role::firstOrCreate(['name' => 'volunteer']);
        $volunteer->givePermissionTo([
            'view_beneficiaries',
            'view_visits', 'create_visits', 'edit_visits',
            'view_cases', 'create_cases',
            'view_scheduled_visits', 'create_scheduled_visits', 'edit_scheduled_visits',
        ]);

        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->givePermissionTo([
            'view_beneficiaries',
            'view_visits',
            'view_cases',
            'view_scheduled_visits',
            'view_reports',
        ]);

        // Create Super Admin user
        $superAdminUser = User::factory()->create([
            'name' => 'مدير النظام',
            'email' => 'admin@ministry.com',
            'password' => bcrypt('password'),
            'phone' => '+201000000000',
            'is_active' => true,
        ]);
        $superAdminUser->assignRole('super_admin');

        // Create Admin user
        $adminUser = User::factory()->create([
            'name' => 'المنسق',
            'email' => 'coordinator@ministry.com',
            'password' => bcrypt('password'),
            'phone' => '+201111111111',
            'is_active' => true,
        ]);
        $adminUser->assignRole('admin');

        // Create Volunteer users
        $volunteer1 = User::factory()->create([
            'name' => 'خادم متطوع',
            'email' => 'volunteer@ministry.com',
            'password' => bcrypt('password'),
            'phone' => '+201222222222',
            'is_active' => true,
        ]);
        $volunteer1->assignRole('volunteer');

        $volunteer2 = User::factory()->create([
            'name' => 'خادمة متطوعة',
            'email' => 'volunteer2@ministry.com',
            'password' => bcrypt('password'),
            'phone' => '+201333333333',
            'is_active' => true,
        ]);
        $volunteer2->assignRole('volunteer');

        // Create Viewer user
        $viewerUser = User::factory()->create([
            'name' => 'مشاهد',
            'email' => 'viewer@ministry.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $viewerUser->assignRole('viewer');

        // Create sample beneficiaries
        $disabilityTypes = ['حركية', 'بصرية', 'سمعية', 'ذهنية', 'توحد', 'متلازمة داون', 'شلل دماغي', 'أخرى'];
        $areas = ['المنطقة الأولى', 'المنطقة الثانية', 'المنطقة الثالثة', 'المنطقة الرابعة'];
        $cities = ['القاهرة', 'الإسكندرية', 'الجيزة', 'أسيوط'];

        $beneficiaries = [];
        $names = [
            ['يوسف', 'إبراهيم'], ['مريم', 'جرجس'], ['بولا', 'صليب'],
            ['مارينا', 'عزيز'], ['مينا', 'سمير'], ['كريستينا', 'فؤاد'],
            ['جون', 'ميلاد'], ['سارة', 'نبيل'], ['بيشوي', 'مجدي'],
            ['إيريني', 'ماهر'], ['مارك', 'رمزي'], ['ماريا', 'عادل'],
            ['أندرو', 'حنا'], ['ميرنا', 'كمال'], ['دانيال', 'وليم'],
        ];

        foreach ($names as $i => $name) {
            $beneficiaries[] = Beneficiary::create([
                'first_name' => $name[0],
                'last_name' => $name[1],
                'date_of_birth' => now()->subYears(rand(5, 40))->subDays(rand(0, 365)),
                'gender' => $i % 2 === 0 ? 'male' : 'female',
                'phone' => '+20100' . str_pad((string) ($i + 1), 7, '0', STR_PAD_LEFT),
                'guardian_name' => 'ولي أمر ' . $name[0],
                'guardian_phone' => '+20111' . str_pad((string) ($i + 1), 7, '0', STR_PAD_LEFT),
                'guardian_relation' => ['أب', 'أم', 'أخ', 'أخت'][$i % 4],
                'address' => 'شارع ' . ($i + 1) . '، حي ' . $areas[$i % count($areas)],
                'area' => $areas[$i % count($areas)],
                'city' => $cities[$i % count($cities)],
                'disability_type' => $disabilityTypes[$i % count($disabilityTypes)],
                'disability_details' => 'تفاصيل الإعاقة للمستفيد ' . $name[0],
                'medical_needs' => $i % 3 === 0 ? 'يحتاج أدوية دورية ومتابعة طبية' : null,
                'status' => 'active',
                'created_by' => $superAdminUser->id,
            ]);
        }

        // Create sample visits
        $visitTypes = ['home', 'church', 'hospital', 'phone'];
        foreach ($beneficiaries as $i => $beneficiary) {
            $numVisits = rand(1, 4);
            for ($j = 0; $j < $numVisits; $j++) {
                Visit::create([
                    'beneficiary_id' => $beneficiary->id,
                    'user_id' => [$volunteer1->id, $volunteer2->id, $adminUser->id][$j % 3],
                    'visit_date' => now()->subDays(rand(1, 90)),
                    'visit_type' => $visitTypes[array_rand($visitTypes)],
                    'notes' => 'ملاحظات الزيارة رقم ' . ($j + 1) . ' للمستفيد ' . $beneficiary->first_name,
                    'follow_up_needed' => $j % 2 === 0,
                    'follow_up_date' => $j % 2 === 0 ? now()->addDays(rand(7, 30)) : null,
                    'status' => 'completed',
                ]);
            }
        }

        // Create sample critical cases
        $severities = ['low', 'medium', 'high', 'critical'];
        for ($i = 0; $i < 5; $i++) {
            CriticalCase::create([
                'beneficiary_id' => $beneficiaries[$i]->id,
                'reported_by' => [$volunteer1->id, $volunteer2->id][$i % 2],
                'assigned_to' => $adminUser->id,
                'severity' => $severities[$i % count($severities)],
                'title' => 'حالة طارئة رقم ' . ($i + 1),
                'description' => 'وصف الحالة الطارئة للمستفيد ' . $beneficiaries[$i]->first_name,
                'status' => ['open', 'in_progress', 'resolved'][$i % 3],
                'resolution' => $i % 3 === 2 ? 'تم حل الحالة بنجاح' : null,
                'resolved_at' => $i % 3 === 2 ? now()->subDays(rand(1, 10)) : null,
            ]);
        }

        // Create sample scheduled visits
        foreach (array_slice($beneficiaries, 0, 8) as $i => $beneficiary) {
            ScheduledVisit::create([
                'beneficiary_id' => $beneficiary->id,
                'user_id' => [$volunteer1->id, $volunteer2->id][$i % 2],
                'scheduled_date' => now()->addDays(rand(1, 30)),
                'recurrence_type' => ['none', 'weekly', 'biweekly', 'monthly'][$i % 4],
                'status' => 'pending',
                'notes' => 'زيارة مجدولة للمستفيد ' . $beneficiary->first_name,
            ]);
        }
    }
}
