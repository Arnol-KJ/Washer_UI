<?php

namespace Database\Seeders;

use App\Models\Machine;
use App\Models\MachineSession;
use App\Models\Pi;
use App\Models\Store;
use Illuminate\Container\Attributes\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Store::create([
            'name' => 'Test01',
            'location' => '00 test seeder',
            'owner_phone' => '123'
        ]);
        
        Machine::create([
            'espid' => 'esp01',
            'name' => 'espTest01',
            'store_id' => 1,
            'type' => 'washer',
            'esp_status' => 'online'
        ]);
        MachineSession::create([
            'espid' => 'esp01',
            'status' => 'finished',
            'store_id' => 1
        ]);
        Machine::create([
            'espid' => 'esp02',
            'name' => 'espTest02',
            'store_id' => 1,
            'type' => 'washer',
            'esp_status' => 'offline'
        ]);
        MachineSession::create([
            'espid' => 'esp02',
            'status' => 'running',
            'current_state' => 'FILLING',
            'store_id' => 1
        ]);



        $this->call([
            DataSeeder::class
        ]);
    }
}
