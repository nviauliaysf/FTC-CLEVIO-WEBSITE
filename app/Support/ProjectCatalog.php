<?php

namespace App\Support;

final class ProjectCatalog
{
    public static function all(): array
    {
        $groups = [
            ['session' => 1, 'school' => 'ASB', 'filter' => 0, 'projects' => [
                ['Lower', 'Recycle Game', 'Zafran Narayan Siswara, Sakha Arkandra Caesario'],
                ['Lower', 'Giving Things!', 'Milano Kenzo Adamsyah, Alzano Neamata Aluwira'],
                ['Lower', 'Membuang sampah', 'Khaizaen Rifano Achmad, Shaquille Abercio Rafeyza'],
                ['Lower', 'Mengantar Apel', 'Rasyid Kahfi, Azhaire Zain Muhammad Al Fatih'],
                ['Lower', 'Returning', 'Zavier Yudha Alfarrokh Zayd, Muhammad Shaquillano Almeer'],
                ['Lower', 'Helping', 'Rayyan Muhammad Alvarendra, Abizar Kamran. S'],
                ['Lower', 'Intergast Sampah', 'Ghina Zakira Hidayat, Prinsa M. S.'],
                ['Lower', 'Kamu Harus Jujur!', 'Brieshilla Ayesha Zafirah, Fathimah Pramita Azzahra, Marzi Aqilla Azkayra Fauzi'],
                ['Lower', 'Duo Game', 'Alesha Nur Qiana Rasyid, Gempita Azzahra Baskoro'],
                ['Upper', 'Detektif!', 'Aditya Bimantara Putra Tarmedi, Muhammad Frans Giovanni Ralie Siregar, Yusuf Mulki Tauhid'],
                ['Upper', 'Tell or Not', 'Muhammad Rafasya Albi, Said Dzaki Pratama'],
                ['Upper', 'Jujur', 'Uwais Fadhila Riandaputra, Faqih Shine Ahmad Elfadli'],
                ['Upper', 'Wild Life', 'Medina Alesha Rayi Novanda, Hagia Akasma RK, Assyifa Najwa Atjemain'],
                ['Upper', 'Kembalikan Buku Teman', 'Danish Aghaidar Sulistiyo'],
            ]],
            ['session' => 1, 'school' => 'Weekly', 'filter' => 1, 'projects' => [
                ['Innovator', 'Findmate', 'Attaya Varenuraz'],
                ['Explorer', 'Help Everyone', 'Shenaya Faraza Wiradisuria'],
                ['Explorer', 'Hewanku, Tanggung Jawabku!', 'Emir Jan Qaddafi'],
                ['Explorer', 'Become Earth Savior', 'Muhammad Nathan Rafif Widisana, Alfarezel Rafif Safa Wisely'],
                ['Explorer', 'Menyelamatkan Korban Banjir', 'Sophia Fadiza Wiradisuria'],
                ['Creator', 'Open World: City Square of Surabaya', 'Quan Zaidaan Hilal'],
                ['Creator', 'The Truth Challenge', 'Kamalei Anjalendran Binar S.'],
                ['Innovator', 'Dhabanker', 'Nyoman Dhanuputra Nuratna'],
                ['Innovator', 'Robot Cleaner', 'Kai Muhammad Aelfar F.'],
                ['Creator', 'Ocean Hero', 'Elsa Zahra Aruna Sakhi, Nayla Abidah Permanaputri'],
                ['Creator', 'Basketball Battle', 'Ahmad Faqih'],
                ['Innovator', 'Judul belum tersedia', 'Fadhil Rizky Prananta'],
                ['Innovator', 'Judul belum tersedia', 'R. Taji Cipta Jayapati Suparwan'],
                ['Innovator', 'Judul belum tersedia', 'Davino Reuven Setiawan'],
            ]],
            ['session' => 1, 'school' => 'Global Sevilla', 'filter' => 2, 'projects' => [
                ['Lower', 'The Honest Truth', 'Clemira Ceisya Saputan, Colin Riley, Zayn Archer Yusuf Nuriz'],
                ['Lower', 'Chaos Canteen', 'Sebastian Theodore Kurniadi, Almeer Shaqil Narendra Pribadi, Ibrar Amran Ariyanto'],
                ['Lower', 'Reckless Football', 'Rainier Javier Hartanto, Rafisky Ardiaz Fitrama, Justin Oliver Handono'],
                ['Lower', 'Last One Alive', 'Marco Sovinskyi Muhadi'],
                ['Lower', 'Challenge', 'George Zhong'],
                ['Lower', 'Helping Each Other Friend', 'Marshall Ryuga Prasetio, Archer Liam Panggabean'],
            ]],
            ['session' => 2, 'school' => 'Kinderfield', 'filter' => 3, 'projects' => [
                ['Lower', 'Menjaga Bumi', 'Nafisah Natanagara, Medina Shanum Zulaikha'],
                ['Lower', 'There Are so many Blueberry City', 'Jordana Sybilla Elmira Rolian, Muhammad Dhaffa Alfarezel Bagja'],
                ['Lower', 'Taking Apple Until The End', 'Cyra Nayva Revisya, Nur Azzaky Rayhan'],
                ['Lower', 'Messy City', 'Kaevan Abizar Arsakha, Oliver Kai Momongan'],
                ['Lower', 'God Awakening Ultimate', 'Geraldi Khalid Abghani, Natha Leeson Triswanto'],
                ['Lower', 'Coin Obby', 'I Gede Bramantha Satya Perwira, Baskara Rayyan Tobias'],
                ['Lower', 'Volcano Boom', 'Cleon Avniel Tobias Rumayar, Razka Bashra Arkatama'],
                ['Upper', 'Say Sorry', 'Hamizan Ghazi Rafaeyza Rolian, Muhammad Syahdan Athariz'],
                ['Upper', 'Waste Collector', 'Senopati Rumi Susthira, Rhema Renanthera Adhimas'],
                ['Upper', 'Honesty Animation', 'M. Asyraaf Abhicandra, Benjamin Danish Safiy'],
                ['Upper', 'Keeping Promise', 'Adzham Khaafid Rinoky, Reuven Adams'],
                ['Upper', 'Cube Adventure', 'Nur Ananda Wildan, Raekal Kiano Bachri'],
                ['Upper', 'Responsible', 'Mitansh Manmit Raut, Yovano Vincentius Sinuhaji'],
            ]],
            ['session' => 2, 'school' => 'SMM SD', 'filter' => 4, 'projects' => [
                [null, 'Get Health Food', 'Narendra Panji Akila, Frissiola Volina Subito Imbar'],
                [null, 'The Honest Person Satoshi', 'Daneen keshwari adhsik, Friedrich Putra Franke'],
                [null, 'Menanam Tanaman Bersama di Rumah dan Merawatnya', 'Aimannafi Girikarsa, Busaina Labiba Shahia'],
                [null, 'Yuk Pilih Sampah!', 'Muhammad Umarnata, Abdirasyid Natapraja'],
                [null, 'Detektif Penunda Waktu', 'Krishnavaskita Patra Nusantara, Alesha Tsamara Az-Zahwa'],
                [null, 'Bolos Sekolah', 'Islamadina Tinom Arsh, Senandhana Abimanyu Sukmana'],
                [null, 'Melawan Bullyng', 'Azzalea Qaireen Al Kahfi, Abdullah Faizan Muhammad'],
            ]],
            ['session' => 2, 'school' => 'SMM SMP/A', 'filter' => 5, 'projects' => [
                [null, 'Recovery Mental Health', 'Shafira Qudshia Ahmad, Mufida Hana'],
                [null, 'Timbangan Hati', 'Abdurrahman Ghafiqi, Fariz Azka Fazaridwan'],
                [null, 'Bullying di Sekolah', 'Kaleb Alandy, Nicholas Rizky Athallah'],
                [null, 'Malam Bukti', 'Falesha Azzahra Nagamawarni, Oscar Abraham'],
                [null, 'interjudge', 'Fathir Adli Gibraltar, Beau Samanjasya'],
            ]],
            ['session' => 2, 'school' => 'Highscope KG', 'filter' => 6, 'projects' => [
                ['Upper', "Kids Who Don't Know About Being Honest", 'Diendra Farizki Habibie, Benedict Karel Arkananta Manurung'],
                ['Upper', 'Train', 'Elan Girisha Mantik, Muhammad Lathif Adhiputro'],
                ['Lower', 'Creative Discipline', 'Davin Alvarendra Keano Hutomo, Jefferson Bagas Tambunan'],
            ]],
            ['session' => 2, 'school' => 'KLIS', 'filter' => 7, 'projects' => [
                ['Upper', 'Lost And Found', 'Ahmad Fatih, Kenzie Destiyan Arharizz'],
                ['Lower', 'A Little Help', 'Sanaya Alma, Abizard Deumar Carensa, Arvee Athafariz Devara'],
                ['Lower', 'Racing Together', 'Abdullah Meissa, Arshaka Tanishkala Dunya'],
                ['Lower', 'Save People from Flood', 'Alnair Pradipta Nurayden, Khalid Ghifari Arsyifa'],
            ]],
        ];

        $videoMatches = self::videoMatches();
        $gameplayMatches = self::gameplayMatches();
        $thumbnailMatches = self::thumbnailMatches();
        $publicPath = dirname(__DIR__, 2).'/public/';
        $schoolDisplayNames = [
            'ASB' => 'SD Al Azhar Syifa Budi Cibubur',
            'Weekly' => 'Weekly Class Clevio',
            'Global Sevilla' => 'Global Sevilla',
            'Kinderfield' => 'Kinderfield-Highfield School Bekasi',
            'SMM SD' => 'Sekolah Murid Merdeka',
            'SMM SMP/A' => 'Sekolah Murid Merdeka',
            'Highscope KG' => 'Highscope KG',
            'KLIS' => 'Knowledge Link Intercultural School',
        ];
        $projects = [];
        $filterProjectNumbers = array_fill(0, 8, 0);
        foreach ($groups as $group) {
            foreach ($group['projects'] as [$level, $title, $participants]) {
                $filterProjectNumbers[$group['filter']]++;
                $id = 'school-'.($group['filter'] + 1).'-project-'.$filterProjectNumbers[$group['filter']];
                $videoKey = $group['school'].'|'.$title;
                $video = null;
                if (isset($videoMatches[$videoKey])) {
                    $videoMatch = $videoMatches[$videoKey];
                    $videoCandidates = is_string($videoMatch)
                        ? ['videos/gameplay/'.$videoMatch]
                        : ['videos/gameplay/'.$id.'.webm', 'videos/gameplay/'.$id.'.mp4'];
                    foreach ($videoCandidates as $candidate) {
                        if (is_file($publicPath.$candidate)) {
                            $video = $candidate;
                            break;
                        }
                    }
                }
                $thumbnail = null;
                if (isset($thumbnailMatches[$videoKey])) {
                    foreach (['.webp'] as $extension) {
                        $candidate = 'thumbnails/'.$id.$extension;
                        if (is_file($publicPath.$candidate)) {
                            $thumbnail = $candidate;
                            break;
                        }
                    }
                }
                $projects[] = [
                    'id' => $id,
                    'session' => $group['session'],
                    'filter' => $group['filter'],
                    'number' => $filterProjectNumbers[$group['filter']],
                    'level' => $level,
                    'title' => $title,
                    'school' => $group['school'],
                    'school_display' => $schoolDisplayNames[$group['school']] ?? $group['school'],
                    'participants' => $participants,
                    'participants_display' => self::formatParticipants($participants),
                    'description' => null,
                    'gameplay' => isset($gameplayMatches[$videoKey]) ? 'gameplay/'.$id.'.html' : null,
                    'video' => $video,
                    'thumbnail' => $thumbnail,
                ];
            }
        }

        return $projects;
    }

