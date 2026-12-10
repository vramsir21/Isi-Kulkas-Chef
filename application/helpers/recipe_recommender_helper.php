<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('get_local_recipe_catalog'))
{
    function get_local_recipe_catalog()
    {
        return array(
            array(
                'kode' => 'tumis-bayam-ayam',
                'nama' => 'Tumis Bayam Dada Ayam Bawang Putih',
                'kategori' => 'Lauk & Sayur Sehat',
                'waktu_menit' => 15,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Bayam Segar', 'keywords' => array('bayam')),
                    array('label' => 'Dada Ayam Fillet', 'keywords' => array('ayam', 'dada ayam')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                ),
                'bahan_opsional' => array('Bawang Merah', 'Tomat Merah'),
                'langkah' => array(
                    'Cuci bersih bayam dan potong dada ayam dadu kecil.',
                    'Tumis bawang putih cincang hingga harum, masukkan potongan ayam sampai berubah warna.',
                    'Masukkan bayam, tambahkan sedikit air, garam, dan lada, masak 2 menit hingga layu.',
                ),
                'tips' => 'Masak cepat dengan api besar agar bayam tetap hijau segar.',
            ),
            array(
                'kode' => 'tahu-tumis-kecap',
                'nama' => 'Tahu Putih Tumis Kecap Bawang',
                'kategori' => 'Lauk Harian',
                'waktu_menit' => 15,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Tahu Putih', 'keywords' => array('tahu')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                    array('label' => 'Kecap Manis', 'keywords' => array('kecap')),
                ),
                'bahan_opsional' => array('Tomat Merah', 'Cabai'),
                'langkah' => array(
                    'Potong tahu putih bentuk dadu lalu goreng setengah matang.',
                    'Tumis irisan bawang merah dan bawang putih hingga harum.',
                    'Masukkan tahu, kecap manis, dan sedikit air, aduk rata hingga bumbu meresap.',
                ),
                'tips' => 'Cocok untuk mengolah tahu yang mendekati batas simpan.',
            ),
            array(
                'kode' => 'sayur-bening-bayam',
                'nama' => 'Sayur Bening Bayam Wortel',
                'kategori' => 'Sup & Sayur Berkuah',
                'waktu_menit' => 12,
                'porsi' => 3,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Bayam Segar', 'keywords' => array('bayam')),
                    array('label' => 'Wortel', 'keywords' => array('wortel')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                ),
                'bahan_opsional' => array('Tomat Merah'),
                'langkah' => array(
                    'Didihkan air bersama irisan bawang merah.',
                    'Masukkan potongan wortel hingga setengah empuk.',
                    'Tambahkan bayam, garam, dan sedikit gula, masak sebentar lalu angkat.',
                ),
                'tips' => 'Jangan memasak bayam terlalu lama agar nutrisinya terjaga.',
            ),
            array(
                'kode' => 'telur-dadar-tomat',
                'nama' => 'Telur Dadar Bawang Tomat',
                'kategori' => 'Sarapan Cepat',
                'waktu_menit' => 10,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Telur Ayam', 'keywords' => array('telur')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                    array('label' => 'Tomat Merah', 'keywords' => array('tomat')),
                ),
                'bahan_opsional' => array('Bawang Putih', 'Daun Bawang'),
                'langkah' => array(
                    'Kocok telur bersama irisan bawang merah, tomat dadu kecil, dan garam.',
                    'Panaskan sedikit minyak di wajan datar.',
                    'Tuang adonan telur dan masak hingga kedua sisi matang keemasan.',
                ),
                'tips' => 'Tambahkan sedikit air atau susu agar tekstur telur lebih lembut.',
            ),
            array(
                'kode' => 'ayam-suwir-kecap',
                'nama' => 'Ayam Masak Kecap Bawang',
                'kategori' => 'Lauk Utama',
                'waktu_menit' => 25,
                'porsi' => 3,
                'tingkat' => 'Sedang',
                'bahan_wajib' => array(
                    array('label' => 'Dada Ayam Fillet', 'keywords' => array('ayam')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                    array('label' => 'Kecap Manis', 'keywords' => array('kecap')),
                ),
                'bahan_opsional' => array('Tomat Merah', 'Wortel'),
                'langkah' => array(
                    'Tumis bawang merah dan bawang putih hingga harum.',
                    'Masukkan potongan ayam, aduk hingga berubah warna.',
                    'Tuang kecap manis dan air secukupnya, masak hingga kuah mengental.',
                ),
                'tips' => 'Tambahkan irisan tomat di akhir untuk rasa segar.',
            ),
            array(
                'kode' => 'tempe-orak-arik',
                'nama' => 'Orek Tempe Bawang Kecap',
                'kategori' => 'Lauk Ekonomis',
                'waktu_menit' => 15,
                'porsi' => 3,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Tempe Kedelai', 'keywords' => array('tempe')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                    array('label' => 'Kecap Manis', 'keywords' => array('kecap')),
                ),
                'bahan_opsional' => array('Tomat Merah'),
                'langkah' => array(
                    'Potong tempe dadu kecil lalu goreng hingga agak kering.',
                    'Tumis bawang merah dan bawang putih sampai wangi.',
                    'Masukkan tempe dan kecap manis, aduk rata hingga meresap.',
                ),
                'tips' => 'Bisa disimpan untuk lauk pendamping makan siang.',
            ),
            array(
                'kode' => 'sup-ayam-wortel',
                'nama' => 'Sup Ayam Wortel Hangat',
                'kategori' => 'Sup & Berkuah',
                'waktu_menit' => 25,
                'porsi' => 3,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Dada Ayam Fillet', 'keywords' => array('ayam')),
                    array('label' => 'Wortel', 'keywords' => array('wortel')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                    array('label' => 'Tomat Merah', 'keywords' => array('tomat')),
                ),
                'bahan_opsional' => array('Bawang Merah', 'Bayam Segar'),
                'langkah' => array(
                    'Rebus potongan ayam dengan bawang putih geprek hingga keluar kaldu.',
                    'Masukkan irisan wortel dan masak hingga empuk.',
                    'Tambahkan potongan tomat, garam, dan merica sebelum diangkat.',
                ),
                'tips' => 'Cocok untuk menghabiskan stok ayam dan wortel sekaligus.',
            ),
            array(
                'kode' => 'tahu-telur-orak-arik',
                'nama' => 'Orak-Arik Tahu Telur Sayur',
                'kategori' => 'Lauk Praktis',
                'waktu_menit' => 12,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Tahu Putih', 'keywords' => array('tahu')),
                    array('label' => 'Telur Ayam', 'keywords' => array('telur')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                ),
                'bahan_opsional' => array('Wortel', 'Bayam Segar'),
                'langkah' => array(
                    'Hancurkan tahu putih kasar.',
                    'Tumis bawang putih, masukkan telur dan buat orak-arik.',
                    'Masukkan tahu dan sayuran cincang, beri garam dan lada, masak hingga matang.',
                ),
                'tips' => 'Menu tinggi protein dalam waktu kurang dari 15 menit.',
            ),
            array(
                'kode' => 'tumis-wortel-telur',
                'nama' => 'Tumis Wortel Orak-Arik Telur',
                'kategori' => 'Sayuran',
                'waktu_menit' => 12,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Wortel', 'keywords' => array('wortel')),
                    array('label' => 'Telur Ayam', 'keywords' => array('telur')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                ),
                'bahan_opsional' => array('Bawang Merah'),
                'langkah' => array(
                    'Serut atau iris tipis korek api wortel.',
                    'Tumis bawang putih, masukkan telur lalu orak-arik.',
                    'Masukkan wortel dan sedikit air, masak hingga wortel renyah matang.',
                ),
                'tips' => 'Iris wortel tipis agar cepat matang merata.',
            ),
            array(
                'kode' => 'tempe-tahu-bacem-ringkas',
                'nama' => 'Tumis Tempe Tahu Bawang Tomat',
                'kategori' => 'Lauk Harian',
                'waktu_menit' => 18,
                'porsi' => 3,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Tempe Kedelai', 'keywords' => array('tempe')),
                    array('label' => 'Tahu Putih', 'keywords' => array('tahu')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                    array('label' => 'Tomat Merah', 'keywords' => array('tomat')),
                ),
                'bahan_opsional' => array('Bawang Putih', 'Kecap Manis'),
                'langkah' => array(
                    'Potong dadu tempe dan tahu lalu goreng sebentar.',
                    'Tumis irisan bawang merah dan tomat hingga layu.',
                    'Masukkan tempe dan tahu, bumbui garam dan sedikit kecap, aduk rata.',
                ),
                'tips' => 'Menggabungkan dua bahan protein nabati yang cepat habis masa simpannya.',
            ),
            array(
                'kode' => 'telur-ceplok-kecap',
                'nama' => 'Telur Ceplok Masak Kecap',
                'kategori' => 'Lauk Cepat',
                'waktu_menit' => 10,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Telur Ayam', 'keywords' => array('telur')),
                    array('label' => 'Bawang Merah', 'keywords' => array('bawang merah')),
                    array('label' => 'Kecap Manis', 'keywords' => array('kecap')),
                ),
                'bahan_opsional' => array('Bawang Putih', 'Tomat Merah'),
                'langkah' => array(
                    'Goreng telur mata sapi satu per satu lalu sisihkan.',
                    'Tumis irisan bawang merah hingga harum, masukkan kecap manis dan sedikit air.',
                    'Masukkan telur ceplok, masak sebentar hingga bumbu menyelimuti telur.',
                ),
                'tips' => 'Sajikan hangat dengan nasi putih.',
            ),
            array(
                'kode' => 'sambal-goreng-tempe',
                'nama' => 'Tumis Tempe Tomat Bawang',
                'kategori' => 'Lauk Harian',
                'waktu_menit' => 15,
                'porsi' => 2,
                'tingkat' => 'Mudah',
                'bahan_wajib' => array(
                    array('label' => 'Tempe Kedelai', 'keywords' => array('tempe')),
                    array('label' => 'Tomat Merah', 'keywords' => array('tomat')),
                    array('label' => 'Bawang Putih', 'keywords' => array('bawang putih')),
                ),
                'bahan_opsional' => array('Bawang Merah'),
                'langkah' => array(
                    'Iris tempe tipis atau dadu lalu goreng hingga keemasan.',
                    'Tumis bawang putih dan tomat cincang hingga lembut.',
                    'Masukkan tempe dan aduk rata dengan garam serta sedikit gula.',
                ),
                'tips' => 'Tomat memberi rasa segar alami tanpa perlu banyak saus.',
            ),
        );
    }
}

