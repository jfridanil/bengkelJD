<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateDashboardContent extends Command
{
    protected $signature = 'dashboard:generate';
    protected $description = 'Generate dummy content for all dashboards';

    public function handle()
    {
        $this->info('Generating dashboard content...');

        // USERS (admin, kasir, owner)
        DB::table('users')->insertOrIgnore([
            ['name'=>'Admin','email'=>'admin@gmail.com','password'=>bcrypt('password'),'role'=>'admin'],
            ['name'=>'Kasir','email'=>'kasir@gmail.com','password'=>bcrypt('password'),'role'=>'kasir'],
            ['name'=>'Owner','email'=>'owner@gmail.com','password'=>bcrypt('password'),'role'=>'owner'],
        ]);

        // CUSTOMERS
        DB::table('customers')->insertOrIgnore([
            ['name'=>'Budi','phone'=>'08123456789','email'=>'budi@mail.com'],
            ['name'=>'Siti','phone'=>'08198765432','email'=>'siti@mail.com'],
        ]);

        // KENDARAAN
        DB::table('kendaraan')->insertOrIgnore([
            ['plat'=>'B1234XYZ','type'=>'Mobil','owner'=>'Budi'],
            ['plat'=>'B9876ABC','type'=>'Motor','owner'=>'Siti'],
        ]);

        // SERVICES
        DB::table('services')->insertOrIgnore([
            ['name'=>'Ganti Oli','price'=>100000],
            ['name'=>'Tune Up','price'=>250000],
        ]);

        $this->info('Dashboard content generated successfully!');
    }
}
