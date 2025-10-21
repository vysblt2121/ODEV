<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnketController extends Controller
{
    public function kaydet(Request $request)
    {
        $alanlar = [];
        for ($i = 1; $i <= 40; $i++) {
            $alanlar[] = 'alan_' . $i;
        }

        $hatalar = [];

        foreach ($alanlar as $index => $alan) {
            $deger = $request->input($alan);

            // Boş alan kontrolü
            if (is_null($deger) || (is_string($deger) && trim($deger) === '') || (is_array($deger) && count($deger) === 0)) {
                if ($index == 0) $hatalar[$alan] = 'Adınız Soyadınız alanı boş bırakılamaz.';
                elseif ($index == 1) $hatalar[$alan] = 'Email alanı boş bırakılamaz.';
                elseif ($index == 2) $hatalar[$alan] = 'Telefon alanı boş bırakılamaz.';
                else $hatalar[$alan] = 'Bu alan boş bırakılamaz.';
            } else {
                // Email format kontrolü
                if ($index == 1 && !filter_var($deger, FILTER_VALIDATE_EMAIL)) {
                    $hatalar[$alan] = 'Geçerli bir email girin.';
                }

                // Telefon format kontrolü
                if ($index == 2 && !preg_match('/^[0-9]+$/', $deger)) {
                    $hatalar[$alan] = 'Telefon sadece rakamlardan oluşmalıdır.';
                }
            }
        }

        if (count($hatalar) > 0) {
            return back()->withInput()->withErrors($hatalar);
        }

        return back()->with('success', 'Başvuru başarıyla gönderildi!');
    }
}