    public static function find(string $projectId): ?array
    {
        foreach (self::all() as $project) {
            if ($project['id'] === $projectId) {
                return $project;
            }
        }

        return null;
    }

    public static function pendingVideoMatches(): array
    {
        return [];
    }

    private static function gameplayMatches(): array
    {
        return [
            'SMM SMP/A|Recovery Mental Health' => '21_Shafira Qudshia Ahmad & Mufida Hana_Tema Sepihak_SMM.html',
            'SMM SMP/A|Timbangan Hati' => '22_Abdurrahman Ghafiqi & Fariz Azka Fazaridwan_Timbangan Hati_SMM.html',
            'SMM SMP/A|Bullying di Sekolah' => '23_Kaleb Alandy & Nicholas Rizky Athallah_Bullying di Sekolah_SMM.html',
            'SMM SMP/A|Malam Bukti' => '24_Falesha Azzahra Nagamawarni & Oscar Abraham _Malam Bukti_SMM.html',
            'SMM SMP/A|interjudge' => '25_Fathir Adli Gibraltar & Beau Samanjasya_interjudge_KLIS.html',
            'ASB|Detektif!' => '10_BIMA,GIO, MULKI_ DETEKTIF_ASB.html',
            'ASB|Jujur' => '13_Uwais & Faqih_Jujur_ASB.html',
            'ASB|Kembalikan Buku Teman' => '11_Danish Agha_Kembalikan Buku Teman_ASB.html',
            'ASB|Wild Life' => '14_Medina, Hagia, Assyifa_Wild life_ASB.html',
            'Kinderfield|Say Sorry' => '8_Hamizan & Athar_Say Sorry_Kinderfield.html',
            'Kinderfield|Waste Collector' => '9_Seno & Rhema_Waste Collector_Kinderfield.html',
            'Kinderfield|Honesty Animation' => '10_Asyraaf & Ben_Honesty Animation_Kinderfield.html',
            'Kinderfield|Keeping Promise' => '11_Adzham & Reuven_Keeping Promise_Kinderfield.html',
            'Kinderfield|Cube Adventure' => '12_Wildan & Kiano_Cube Adventure_Kinderfield.html',
            'Kinderfield|Responsible' => '13_Mitans & Yovano_Responsible_Kinderfield.html',
            'SMM SD|Get Health Food' => '14_Naren&Volin_Get Healthy Food_SMM.html',
            'Weekly|Help Everyone' => '16_Shenaya_Help Everyone_Weekly Class Explorer Sabtu.html',
            'Weekly|Become Earth Savior' => '18_Nathan & Rezel_Become Earth Savior_Weekly Class Explorer Sabtu.html',
            'Weekly|The Truth Challenge' => '24_Kamalei Anjalendran Binar S._The Truth Challenge_Weekly.html',
            'Weekly|Robot Cleaner' => '26_Kai Muhammad Aelfar_Robot Cleaner_Weekly Class Innvoator Jumat.html',
            'Weekly|Ocean Hero' => '27_Elsa Zahra Aruna Sakhi_Ocean Hero_Weekly Class Creator Sabtu.html',
            'Weekly|Basketball Battle' => '28_Ahmad Faqih_Basketball Battle_Weekly Class Creator Sabtu.html',
            'KLIS|Lost And Found' => '29_Ahmad Fatih & Kenzie Destiyan Arharizz_Lost And Found_KLIS.html',
        ];
    }

