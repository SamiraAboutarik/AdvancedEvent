<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Expert;
use App\Models\Evenement;
use App\Models\Atelier;
use App\Models\Participant;
use App\Models\Inscription;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
{
    Expert::factory(5)->create();
    Evenement::factory(10)->create();
    Atelier::factory(15)->create();
    Participant::factory(20)->create();
    Inscription::factory(25)->create();
}
}
