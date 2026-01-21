<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users
        $users = User::all();

        foreach ($users as $user) {
            // Skip if member already exists for this user
            if (Member::where('user_id', $user->id)->exists()) {
                continue;
            }

            // Create member for each user
            Member::create([
                'user_id' => $user->id,
                'nis' => $user->hasRole('admin') ? null : 'NIS' . str_pad($user->id, 5, '0', STR_PAD_LEFT),
                'class' => $user->hasRole('admin') ? null : 'XI RPL ' . chr(65 + ($user->id % 26)), // A-Z
                'phone' => fake()->phoneNumber(),
                'address' => fake()->address(),
                'is_active' => true,
            ]);
        }
    }
}