    private static function formatParticipants(string $participants): string
    {
        $names = array_values(array_filter(array_map('trim', explode(',', $participants))));
        $count = count($names);

        if ($count < 2) {
            return $participants;
        }

        if ($count === 2) {
            return $names[0].' dan '.$names[1];
        }

        return implode(', ', array_slice($names, 0, -1)).' dan '.$names[$count - 1];
    }

    private static function videoMatches(): array
    {
        // Project keys are identity markers; resolved media paths are built from IDs above.
        return [
            'ASB|Recycle Game' => true,
            'ASB|Giving Things!' => true,
            'ASB|Membuang sampah' => true,
            'ASB|Mengantar Apel' => true,
            'ASB|Returning' => true,
            'ASB|Helping' => true,
            'ASB|Intergast Sampah' => true,
            'ASB|Duo Game' => true,
            'ASB|Detektif!' => true,
            'ASB|Tell or Not' => true,
            'ASB|Jujur' => true,
            'ASB|Kembalikan Buku Teman' => true,
            'ASB|Kamu Harus Jujur!' => true,
            'ASB|Wild Life' => true,
            'Weekly|Findmate' => true,
            'Weekly|Help Everyone' => true,
            'Weekly|Hewanku, Tanggung Jawabku!' => true,
            'Weekly|Become Earth Savior' => true,
            'Weekly|Menyelamatkan Korban Banjir' => true,
            'Weekly|Open World: City Square of Surabaya' => true,
            'Weekly|The Truth Challenge' => true,
            'Weekly|Dhabanker' => true,
            'Weekly|Robot Cleaner' => '26_Kai Muhammad Aelfar_Robot Cleaner_Weekly Class Innvoator Jumat.webm',
            'Weekly|Ocean Hero' => '27_Elsa Zahra Aruna Sakhi_Ocean Hero_Weekly Class Creator Sabtu.webm',
            'Weekly|Basketball Battle' => '28_Ahmad Faqih_Basketball Battle_Weekly Class Creator Sabtu.webm',
            'Global Sevilla|Chaos Canteen' => true,
            'Global Sevilla|Last One Alive' => true,
            'Global Sevilla|Helping Each Other Friend' => true,
            'Kinderfield|Menjaga Bumi' => true,
            'Kinderfield|There Are so many Blueberry City' => true,
            'Kinderfield|Taking Apple Until The End' => true,
            'Kinderfield|Messy City' => true,
            'Kinderfield|God Awakening Ultimate' => true,
            'Kinderfield|Coin Obby' => true,
            'Kinderfield|Volcano Boom' => true,
            'Kinderfield|Say Sorry' => true,
            'Kinderfield|Waste Collector' => true,
            'Kinderfield|Honesty Animation' => true,
            'Kinderfield|Keeping Promise' => true,
            'Kinderfield|Cube Adventure' => true,
            'Kinderfield|Responsible' => true,
            'SMM SD|Get Health Food' => true,
            'SMM SD|The Honest Person Satoshi' => true,
            'SMM SD|Menanam Tanaman Bersama di Rumah dan Merawatnya' => true,
            'SMM SD|Yuk Pilih Sampah!' => true,
            'SMM SD|Detektif Penunda Waktu' => true,
            'SMM SD|Bolos Sekolah' => true,
            'SMM SD|Melawan Bullyng' => true,
            'SMM SMP/A|Recovery Mental Health' => true,
            'SMM SMP/A|Timbangan Hati' => true,
            'SMM SMP/A|Bullying di Sekolah' => true,
            'SMM SMP/A|Malam Bukti' => true,
            'SMM SMP/A|interjudge' => true,
            "Highscope KG|Kids Who Don't Know About Being Honest" => true,
            'Highscope KG|Train' => true,
            'Highscope KG|Creative Discipline' => true,
            'KLIS|Lost And Found' => true,
            'KLIS|A Little Help' => true,
            'KLIS|Racing Together' => true,
            'KLIS|Save People from Flood' => true,
        ];
    }

