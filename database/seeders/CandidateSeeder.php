<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $candidates = [
            [
                'name' => 'Maria Santos',
                'position' => 'President',
                'party' => 'Partido ng Bayan',
                'age' => 52,
                'education' => 'MA Public Administration, University of the Philippines',
                'experience' => 'Former Governor of Metro Manila (2016-2022), Senator (2010-2016)',
                'platform' => ['Economic Reform', 'Healthcare Access', 'Education Quality', 'Anti-Corruption'],
                'achievements' => ['Reduced provincial debt by 40%', 'Implemented universal healthcare program', 'Built 200+ schools'],
            ],
            [
                'name' => 'Juan dela Cruz',
                'position' => 'President',
                'party' => 'Kilusang Pagbabago',
                'age' => 58,
                'education' => 'PhD Economics, Ateneo de Manila University',
                'experience' => 'Mayor of Davao City (2013-2022), Business Executive (2000-2013)',
                'platform' => ['Infrastructure Development', 'Job Creation', 'Agriculture Modernization', 'Peace & Order'],
                'achievements' => ['Decreased crime rate by 60%', 'Attracted ₱50B in investments', 'Modernized public transport'],
            ],
            [
                'name' => 'Rosa Aquino',
                'position' => 'Vice President',
                'party' => 'Liberal na Partido',
                'age' => 45,
                'education' => 'JD Law, University of Santo Tomas',
                'experience' => 'Human Rights Lawyer (2005-2020), Congresswoman (2020-2025)',
                'platform' => ['Human Rights', 'Social Justice', 'Environmental Protection', 'Women Empowerment'],
                'achievements' => ['Won 15 landmark human rights cases', 'Authored 8 major bills', 'Established women\'s shelters'],
            ],
            [
                'name' => 'Pedro Reyes',
                'position' => 'Vice President',
                'party' => 'Partido ng Bayan',
                'age' => 50,
                'education' => 'BS Military Science, Philippine Military Academy',
                'experience' => 'Former AFP Chief of Staff (2018-2022), Defense Secretary (2022-2025)',
                'platform' => ['National Security', 'Disaster Preparedness', 'Veterans Welfare', 'Maritime Defense'],
                'achievements' => ['Modernized military equipment', 'Enhanced disaster response', 'Improved soldier benefits'],
            ],
        ];

        foreach ($candidates as $candidate) {
            Candidate::create($candidate);
        }
    }
}
    
