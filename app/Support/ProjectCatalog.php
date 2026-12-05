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
                ['Creator', 'Ocean Hero', 'Elza Zahra Aruna Sakhi, Nayla Abidah Permanaputri'],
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
                    'video' => isset($videoMatches[$videoKey])
                        ? 'videos/gameplay/'.$id.(is_file(dirname(__DIR__, 2).'/public/videos/gameplay/'.$id.'.webm') ? '.webm' : '.mp4')
                        : null,
                    'thumbnail' => isset($thumbnailMatches[$videoKey])
                        ? 'thumbnails/'.$id.(is_file(dirname(__DIR__, 2).'/public/thumbnails/'.$id.'.png') ? '.png' : '.jpg')
                        : null,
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
        return [
            'ASB|Recycle Game' => 'Video Gameplay/Sesi 1/1_Sakha & Zafran_ Recycle Game1_ASB.mp4',
            'ASB|Giving Things!' => 'Video Gameplay/Sesi 1/2_Zano & Kenzo_MEMBERI BARANG_ASB.mp4',
            'ASB|Membuang sampah' => 'Video Gameplay/Sesi 1/3_Cio & Kai_Membuang Sampah_ASB.mp4',
            'ASB|Mengantar Apel' => 'Video Gameplay/Sesi 1/4_Al-Fatih & Rasyid_Mengantar Apel_ASB.mp4',
            'ASB|Returning' => 'Video Gameplay/Sesi 1/5_Shaqi & Zavier_Returning_ASB.mp4',
            'ASB|Helping' => 'Video Gameplay/Sesi 1/6_Rayyan & Abizar_Helping_ASB.mp4',
            'ASB|Intergast Sampah' => 'Video Gameplay/Sesi 1/7_Ghina & Prinsa_Intergast Sampah_ASB.mp4',
            'ASB|Duo Game' => 'Video Gameplay/Sesi 1/9_Ale & Gempi_Duo Game_ASB.mp4',
            'ASB|Detektif!' => 'Video Gameplay/Sesi 1/10_BIMA,GIO, MULKI_ DETEKTIF_ASB.mp4',
            'ASB|Tell or Not' => 'Video Gameplay/Sesi 1/12_Dzaki & Albi_Tell or Not_ASB.webm',
            'ASB|Jujur' => 'Video Gameplay/Sesi 1/13_Uwais & Faqih_Jujur_ASB.webm',
            'ASB|Kembalikan Buku Teman' => 'Video Gameplay/Sesi 1/11_Danish Agha_Kembalikan Buku Teman_ASB.webm',
            'ASB|Kamu Harus Jujur!' => 'Video Gameplay/Sesi 1/8_Saturnus, Fatimah, Aqila_Kamu Harus Jujur_ASB.mp4',
            'ASB|Wild Life' => 'Video Gameplay/Sesi 1/14_Medina, Hagia, Assyifa_Wild life_ASB.mp4',
            'Weekly|Findmate' => 'Video Gameplay/Sesi 1/15_Varen_Findmate_Weekly Class Innovator Sabtu.mp4',
            'Weekly|Help Everyone' => 'Video Gameplay/Sesi 1/16_Shenaya_Help Everyone_Weekly Class Explorer Sabtu.mp4',
            'Weekly|Hewanku, Tanggung Jawabku!' => 'Video Gameplay/Sesi 1/17_Dafi_Hewanku, Tanggung Jawabku!_Weekly Class Explorer Jum_at.mp4',
            'Weekly|Become Earth Savior' => 'Video Gameplay/Sesi 1/18_Nathan & Rezel_Become Earth Savior_Weekly Class Explorer Sabtu.mp4',
            'Weekly|Menyelamatkan Korban Banjir' => 'Video Gameplay/Sesi 1/19_Fia_Menyelamatkan Orang di Banjir_Weekly Class Clevio Level Explorer.mp4',
            'Weekly|Open World: City Square of Surabaya' => 'Video Gameplay/Sesi 1/23. Quaan Zaidan Hilal - City Square of Surabaya (compressed by happyscribe.com).mp4',
            'Weekly|The Truth Challenge' => 'Video Gameplay/Sesi 1/24_Kamalei Anjalendran Binar S._The Truth Challenge_Weekly.mp4',
            'Weekly|Dhabanker' => 'Video Gameplay/Sesi 1/25_Nyoman Dhanuputra Nuratna_Dhabanker_Weekly.webm',
            'Global Sevilla|Chaos Canteen' => 'Video Gameplay/Sesi 1/30_Sebastian Theodore Kurniadi & Almeer Shaqil Narendra Pribadi & Ibrar Amran Ariyanto_Chaos Canteen_GS.mp4',
            'Global Sevilla|Last One Alive' => 'Video Gameplay/Sesi 1/32_Marco Sovinskyi Muhadi_Last One Alive_GS.mp4',
            'Global Sevilla|Helping Each Other Friend' => 'Video Gameplay/Sesi 1/34_Marshall Ryuga Prasetio & Archer Liam Panggabean_Helping Each Other Friend_GS.mp4',
            'Kinderfield|Menjaga Bumi' => 'Video Gameplay/Sesi 2/1_Shanum & Nafisah_Menjaga Bumi_Kinderfield.mp4',
            'Kinderfield|There Are so many Blueberry City' => 'Video Gameplay/Sesi 2/2_Jolie & Ezel_There Are so Many Blueberry City_Kinderfield.mp4',
            'Kinderfield|Taking Apple Until The End' => 'Video Gameplay/Sesi 2/3_Cyra & Rayhan_Taking Apple Until The End_Kinderfield.mp4',
            'Kinderfield|Messy City' => 'Video Gameplay/Sesi 2/4_Kaevan & Kai_Messy City_Kinderfield.mp4',
            'Kinderfield|God Awakening Ultimate' => 'Video Gameplay/Sesi 2/5_Leeson & Geraldi_God Awakening Ultimate_Kinderfield.mp4',
            'Kinderfield|Coin Obby' => 'Video Gameplay/Sesi 2/6_Baskara & Bramantha_Coin Obby_Kinderfield.mp4',
            'Kinderfield|Volcano Boom' => 'Video Gameplay/Sesi 2/7_Cleon & Razka_Volcano Boom_Kinderfield.mp4',
            'Kinderfield|Say Sorry' => 'Video Gameplay/Sesi 2/8_Hamizan & Athar_Say Sorry_Kinderfield.mp4',
            'Kinderfield|Waste Collector' => 'Video Gameplay/Sesi 2/9_Seno & Rhema_Waste Collector_Kinderfield.mp4',
            'Kinderfield|Honesty Animation' => 'Video Gameplay/Sesi 2/10_Asyraaf & Ben_Honesty Animation_Kinderfield.mp4',
            'Kinderfield|Keeping Promise' => 'Video Gameplay/Sesi 2/11_Adzham & Reuven_Keeping Promise_Kinderfield.mp4',
            'Kinderfield|Cube Adventure' => 'Video Gameplay/Sesi 2/12_Wildan & Kiano_Cube Adventure_Kinderfield.mp4',
            'Kinderfield|Responsible' => 'Video Gameplay/Sesi 2/13_Mitans & Yovano_Responsible_Kinderfield.mp4',
            'SMM SD|Get Health Food' => 'Video Gameplay/Sesi 2/14_Naren&Volin_Get Healthy Food_SMM.mp4',
            'SMM SD|The Honest Person Satoshi' => 'Video Gameplay/Sesi 2/15_Daneen&Friedrich_Satoshiorangjujur_SMM.mp4',
            'SMM SD|Menanam Tanaman Bersama di Rumah dan Merawatnya' => 'Video Gameplay/Sesi 2/16_Aiman&Bibash_MenanamBersama_SMM.mp4',
            'SMM SD|Yuk Pilih Sampah!' => 'Video Gameplay/Sesi 2/17_Rasyid&umarnata_yukpilihsampah_SMM.mp4',
            'SMM SD|Detektif Penunda Waktu' => 'Video Gameplay/Sesi 2/18_Krishnav&Tsmaara_DetektifPenundaWaktu_SMM.mp4',
            'SMM SD|Bolos Sekolah' => 'Video Gameplay/Sesi 2/19_Madina&Sena_BolosSekolah_SMM.mp4',
            'SMM SD|Melawan Bullyng' => 'Video Gameplay/Sesi 2/20_Lea&Faizan_MelawanBullyng_SMM.mp4',
            'SMM SMP/A|Recovery Mental Health' => 'Video Gameplay/Sesi 2/21_Shafira Qudshia Ahmad & Mufida Hana_Tema Sepihak_SMM.mp4',
            'SMM SMP/A|Timbangan Hati' => 'Video Gameplay/Sesi 2/22_Abdurrahman Ghafiqi & Fariz Azka Fazaridwan_Timbangan Hati_SMM.mp4',
            'SMM SMP/A|Bullying di Sekolah' => 'Video Gameplay/Sesi 2/23_Kaleb Alandy & Nicholas Rizky Athallah_Bullying di Sekolah_SMM.mp4',
            'SMM SMP/A|Malam Bukti' => 'Video Gameplay/Sesi 2/24_Falesha Azzahra Nagamawarni & Oscar Abraham _Malam Bukti_SMM.mp4',
            'SMM SMP/A|interjudge' => 'Video Gameplay/Sesi 2/25_Fathir Adli Gibraltar & Beau Samanjasya_interjudge_KLIS.mp4',
            "Highscope KG|Kids Who Don't Know About Being Honest" => 'Video Gameplay/Sesi 2/26_Diendra Farizki Habibie & Benedict Karel Arkananta Manurung_Resposibility_VIS.mp4',
            'Highscope KG|Train' => 'Video Gameplay/Sesi 2/27_Elan Girisha Mantik & Muhammad Lathif Adhiputro_Train_VIS.mp4',
            'Highscope KG|Creative Discipline' => 'Video Gameplay/Sesi 2/28_Davin & Jefferson _Creative Discipline_VIS.mp4',
            'KLIS|Lost And Found' => 'Video Gameplay/Sesi 2/29_Ahmad Fatih & Kenzie Destiyan Arharizz_Lost And Found_KLIS.mp4',
            'KLIS|A Little Help' => 'Video Gameplay/Sesi 2/30_Sanaya Alma, Abizard Deumar Carensa, Arvee Athafariz Devara_A Little Help_KLIS.mp4',
            'KLIS|Racing Together' => 'Video Gameplay/Sesi 2/31_Abdullah Meissa, Arshaka Tanishkala Dunya_Racing Together_KLIS.mp4',
            'KLIS|Save People from Flood' => 'Video Gameplay/Sesi 2/32_Alnair Pradipta Nurayden & Khalid Ghifari Arsyifa_Save People from Flood_KLIS.mp4',
        ];
    }

    private static function thumbnailMatches(): array
    {
        return [
            'ASB|Recycle Game' => 'thumbnail/sesi 1/1_Sakha & Zafran_ Recycle Game1_ASB.png',
            'ASB|Giving Things!' => 'thumbnail/sesi 1/2_Zano & Kenzo_MEMBERI BARANG_ASB.png',
            'ASB|Membuang sampah' => 'thumbnail/sesi 1/3_Cio & Kai_Membuang Sampah_ASB.png',
            'ASB|Mengantar Apel' => 'thumbnail/sesi 1/4_Al-Fatih & Rasyid_Mengantar Apel_ASB.png',
            'ASB|Returning' => 'thumbnail/sesi 1/5_Shaqi & Zavier_Returning_ASB.png',
            'ASB|Helping' => 'thumbnail/sesi 1/6_Rayyan & Abizar_Helping_ASB.png',
            'ASB|Intergast Sampah' => 'thumbnail/sesi 1/7_Ghina & Prinsa_Intergast Sampah_ASB.png',
            'ASB|Kamu Harus Jujur!' => 'thumbnail/sesi 1/8_Saturnus, Fatimah, Aqila_Kamu Harus Jujur_ASB.png',
            'ASB|Duo Game' => 'thumbnail/sesi 1/9_Ale & Gempi_Duo Game_ASB.png',
            'ASB|Detektif!' => 'thumbnail/sesi 1/10_BIMA,GIO, MULKI_ DETEKTIF_ASB.png',
            'ASB|Tell or Not' => 'thumbnail/sesi 1/12_Dzaki & Albi_Tell or Not_ASB.png',
            'ASB|Jujur' => 'thumbnail/sesi 1/13_Uwais & Faqih_Jujur_ASB.jpg',
            'ASB|Kembalikan Buku Teman' => 'thumbnail/sesi 1/11_Danish Agha_Kembalikan Buku Teman_ASB.png',
            'ASB|Wild Life' => 'thumbnail/sesi 1/14_Medina, Hagia, Assyifa_Wild life_ASB.png',
            'Weekly|Findmate' => 'thumbnail/sesi 1/15_Varen_Findmate_Weekly Class Innovator Sabtu.png',
            'Weekly|Help Everyone' => 'thumbnail/sesi 1/16_Shenaya_Help Everyone_Weekly Class Explorer Sabtu.png',
            'Weekly|Hewanku, Tanggung Jawabku!' => 'thumbnail/sesi 1/17_Dafi_Hewanku, Tanggung Jawabku!_Weekly Class Explorer Jum_at.png',
            'Weekly|Become Earth Savior' => 'thumbnail/sesi 1/18_Nathan & Rezel_Become Earth Savior_Weekly Class Explorer Sabtu.png',
            'Weekly|Menyelamatkan Korban Banjir' => 'thumbnail/sesi 1/19_Fia_Menyelamatkan Orang di Banjir_Weekly Class Clevio Level Explorer.png',
            'Weekly|Open World: City Square of Surabaya' => 'thumbnail/sesi 1/23. Quaan Zaidan Hilal - Open World_ City Square of Surabaya.png',
            'Weekly|The Truth Challenge' => 'thumbnail/sesi 1/24_Kamalei Anjalendran Binar S._The Truth Challenge_Weekly.png',
            'Weekly|Dhabanker' => 'thumbnail/sesi 1/25_Nyoman Dhanuputra Nuratna_Dhabanker_Weekly.png',
            'Weekly|Robot Cleaner' => 'thumbnail/sesi 1/26_Kai Muhammad Aelfar_Robot Cleaner_Weekly Class Innvoator Jumat.png',
            'Weekly|Ocean Hero' => 'thumbnail/sesi 1/27_Elsa Zahra Aruna Sakhi_Ocean Hero_Weekly Class Creator Sabtu.png',
            'Weekly|Basketball Battle' => 'thumbnail/sesi 1/28_Ahmad Faqih_Basketball Battle_Weekly Class Creator Sabtu.png',
            'Global Sevilla|Chaos Canteen' => 'thumbnail/sesi 1/30_Sebastian Theodore Kurniadi & Almeer Shaqil Narendra Pribadi & Ibrar Amran Ariyanto_Chaos Canteen_GS.png',
            'Global Sevilla|Last One Alive' => 'thumbnail/sesi 1/32_Marco Sovinskyi Muhadi_Last One Alive_GS.png',
            'Global Sevilla|Helping Each Other Friend' => 'thumbnail/sesi 1/34_Marshall Ryuga Prasetio & Archer Liam Panggabean_Helping Each Other Friend_GS.png',
            'Kinderfield|Menjaga Bumi' => 'thumbnail/sesi 2/1_Shanum & Nafisah_Menjaga Bumi_Kinderfield.png',
            'Kinderfield|There Are so many Blueberry City' => 'thumbnail/sesi 2/2_Jolie & Ezel_There Are so Many Blueberry City_Kinderfield.png',
            'Kinderfield|Taking Apple Until The End' => 'thumbnail/sesi 2/3_Cyra & Rayhan_Taking Apple Until The End_Kinderfield.png',
            'Kinderfield|Messy City' => 'thumbnail/sesi 2/4_Kaevan & Kai_Messy City_Kinderfield.png',
            'Kinderfield|God Awakening Ultimate' => 'thumbnail/sesi 2/5_Leeson & Geraldi_God Awakening Ultimate_Kinderfield.png',
            'Kinderfield|Coin Obby' => 'thumbnail/sesi 2/6_Baskara & Bramantha_Coin Obby_Kinderfield.png',
            'Kinderfield|Volcano Boom' => 'thumbnail/sesi 2/7_Cleon & Razka_Volcano Boom_Kinderfield.png',
            'Kinderfield|Say Sorry' => 'thumbnail/sesi 2/8_Hamizan & Athar_Say Sorry_Kinderfield.png',
            'Kinderfield|Waste Collector' => 'thumbnail/sesi 2/9_Seno & Rhema_Waste Collector_Kinderfield.png',
            'Kinderfield|Honesty Animation' => 'thumbnail/sesi 2/10_Asyraaf & Ben_Honesty Animation_Kinderfield.png',
            'Kinderfield|Keeping Promise' => 'thumbnail/sesi 2/11_Adzham & Reuven_Keeping Promise_Kinderfield.png',
            'Kinderfield|Cube Adventure' => 'thumbnail/sesi 2/12_Wildan & Kiano_Cube Adventure_Kinderfield.png',
            'Kinderfield|Responsible' => 'thumbnail/sesi 2/13_Mitans & Yovano_Responsible_Kinderfield.png',
            'SMM SD|Get Health Food' => 'thumbnail/sesi 2/14_Naren&Volin_Get Healthy Food_SMM.png',
            'SMM SD|The Honest Person Satoshi' => 'thumbnail/sesi 2/15_Daneen&Friedrich_Satoshiorangjujur_SMM.png',
            'SMM SD|Menanam Tanaman Bersama di Rumah dan Merawatnya' => 'thumbnail/sesi 2/16_Aiman&Bibash_MenanamBersama_SMM.png',
            'SMM SD|Yuk Pilih Sampah!' => 'thumbnail/sesi 2/17_Rasyid&umarnata_yukpilihsampah_SMM.png',
            'SMM SD|Detektif Penunda Waktu' => 'thumbnail/sesi 2/18_Krishnav&Tsmaara_DetektifPenundaWaktu_SMM.png',
            'SMM SD|Bolos Sekolah' => 'thumbnail/sesi 2/19_Madina&Sena_BolosSekolah_SMM.png',
            'SMM SD|Melawan Bullyng' => 'thumbnail/sesi 2/20_Lea&Faizan_MelawanBullyng_SMM.png',
            'SMM SMP/A|Recovery Mental Health' => 'thumbnail/sesi 2/21_Shafira Qudshia Ahmad & Mufida Hana_Tema Sepihak_SMM.png',
            'SMM SMP/A|Timbangan Hati' => 'thumbnail/sesi 2/22_Abdurrahman Ghafiqi & Fariz Azka Fazaridwan_Timbangan Hati_SMM.png',
            'SMM SMP/A|Bullying di Sekolah' => 'thumbnail/sesi 2/23_Kaleb Alandy & Nicholas Rizky Athallah_Bullying di Sekolah_SMM.png',
            'SMM SMP/A|Malam Bukti' => 'thumbnail/sesi 2/24_Falesha Azzahra Nagamawarni & Oscar Abraham _Malam Bukti_SMM.png',
            'SMM SMP/A|interjudge' => 'thumbnail/sesi 2/25_Fathir Adli Gibraltar & Beau Samanjasya_interjudge_KLIS.png',
            "Highscope KG|Kids Who Don't Know About Being Honest" => 'thumbnail/sesi 2/26_Diendra Farizki Habibie & Benedict Karel Arkananta Manurung_Resposibility_VIS.mcworld.png',
            'Highscope KG|Train' => 'thumbnail/sesi 2/27_Elan Girisha Mantik & Muhammad Lathif Adhiputro_Train_VIS.png',
            'Highscope KG|Creative Discipline' => 'thumbnail/sesi 2/28_Davin & Jefferson _Creative Discipline_VIS.png',
            'KLIS|Lost And Found' => 'thumbnail/sesi 2/29_Ahmad Fatih & Kenzie Destiyan Arharizz_Lost And Found_KLIS.png',
            'KLIS|A Little Help' => 'thumbnail/sesi 2/30_Sanaya Alma, Abizard Deumar Carensa, Arvee Athafariz Devara_A Little Help_KLIS.png',
            'KLIS|Racing Together' => 'thumbnail/sesi 2/31_Abdullah Meissa, Arshaka Tanishkala Dunya_Racing Together_KLIS.png',
            'KLIS|Save People from Flood' => 'thumbnail/sesi 2/32_Alnair Pradipta Nurayden & Khalid Ghifari Arsyifa_Save People from Flood_KLIS.png',
        ];
    }
}
