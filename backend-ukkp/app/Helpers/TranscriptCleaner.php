<?php

namespace App\Helpers;

/**
 * TranscriptCleaner
 *
 * Helper untuk pembersihan transkrip khotbah agar netral dan informatif
 * tanpa sudut pandang orang pertama (pembicara), menjaga inti doktrin/pesan.
 */
class TranscriptCleaner
{
    /**
     * Bersihkan transkrip menjadi narasi netral untuk pembaca.
     *
     * - Hilangkan kata ganti orang pertama (saya, aku, gue)
     * - Ubah frasa pembuka yang bersifat "pembicara ke audiens" menjadi naratif objektif
     * - Jaga kelancaran kalimat dan tidak mengubah inti pesan
     *
     * @param string $raw Original transcript
     * @return string Cleaned transcript suitable for `transkrip_awal`
     */
    public static function neutralize(string $raw): string
    {
        $text = $raw;

        // Normalisasi whitespace
        $text = preg_replace('/\r\n|\r|\n/', "\n", $text);
        $text = preg_replace('/\t+/', ' ', $text);
        $text = preg_replace('/[ ]{2,}/', ' ', $text);

        // 1) Hilangkan kata ganti orang pertama yang umum (kasar namun efektif)
        //    Hindari menyentuh kata di tengah kata dengan word boundaries
        $pronouns = [
            '\\bsaya\\b', '\\baku\\b', '\\bgue\\b',
            '\\baku\\-\\b', // variasi tidak umum
        ];
        $text = preg_replace('/(' . implode('|', $pronouns) . ')/iu', '', $text);

        // 2) Pola frasa pembuka khas pembicara → ubah ke narasi objektif
        //    Contoh: "Hari ini saya akan menyampaikan ..." → "Penyampaian Firman Tuhan kali ini menekankan ..."
        $patterns = [
            // "saya berkata", "aku berkata", "saya ingin membagikan", dll.
            '/\\b(saya|aku|gue) (berkata|percaya|ingin membagikan|akan menyampaikan|mau menyampaikan|hendak menyampaikan)\\b/iu' => 'penyampaian ini menekankan',
            '/\\bhari ini (saya|aku|gue) (akan|ingin|mau) (menyampaikan|membagikan)\\b/iu' => 'penyampaian firman Tuhan kali ini menekankan',
            '/\\bdalam khotbah ini (saya|aku|gue) (ingin|akan)\\b/iu' => 'dalam khotbah ini ditekankan',
            '/\\bmenurut (saya|aku|gue)\\b/iu' => 'ditekankan bahwa',
            '/\\baku percaya\\b/iu' => 'ditekankan bahwa',
            '/\\bsaya percaya\\b/iu' => 'ditekankan bahwa',
            '/\\bsaya ingin\\b/iu' => 'disampaikan bahwa',
        ];
        foreach ($patterns as $regex => $replacement) {
            $text = preg_replace($regex, $replacement, $text);
        }

        // 3) Mengubah beberapa pola "pembicara → audiens" menjadi bentuk informatif
        $speakerToAudience = [
            '/\\bmarilah (kita|saudara\\-saudari|jemaat)\\b/iu' => 'dianjurkan untuk',
            '/\\bsaudara\\-saudari\\b/iu' => 'jemaat',
            '/\\bjemaat sekalian\\b/iu' => 'jemaat',
            '/\\bperhatikanlah\\b/iu' => 'perlu diperhatikan bahwa',
            '/\\bperkenankan (saya|aku)\\b/iu' => 'disampaikan bahwa',
        ];
        foreach ($speakerToAudience as $regex => $replacement) {
            $text = preg_replace($regex, $replacement, $text);
        }

        // 4) Rapikan spasi berlebih akibat penghapusan kata
        $text = preg_replace('/[ ]{2,}/', ' ', $text);
        $text = preg_replace('/(^\s+|\s+$)/m', '', $text); // trim tiap baris

        // 5) Penyesuaian kalimat yang kehilangan subjek — sangat heuristik
        //    Jika sebuah kalimat diawali koma/konjungsi, kita coba lunakkan.
        $sentences = preg_split('/(?<=[\.\!\?])\s+/', $text);
        $sentences = array_map(function ($s) {
            $trim = trim($s);
            if ($trim === '') return '';
            // Jika awal kalimat adalah "dan", "lalu", coba ubah menjadi lebih informatif.
            if (preg_match('/^(dan|lalu|kemudian)\b/iu', $trim)) {
                $trim = preg_replace('/^(dan|lalu|kemudian)\b/iu', 'selanjutnya', $trim, 1);
            }
            return $trim;
        }, $sentences);
        $text = implode(' ', array_filter($sentences));

        return $text;
    }
}
