<?php

// app/Http/Controllers/BasvuruController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BasvuruController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':attribute alanı zorunludur.',
            'email' => 'Geçerli bir :attribute giriniz.',
            'numeric' => ':attribute sadece rakamlardan oluşmalıdır.',
            'digits' => ':attribute :digits haneli olmalıdır.',
            'max' => ':attribute en fazla :max karakter olmalıdır.',
            'min' => ':attribute en az :min karakter olmalıdır.',
            'date' => ':attribute geçerli bir tarih olmalıdır.',
            'image' => ':attribute geçerli bir resim olmalıdır.',
            'mimes' => ':attribute sadece :values uzantılı olabilir.',
            'accepted' => ':attribute kutusunu işaretlemelisiniz.',
            'between' => ':attribute :min ile :max arasında olmalıdır.',
            'regex' => ':attribute geçersiz formatta.',
        ];

        $validated = $request->validate([
            'ad' => 'required|string|max:255',
            'soyad' => 'required|string|max:255',
            'dogum_tarihi' => 'required|date',
            'cinsiyet' => 'required',
            'profil_fotografi' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'email' => 'required|email',
            'telefon' => 'required|regex:/^[0-9+\-\s]+$/|min:10|max:20',
            'adres' => 'required|string|max:500',
            'il' => 'required|string',
            'posta_kodu' => 'required|numeric',
            'okul' => 'required|string|max:255',
            'mezuniyet_yili' => 'required|digits:4',
            'egitim_seviyesi' => 'required|string',
            'ortalama' => 'required|numeric|between:0,4',
            'diller' => 'required|string|max:255',
            'firma' => 'required|string|max:255',
            'gorev' => 'required|string|max:255',
            'calisma_suresi' => 'required|string|max:50',
            'ayrilma_nedeni' => 'required|string|max:500',
            'referans' => 'required|string|max:255',
            'bilgisayar_seviyesi' => 'required|string',
            'office' => 'required|string',
            'ehliyet' => 'required|string|max:20',
            'seyahat_engeli' => 'required|string',
            'takim_seviyesi' => 'required|numeric|min:1|max:5',
            'guclu_yon' => 'required|string|max:255',
            'gelistir_yon' => 'required|string|max:255',
            'hobiler' => 'required|string|max:500',
            'renk' => 'required|string|size:7',
            'mulakat_saati' => 'required',
            'sigara' => 'required|string',
            'vardiya' => 'required|string',
            'maas' => 'required|numeric|min:0',
            'pozisyon' => 'required|string|max:255',
            'calisma_sekli' => 'required|array|min:1',
            'bilgi_kaynagi' => 'required|string',
            'pozisyona_uygunluk' => 'required|string|max:255',
            'baska_firma' => 'required|string',
            'basvuru_tarihi' => 'required|date',
            'onay' => 'accepted',
        ], $messages, [
            'ad' => 'Ad',
            'soyad' => 'Soyad',
            'dogum_tarihi' => 'Doğum tarihi',
            'cinsiyet' => 'Cinsiyet',
            'profil_fotografi' => 'Profil fotoğrafı',
            'email' => 'E-posta',
            'telefon' => 'Telefon',
            'adres' => 'Adres',
            'il' => 'İl',
            'posta_kodu' => 'Posta kodu',
            'okul' => 'Okul',
            'mezuniyet_yili' => 'Mezuniyet yılı',
            'egitim_seviyesi' => 'Eğitim seviyesi',
            'ortalama' => 'Ortalama',
            'diller' => 'Yabancı diller',
            'firma' => 'Firma',
            'gorev' => 'Görev',
            'calisma_suresi' => 'Çalışma süresi',
            'ayrilma_nedeni' => 'Ayrılma nedeni',
            'referans' => 'Referans kişi',
            'bilgisayar_seviyesi' => 'Bilgisayar seviyesi',
            'office' => 'MS Office kullanımı',
            'ehliyet' => 'Ehliyet',
            'seyahat_engeli' => 'Seyahat engeli',
            'takim_seviyesi' => 'Takım çalışması seviyesi',
            'guclu_yon' => 'En güçlü yön',
            'gelistir_yon' => 'Geliştirmek istediğiniz yön',
            'hobiler' => 'Hobiler',
            'renk' => 'Renk tercihi',
            'mulakat_saati' => 'Mülakat saati',
            'sigara' => 'Sigara kullanımı',
            'vardiya' => 'Vardiya durumu',
            'maas' => 'Maaş beklentisi',
            'pozisyon' => 'Pozisyon',
            'calisma_sekli' => 'Çalışma şekli',
            'bilgi_kaynagi' => 'Bilgi kaynağı',
            'pozisyona_uygunluk' => 'Pozisyona uygunluk',
            'baska_firma' => 'Başka firma',
            'basvuru_tarihi' => 'Başvuru tarihi',
            'onay' => 'Onay kutusu',
        ]);

        // Başarılı ise aynı sayfaya döner ve mesaj gösterir
        return redirect()->back()->with('success', 'Başvurunuz başarıyla gönderildi.');
    }

}