    private static function thumbnailMatches(): array
    {
        // Project keys are identity markers; resolved media paths are built from IDs above.
        return [
            'ASB|Recycle Game' => true,
            'ASB|Giving Things!' => true,
            'ASB|Membuang sampah' => true,
            'ASB|Mengantar Apel' => true,
            'ASB|Returning' => true,
            'ASB|Helping' => true,
            'ASB|Intergast Sampah' => true,
            'ASB|Kamu Harus Jujur!' => true,
            'ASB|Duo Game' => true,
            'ASB|Detektif!' => true,
            'ASB|Tell or Not' => true,
            'ASB|Jujur' => true,
            'ASB|Kembalikan Buku Teman' => true,
            'ASB|Wild Life' => true,
            'Weekly|Findmate' => true,
            'Weekly|Help Everyone' => true,
            'Weekly|Hewanku, Tanggung Jawabku!' => true,
            'Weekly|Become Earth Savior' => true,
            'Weekly|Menyelamatkan Korban Banjir' => true,
            'Weekly|Open World: City Square of Surabaya' => true,
            'Weekly|The Truth Challenge' => true,
            'Weekly|Dhabanker' => true,
            'Weekly|Robot Cleaner' => true,
            'Weekly|Ocean Hero' => true,
            'Weekly|Basketball Battle' => true,
            'Global Sevilla|Chaos Canteen' => true,
            'Global Sevilla|Last One Alive' => true,
            'Global Sevilla|Helping Each Other Friend' => true,
            'Kinderfield|Menjaga Bumi' => true,
            'Kinderfield|There Are so many Blueberry City' => true,
            'Kinderfield|Taking Apple Until The End' => true,
            'Kinderfield|Messy City' => true,
            'Kinderfield|God Awakening Ultimate' => true,
            'Kinderfield|Coin Obby' => true,
            'Kinderfield|Volcano Boom' => true,
            'Kinderfield|Say Sorry' => true,
            'Kinderfield|Waste Collector' => true,
            'Kinderfield|Honesty Animation' => true,
            'Kinderfield|Keeping Promise' => true,
            'Kinderfield|Cube Adventure' => true,
            'Kinderfield|Responsible' => true,
            'SMM SD|Get Health Food' => true,
            'SMM SD|The Honest Person Satoshi' => true,
            'SMM SD|Menanam Tanaman Bersama di Rumah dan Merawatnya' => true,
            'SMM SD|Yuk Pilih Sampah!' => true,
            'SMM SD|Detektif Penunda Waktu' => true,
            'SMM SD|Bolos Sekolah' => true,
            'SMM SD|Melawan Bullyng' => true,
            'SMM SMP/A|Recovery Mental Health' => true,
            'SMM SMP/A|Timbangan Hati' => true,
            'SMM SMP/A|Bullying di Sekolah' => true,
            'SMM SMP/A|Malam Bukti' => true,
            'SMM SMP/A|interjudge' => true,
            "Highscope KG|Kids Who Don't Know About Being Honest" => true,
            'Highscope KG|Train' => true,
            'Highscope KG|Creative Discipline' => true,
            'KLIS|Lost And Found' => true,
            'KLIS|A Little Help' => true,
            'KLIS|Racing Together' => true,
            'KLIS|Save People from Flood' => true,
        ];
    }
}
