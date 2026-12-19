<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblAdvisoryBoardSeeder extends Seeder
{
    public function run(): void
    {
        $experts = json_decode(<<<'JSON'
        [
            {
                "name": "Prof. Shailesh D. Kananee",
                "board_type": "advisory",
                "designation": "Assistant Professor",
                "institution": "Government Arts and Commerce College, Palitana, (Gujarat)",
                "university": "Maharaja Krushnkumarsinhji Bhavnagar University, Bhavnagar (Gujarat)",
                "expertise": null,
                "email": "shailesh510328@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Prof. Balaji Ganpatrao Bhandare",
                "board_type": "advisory",
                "designation": "Assistant Professor",
                "institution": "HOD, Karmyogi Tulshiram Pawar College Hadolti, (Maharashtra)",
                "university": "Swami Ramanand Teerth Marathwada University, Nanded",
                "expertise": null,
                "email": "basu.bhandari1@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Dr. Suryabhan Ramesh Buwa",
                "board_type": "advisory",
                "designation": "Assistant Professor",
                "institution": "HOD, Karmyogi Tulshiram Pawar College Hadolti, (Maharashtra)",
                "university": "Swami Ramanand Teerth Marathwada University, Nanded",
                "expertise": null,
                "email": "suryavanshi.buwa1@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Prof. Bansari N. Dave",
                "board_type": "advisory",
                "designation": "Associate Professor",
                "institution": "Noble Civil Engineering College, Junagadh (Gujarat)",
                "university": "Noble University, Junagadh (Gujarat)",
                "expertise": null,
                "email": "suryavanshi.buwa1@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Dr. Hiteshkumar D kagathara",
                "board_type": "advisory",
                "designation": "Assistant Professor",
                "institution": "S. D. Shethia College Of Education. Mundra (Gujarat)",
                "university": "Krantiguru Shyamji Krishna Verma Kachchh University, Kachchh (Gujarat)",
                "expertise": null,
                "email": "drhiteshkagathara@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Dr. Manjulaben Patel",
                "board_type": "advisory",
                "designation": "Ex. Associate Professor",
                "institution": "M.B. Patel College of Education, V.V.Nagar (Gujarat)",
                "university": "Sardar Patel University, Anand (Gujarat)",
                "expertise": null,
                "email": "manjulapatel@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Dr. Ratilal Kalriya",
                "board_type": "advisory",
                "designation": "Assistant Professor",
                "institution": "Bahaudin Government Arts College, Junagadh (Gujarat)",
                "university": "Bhakt Kavi Narsinh Mehta University, Junagadh (Gujarat)",
                "expertise": null,
                "email": "r.k.patel2935@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            },
            {
                "name": "Dr. Dharmendra A. Bumtaria",
                "board_type": "advisory",
                "designation": "Assistant Professor",
                "institution": "Government B.Ed. College, Meghraj (Gujarat)",
                "university": "Hemchandracharya North Gujarat University, Patan (Gujarat)",
                "expertise": null,
                "email": "dab.meghraj@gmail.com",
                "address": null,
                "google_scholar": null,
                "researchgate": null,
                "scopus_id": null,
                "other": null
            }
        ]
        JSON, true);

        $now = now();

        $rows = array_map(function ($expert) use ($now) {
            if (is_array($expert['other'] ?? null)) {
                $expert['other'] = implode(', ', array_map(
                    fn($key, $value) => "$key: $value",
                    array_keys($expert['other']),
                    $expert['other']
                ));
            }

            return array_merge($expert, [
                'is_active' => 1,
                'is_del' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }, $experts);

        foreach ($rows as $row) {
            $exists = DB::table('tbl_editorial_board')
                ->where('name', $row['name'])
                ->where('board_type', $row['board_type'])
                ->exists();

            if (!$exists) {
                DB::table('tbl_editorial_board')->insert($row);
            }
        }
    }
}
