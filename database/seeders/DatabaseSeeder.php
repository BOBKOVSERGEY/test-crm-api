<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


final class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $roleManager =Role::query()
            ->create(['name' => \App\Enums\Role::Manager]);
        $roleOperator = Role::query()
            ->create(['name' => \App\Enums\Role::Operator]);

        DB::transaction(function () use ($roleManager, $roleOperator) {
            $userManager = User::factory()->create([
                'name' => 'Sergey Bobkov',
                'email' => 's.bobkov@crm.ru',
            ]);
            $userOperator = User::factory()->create([
                'name' => 'Pavel Durov',
                'email' => 'p.durov@crm.ru',
            ]);

            $userManager->roles()->attach($roleManager->id);
            $userOperator->roles()->attach($roleOperator->id);
        });




    }
}
