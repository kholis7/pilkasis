<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Models\Voter;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(['email' => 'admin@pilkasis.test'], ['name' => 'Administrator', 'password' => 'admin123', 'is_admin' => true]);
        SchoolSetting::firstOrCreate([], ['school_name' => 'Nama Sekolah']);
        foreach ([['student', '0012345678', 'Ahmad Fauzan', 'X A'], ['student', '0012345679', 'Siti Aisyah', 'X A'], ['teacher', 'GR-001', 'Budi Santoso', 'Guru Matematika']] as [$voter_type,$identity_number,$name,$group]) {
            Voter::firstOrCreate(['identity_number' => $identity_number], compact('voter_type', 'name', 'group'));
        }
        Candidate::firstOrCreate(['number' => 1], ['chairman_name' => 'Calon Ketua 1', 'vice_chairman_name' => 'Calon Wakil 1', 'vision' => 'Mewujudkan OSIS yang aktif, kreatif, dan berintegritas.', 'mission' => "Meningkatkan partisipasi siswa.\nMengembangkan kegiatan positif.\nMenampung aspirasi seluruh siswa.", 'is_active' => true]);
    }
}