if (!function_exists('recommend_recipes_from_fridge'))
{
    function recommend_recipes_from_fridge(array $bahan_list, array $filters = array())
    {
        $catalog = get_local_recipe_catalog();
        $mode = isset($filters['mode']) ? (string)$filters['mode'] : 'semua';
        $keyword = isset($filters['q']) ? strtolower(trim((string)$filters['q'])) : '';

        $results = array();
        foreach ($catalog as $recipe)
        {
            if ($keyword !== '')
            {
                $haystack = strtolower($recipe['nama'] . ' ' . $recipe['kategori']);
                if (strpos($haystack, $keyword) === false)
                {
                    continue;
                }
            }

            $matched = array();
            $missing = array();
            $expiring_used_count = 0;
            $urgency_bonus = 0;

            foreach ($recipe['bahan_wajib'] as $req)
            {
                $found_bahan = null;
                foreach ($bahan_list as $b)
                {
                    $nama_lower = strtolower((string)$b->nama);
                    foreach ($req['keywords'] as $kw)
                    {
                        if (strpos($nama_lower, strtolower($kw)) !== false)
                        {
                            $found_bahan = $b;
                            break 2;
                        }
                    }
                }

                if ($found_bahan !== null)
                {
                    $sisa_hari = hitung_hari_kedaluwarsa($found_bahan->tanggal_kedaluwarsa);
                    $is_expiring = ($sisa_hari !== null && $sisa_hari >= 0 && $sisa_hari <= 2);
                    if ($is_expiring)
                    {
                        $expiring_used_count++;
                        $urgency_bonus += (3 - $sisa_hari) * 20;
                    }

                    $matched[] = array(
                        'label' => $req['label'],
                        'nama_kulkas' => format_title_text($found_bahan->nama),
                        'stok_text' => format_qty($found_bahan->stok) . ' ' . $found_bahan->satuan,
                        'sisa_hari' => $sisa_hari,
                        'is_expiring' => $is_expiring,
                    );
                }
                else
                {
                    $missing[] = $req['label'];
                }
            }

            $total_req = count($recipe['bahan_wajib']);
            $match_count = count($matched);
            $match_percent = $total_req > 0 ? (int)round(($match_count / $total_req) * 100) : 0;

            if ($mode === 'siap_masak' && $match_percent < 100)
            {
                continue;
            }
            if ($mode === 'prioritas' && $expiring_used_count === 0)
            {
                continue;
            }

            $skor_akhir = $match_percent + $urgency_bonus;

            $results[] = array(
                'kode' => $recipe['kode'],
                'nama' => $recipe['nama'],
                'kategori' => $recipe['kategori'],
                'waktu_menit' => $recipe['waktu_menit'],
                'porsi' => $recipe['porsi'],
                'tingkat' => $recipe['tingkat'],
                'matched_items' => $matched,
                'missing_items' => $missing,
                'bahan_opsional' => $recipe['bahan_opsional'],
                'langkah' => $recipe['langkah'],
                'tips' => $recipe['tips'],
                'expiring_used_count' => $expiring_used_count,
                'match_percent' => $match_percent,
                'skor_akhir' => $skor_akhir,
            );
        }

        usort($results, function ($a, $b)
        {
            if ($a['skor_akhir'] !== $b['skor_akhir'])
            {
                return ($b['skor_akhir'] <=> $a['skor_akhir']);
            }
            return ($b['match_percent'] <=> $a['match_percent']);
        });

        return $results;
    }
}

