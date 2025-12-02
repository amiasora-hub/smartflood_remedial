<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationsTableSeeder extends Seeder
{
    public function run()
    {
        Location::create(['name'=>'Sungai Cimanuk - Titik A','district'=>'Cibadak','description'=>'Titik rawan pada musim hujan.']);
        Location::create(['name'=>'Jalan Raya Bandung - Titik B','district'=>'Dayeuhkolot','description'=>'Area perumahan dekat drainase kecil.']);
    }
}
