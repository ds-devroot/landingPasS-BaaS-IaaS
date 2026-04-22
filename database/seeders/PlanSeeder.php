<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Baseline infrastructure for observation only.',
                'price' => 0.00,
                'interval' => 'month',
                'features' => [
                    'max_workspaces' => 0,
                    'max_projects' => 0,
                    'is_console_access' => false,
                    'support' => 'Community',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'Unrestricted features with modular scaling limits.',
                'price' => 29000.00,
                'interval' => 'month',
                'features' => [
                    'max_workspaces' => 1,
                    'max_projects' => 2,
                    'is_console_access' => true,
                    'support' => 'Priority',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Full-spectrum infrastructure for high-scale operations.',
                'price' => 299000.00,
                'interval' => 'month',
                'features' => [
                    'max_workspaces' => 999,
                    'max_projects' => 999,
                    'is_console_access' => true,
                    'support' => 'Dedicated 24/7',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $planData) {
            Plan::updateOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );
        }
    }
}
