<?php

namespace Database\Seeders;


use App\Models\Audience;
use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use mysql_xdevapi\Exception;

class FollowsSeeder  extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('fr_FR');

        $users = User::all();
        foreach($users as $user) {
            $nbF = $faker->numberBetween(2, 10);
            $userIds = User::where('id', '!=', $user->id)->pluck('id');
            $userIdsSelected = $faker->unique()->randomElements($userIds, $nbF);
            //var_dump($userIdsSelected);
            $user->suivis()->attach($userIdsSelected);

        }
    }
}