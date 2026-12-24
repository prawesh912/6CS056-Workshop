<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $cities = ['Kathmandu', 'Lalitpur', 'Bhaktapur', 'Pokhara', 'Biratnagar', 'Butwal', 'Chitwan'];
        $first = ['Aarav', 'Sita', 'Rohan', 'Priya', 'Bikash', 'Anita', 'Suman', 'Nisha', 'Kiran', 'Pooja'];
        $last = ['Shrestha', 'Gurung', 'Tamang', 'Thapa', 'Rai', 'Magar', 'Adhikari', 'Karki'];

        for ($i = 1; $i <= 35; $i++) {
            $name = $first[($i - 1) % count($first)] . ' ' . $last[($i - 1) % count($last)] . ' ' . $i;
            Student::updateOrCreate(
                ['email' => "student{$i}@institute.edu.np"],
                [
                    'name' => $name,
                    'phone' => '98' . str_pad((string) (41000000 + $i * 123), 8, '0', STR_PAD_LEFT),
                    'address' => $cities[($i - 1) % count($cities)],
                    'date_of_birth' => sprintf('%d-%02d-%02d', 1998 + ($i % 7), (($i - 1) % 12) + 1, (($i - 1) % 27) + 1),
                ]
            );
        }
    }
}