if (!function_exists('request_ai_recipe_suggestions'))
{
    function request_ai_recipe_suggestions(array $bahan_list, $preferensi = '')
    {
        $api_key = defined('AI_API_KEY') ? trim((string)AI_API_KEY) : '';
        $api_url = defined('AI_API_URL') ? trim((string)AI_API_URL) : 'https://api.openai.com/v1/chat/completions';
        $model = defined('AI_MODEL') ? trim((string)AI_MODEL) : 'gpt-4o-mini';

        if ($api_key === '')
        {
            return array(
                'status' => false,
                'configured' => false,
                'message' => 'Integrasi AI opsional belum dikonfigurasi (AI_API_KEY pada .env masih kosong). Gunakan rekomendasi resep lokal yang sudah aktif.',
                'recipes' => array(),
            );
        }

        if (!function_exists('curl_init'))
        {
            return array(
                'status' => false,
                'configured' => true,
                'message' => 'Ekstensi PHP cURL tidak tersedia di server.',
                'recipes' => array(),
            );
        }

        $daftar_bahan = array();
        foreach ($bahan_list as $b)
        {
            $sisa = hitung_hari_kedaluwarsa($b->tanggal_kedaluwarsa);
            $ket_exp = ($sisa !== null && $sisa <= 2) ? ' [PRIORITAS: ' . $sisa . ' hari lagi kedaluwarsa]' : '';
            $daftar_bahan[] = $b->nama . ' (' . format_qty($b->stok) . ' ' . $b->satuan . ')' . $ket_exp;
        }

        $prompt = "Berdasarkan bahan kulkas berikut: " . implode(', ', $daftar_bahan) . ". ";
        if (trim((string)$preferensi) !== '')
        {
            $prompt .= "Preferensi pengguna: " . trim((string)$preferensi) . ". ";
        }
        $prompt .= "Berikan 3 rekomendasi resep masakan rumahan Indonesia yang memprioritaskan bahan yang hampir kedaluwarsa. Jawab dalam format JSON array berisi objek dengan key: nama, waktu_menit, bahan_utama (array string), langkah (array string).";

        $body = json_encode(array(
            'model' => $model,
            'messages' => array(
                array('role' => 'system', 'content' => 'Anda adalah asisten chef dapur rumah tangga yang menjawab ringkas dalam JSON valid berbahasa Indonesia.'),
                array('role' => 'user', 'content' => $prompt),
            ),
            'temperature' => 0.6,
        ));

        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key,
        ));

        $response = curl_exec($ch);
        $http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_err = curl_error($ch);
        curl_close($ch);

        if ($response === false || $http_code >= 400)
        {
            return array(
                'status' => false,
                'configured' => true,
                'message' => 'Gagal menghubungi layanan AI (' . ($curl_err !== '' ? $curl_err : 'HTTP ' . $http_code) . ').',
                'recipes' => array(),
            );
        }

        $decoded = json_decode($response, true);
        $content = isset($decoded['choices'][0]['message']['content']) ? $decoded['choices'][0]['message']['content'] : '';
        $parsed_recipes = json_decode($content, true);

        if (!is_array($parsed_recipes))
        {
            return array(
                'status' => true,
                'configured' => true,
                'message' => 'Saran AI diterima (teks).',
                'raw_text' => $content,
                'recipes' => array(),
            );
        }

        return array(
            'status' => true,
            'configured' => true,
            'message' => 'Saran resep AI berhasil dibuat.',
            'recipes' => $parsed_recipes,
        );
    }
}
