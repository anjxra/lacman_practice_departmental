<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\BloodDonation;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::firstOrCreate(
            ['email' => 'admin@bloodcenter.com'],
            [
                'name'     => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );

        // Sample blood donation records
        $records = [
            ['donor_name' => 'Juan dela Cruz',     'blood_type' => 'A+',  'bags_count' => 2, 'status' => 'available', 'donation_date' => '2026-04-01', 'notes' => 'First time donor'],
            ['donor_name' => 'Maria Santos',       'blood_type' => 'O+',  'bags_count' => 1, 'status' => 'used',      'donation_date' => '2026-04-03', 'notes' => 'Donated for emergency'],
            ['donor_name' => 'Pedro Reyes',        'blood_type' => 'B+',  'bags_count' => 3, 'status' => 'available', 'donation_date' => '2026-04-05', 'notes' => null],
            ['donor_name' => 'Ana Lim',            'blood_type' => 'AB+', 'bags_count' => 1, 'status' => 'expired',   'donation_date' => '2026-01-10', 'notes' => 'Past expiry'],
            ['donor_name' => 'Carlos Garcia',      'blood_type' => 'A-',  'bags_count' => 2, 'status' => 'available', 'donation_date' => '2026-04-08', 'notes' => null],
            ['donor_name' => 'Rosa Villanueva',    'blood_type' => 'O-',  'bags_count' => 1, 'status' => 'used',      'donation_date' => '2026-03-20', 'notes' => 'Used for surgery'],
            ['donor_name' => 'Mark Bautista',      'blood_type' => 'B-',  'bags_count' => 2, 'status' => 'available', 'donation_date' => '2026-04-12', 'notes' => null],
            ['donor_name' => 'Lea Salonga',        'blood_type' => 'AB-', 'bags_count' => 1, 'status' => 'available', 'donation_date' => '2026-04-15', 'notes' => 'Rare type'],
            ['donor_name' => 'Jose Rizal',         'blood_type' => 'O+',  'bags_count' => 3, 'status' => 'available', 'donation_date' => '2026-04-18', 'notes' => null],
            ['donor_name' => 'Andres Bonifacio',   'blood_type' => 'A+',  'bags_count' => 2, 'status' => 'used',      'donation_date' => '2026-04-20', 'notes' => null],
            ['donor_name' => 'Gabriela Silang',    'blood_type' => 'B+',  'bags_count' => 1, 'status' => 'expired',   'donation_date' => '2026-01-15', 'notes' => 'Expired in cold storage'],
            ['donor_name' => 'Emilio Aguinaldo',   'blood_type' => 'AB+', 'bags_count' => 2, 'status' => 'available', 'donation_date' => '2026-04-22', 'notes' => null],
            ['donor_name' => 'Diego Silang',       'blood_type' => 'O+',  'bags_count' => 1, 'status' => 'used',      'donation_date' => '2026-04-23', 'notes' => 'Emergency use'],
            ['donor_name' => 'Melchora Aquino',    'blood_type' => 'A+',  'bags_count' => 3, 'status' => 'available', 'donation_date' => '2026-05-01', 'notes' => null],
            ['donor_name' => 'Francisco Dagohoy',  'blood_type' => 'O-',  'bags_count' => 2, 'status' => 'available', 'donation_date' => '2026-05-03', 'notes' => 'Universal donor'],
            ['donor_name' => 'Lapu-Lapu',          'blood_type' => 'B+',  'bags_count' => 1, 'status' => 'available', 'donation_date' => '2026-05-05', 'notes' => null],
            ['donor_name' => 'Rajah Sulayman',     'blood_type' => 'A-',  'bags_count' => 2, 'status' => 'used',      'donation_date' => '2026-05-06', 'notes' => null],
            ['donor_name' => 'Gregorio del Pilar', 'blood_type' => 'O+',  'bags_count' => 2, 'status' => 'available', 'donation_date' => '2026-05-08', 'notes' => null],
            ['donor_name' => 'Antonio Luna',       'blood_type' => 'AB+', 'bags_count' => 1, 'status' => 'expired',   'donation_date' => '2026-02-01', 'notes' => 'Expired'],
            ['donor_name' => 'Trinidad Tecson',    'blood_type' => 'B-',  'bags_count' => 3, 'status' => 'available', 'donation_date' => '2026-05-10', 'notes' => 'Regular donor'],
        ];

        foreach ($records as $record) {
            BloodDonation::create($record);
        }
    }
}
