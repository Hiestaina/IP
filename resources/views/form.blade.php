@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>İş Başvuru Formu</title>
    <link href="https://getbootstrap.com/docs/4.4/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/beko.jpg') }}" type="image/png">



    <style>
        body { background-color: #f8f9fa; }
        .form-section { margin-bottom: 2rem; }
        .form-section h5 {
            border-bottom: 2px solid #007bff;
            padding-bottom: .5rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="bg-light">
<div class="container">
    <div class="py-5 text-center">
        <img class="d-block mx-auto mb-4" src="{{ asset('images/beko.jpg') }}" width="72" height="72" alt="Beko">
        <h2>İş Başvuru Formu</h2>
        <p class="lead">Lütfen tüm alanları eksiksiz doldurunuz.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('basvuru.gonder') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf

                <!-- 1–5: Kişisel Bilgiler -->
                <div class="form-section">
                    <h5>1. Kişisel Bilgiler</h5>
                    <div class="form-group">
                        <label>1. Adınız</label>
                        <input type="text" name="ad" class="form-control @error('ad') is-invalid @enderror" value="{{ old('ad') }}">
                        @error('ad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>2. Soyadınız</label>
                        <input type="text" name="soyad" class="form-control @error('soyad') is-invalid @enderror" value="{{ old('soyad') }}">
                        @error('soyad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>3. Doğum Tarihi</label>
                        <input type="date" name="dogum_tarihi" class="form-control @error('dogum_tarihi') is-invalid @enderror" value="{{ old('dogum_tarihi') }}">
                        @error('dogum_tarihi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>4. Cinsiyetiniz</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('cinsiyet') is-invalid @enderror" type="radio" name="cinsiyet" value="erkek" {{ old('cinsiyet')=='erkek' ? 'checked' : '' }}>
                            <label class="form-check-label">Erkek</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('cinsiyet') is-invalid @enderror" type="radio" name="cinsiyet" value="kadin" {{ old('cinsiyet')=='kadin' ? 'checked' : '' }}>
                            <label class="form-check-label">Kadın</label>
                        </div>
                        @error('cinsiyet') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>5. Profil Fotoğrafı</label>
                        <input type="file" name="profil_fotografi" class="form-control-file @error('profil_fotografi') is-invalid @enderror">
                        @error('profil_fotografi') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- 6–10: İletişim Bilgileri -->
                <div class="form-section">
                    <h5>2. İletişim Bilgileri</h5>

                    <div class="form-group">
                        <label>6. E-posta</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>7. Telefon</label>
                        <input type="tel" name="telefon" class="form-control @error('telefon') is-invalid @enderror" value="{{ old('telefon') }}">
                        @error('telefon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>8. Adres</label>
                        <textarea name="adres" class="form-control @error('adres') is-invalid @enderror" rows="2">{{ old('adres') }}</textarea>
                        @error('adres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>9. İl</label>
                        <select name="il" class="form-control @error('il') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="İstanbul" {{ old('il')=='İstanbul' ? 'selected' : '' }}>İstanbul</option>
                            <option value="Ankara" {{ old('il')=='Ankara' ? 'selected' : '' }}>Ankara</option>
                            <option value="İzmir" {{ old('il')=='İzmir' ? 'selected' : '' }}>İzmir</option>
                            <option value="Bursa" {{ old('il')=='Bursa' ? 'selected' : '' }}>Bursa</option>
                        </select>
                        @error('il') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>10. Posta Kodu</label>
                        <input type="number" name="posta_kodu" class="form-control @error('posta_kodu') is-invalid @enderror" value="{{ old('posta_kodu') }}">
                        @error('posta_kodu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- 11–15: Eğitim -->
                <div class="form-section">
                    <h5>3. Eğitim Bilgileri</h5>

                    <div class="form-group">
                        <label>11. Son Mezun Okul</label>
                        <input type="text" name="okul" class="form-control @error('okul') is-invalid @enderror" value="{{ old('okul') }}">
                        @error('okul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>12. Mezuniyet Yılı</label>
                        <input type="number" name="mezuniyet_yili" class="form-control @error('mezuniyet_yili') is-invalid @enderror" value="{{ old('mezuniyet_yili') }}">
                        @error('mezuniyet_yili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>13. Eğitim Seviyesi</label>
                        <select name="egitim_seviyesi" class="form-control @error('egitim_seviyesi') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="IlkOgr" {{ old('egitim_seviyesi')=='IlkOgr' ? 'selected' : '' }}>İlköğretim</option>
                            <option value="Lise" {{ old('egitim_seviyesi')=='Lise' ? 'selected' : '' }}>Lise</option>
                            <option value="Onlisans" {{ old('egitim_seviyesi')=='Onlisans' ? 'selected' : '' }}>Önlisans</option>
                            <option value="Lisans" {{ old('egitim_seviyesi')=='Lisans' ? 'selected' : '' }}>Lisans</option>
                            <option value="YuksekLisans" {{ old('egitim_seviyesi')=='YuksekLisans' ? 'selected' : '' }}>Yüksek Lisans</option>
                        </select>
                        @error('egitim_seviyesi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>14. Ortalama (GPA)</label>
                        <input type="number" step="0.1" name="ortalama" class="form-control @error('ortalama') is-invalid @enderror" value="{{ old('ortalama') }}">
                        @error('ortalama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>15. Yabancı Diller</label>
                        <input type="text" name="diller" class="form-control @error('diller') is-invalid @enderror" value="{{ old('diller') }}">
                        @error('diller') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- 16–20: İş Deneyimi -->
                <div class="form-section">
                    <h5>4. İş Deneyimi</h5>
                    <div class="form-group">
                        <label>16. Son Çalıştığınız Firma</label>
                        <input type="text" name="firma" class="form-control @error('firma') is-invalid @enderror" value="{{ old('firma') }}">
                        @error('firma') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>17. Göreviniz</label>
                        <input type="text" name="gorev" class="form-control @error('gorev') is-invalid @enderror" value="{{ old('gorev') }}">
                        @error('gorev') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>18. Çalışma Süresi</label>
                        <input type="text" name="calisma_suresi" class="form-control @error('calisma_suresi') is-invalid @enderror" value="{{ old('calisma_suresi') }}">
                        @error('calisma_suresi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>19. Ayrılma Nedeni</label>
                        <textarea name="ayrilma_nedeni" class="form-control @error('ayrilma_nedeni') is-invalid @enderror">{{ old('ayrilma_nedeni') }}</textarea>
                        @error('ayrilma_nedeni') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>20. Referans Kişi</label>
                        <input type="text" name="referans" class="form-control @error('referans') is-invalid @enderror" value="{{ old('referans') }}">
                        @error('referans') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- 21–40: Yetenekler ve Diğer Sorular -->
                <div class="form-section">
                    <h5>5. Yetenekler ve Diğer Sorular</h5>
                    <!-- 21–30 örnek: Bilgisayar, Office, Ehliyet vb. -->
                    <div class="form-group">
                        <label>21. Bilgisayar Seviyesi</label>
                        <select name="bilgisayar_seviyesi" class="form-control @error('bilgisayar_seviyesi') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="Temel" {{ old('bilgisayar_seviyesi')=='Temel' ? 'selected' : '' }}>Temel</option>
                            <option value="Orta" {{ old('bilgisayar_seviyesi')=='Orta' ? 'selected' : '' }}>Orta</option>
                            <option value="İleri" {{ old('bilgisayar_seviyesi')=='İleri' ? 'selected' : '' }}>İleri</option>
                        </select>
                        @error('bilgisayar_seviyesi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>22. MS Office Kullanımı</label><br>
                        <input type="radio" name="office" value="evet" {{ old('office')=='evet' ? 'checked' : '' }}> Evet
                        <input type="radio" name="office" value="hayir" {{ old('office')=='hayir' ? 'checked' : '' }}> Hayır
                        @error('office') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>23. Ehliyet Sınıfı</label>
                        <input type="text" name="ehliyet" class="form-control @error('ehliyet') is-invalid @enderror" value="{{ old('ehliyet') }}">
                        @error('ehliyet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>24. Seyahat Engeli</label>
                        <select name="seyahat_engeli" class="form-control @error('seyahat_engeli') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="Hayir" {{ old('seyahat_engeli')=='Hayir' ? 'selected' : '' }}>Hayır</option>
                            <option value="Evet" {{ old('seyahat_engeli')=='Evet' ? 'selected' : '' }}>Evet</option>
                        </select>
                        @error('seyahat_engeli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>25. Takım Çalışması Seviyesi (1-5)</label>
                        <input type="number" min="1" max="5" name="takim_seviyesi" class="form-control @error('takim_seviyesi') is-invalid @enderror" value="{{ old('takim_seviyesi') }}">
                        @error('takim_seviyesi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>26. En Güçlü Yönünüz</label>
                        <input type="text" name="guclu_yon" class="form-control @error('guclu_yon') is-invalid @enderror" value="{{ old('guclu_yon') }}">
                        @error('guclu_yon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>27. Geliştirmek İstediğiniz Yön</label>
                        <input type="text" name="gelistir_yon" class="form-control @error('gelistir_yon') is-invalid @enderror" value="{{ old('gelistir_yon') }}">
                        @error('gelistir_yon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>28. Hobileriniz</label>
                        <textarea name="hobiler" class="form-control @error('hobiler') is-invalid @enderror">{{ old('hobiler') }}</textarea>
                        @error('hobiler') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>29. Renk Tercihi</label>
                        <input type="color" name="renk" class="form-control @error('renk') is-invalid @enderror" value="{{ old('renk', '#007bff') }}">
                        @error('renk') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>30. Mülakat Saati</label>
                        <input type="time" name="mulakat_saati" class="form-control @error('mulakat_saati') is-invalid @enderror" value="{{ old('mulakat_saati') }}">
                        @error('mulakat_saati') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>31. Sigara Kullanımı</label><br>
                        <input type="radio" name="sigara" value="evet" {{ old('sigara')=='evet' ? 'checked' : '' }}> Evet
                        <input type="radio" name="sigara" value="hayir" {{ old('sigara')=='hayir' ? 'checked' : '' }}> Hayır
                        @error('sigara') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>32. Vardiyalı Çalışma</label>
                        <select name="vardiya" class="form-control @error('vardiya') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="Evet" {{ old('vardiya')=='Evet' ? 'selected' : '' }}>Evet</option>
                            <option value="Hayır" {{ old('vardiya')=='Hayır' ? 'selected' : '' }}>Hayır</option>
                        </select>
                        @error('vardiya') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>33. Maaş Beklentisi (TL)</label>
                        <input type="number" name="maas" class="form-control @error('maas') is-invalid @enderror" value="{{ old('maas') }}">
                        @error('maas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>34. Pozisyon</label>
                        <input type="text" name="pozisyon" class="form-control @error('pozisyon') is-invalid @enderror" value="{{ old('pozisyon') }}">
                        @error('pozisyon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>35. Çalışma Şekli</label><br>
                        <input type="checkbox" name="calisma_sekli[]" value="Tam Zamanlı" {{ is_array(old('calisma_sekli')) && in_array('Tam Zamanlı', old('calisma_sekli')) ? 'checked' : '' }}> Tam Zamanlı
                        <input type="checkbox" name="calisma_sekli[]" value="Yarı Zamanlı" {{ is_array(old('calisma_sekli')) && in_array('Yarı Zamanlı', old('calisma_sekli')) ? 'checked' : '' }}> Yarı Zamanlı
                        <input type="checkbox" name="calisma_sekli[]" value="Uzaktan" {{ is_array(old('calisma_sekli')) && in_array('Uzaktan', old('calisma_sekli')) ? 'checked' : '' }}> Uzaktan
                        @error('calisma_sekli') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>36. Bilgi Kaynağı</label>
                        <select name="bilgi_kaynagi" class="form-control @error('bilgi_kaynagi') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="İnternet" {{ old('bilgi_kaynagi')=='İnternet' ? 'selected' : '' }}>İnternet</option>
                            <option value="Arkadaş" {{ old('bilgi_kaynagi')=='Arkadaş' ? 'selected' : '' }}>Arkadaş</option>
                            <option value="İlan Panosu" {{ old('bilgi_kaynagi')=='İlan Panosu' ? 'selected' : '' }}>İlan Panosu</option>
                            <option value="Diğer" {{ old('bilgi_kaynagi')=='Diğer' ? 'selected' : '' }}>Diğer</option>
                        </select>
                        @error('bilgi_kaynagi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>37. Sizi bu pozisyona uygun kılan özellikleriniz nelerdir?</label>
                        <input type="text" name="pozisyona_uygunluk" class="form-control @error('pozisyona_uygunluk') is-invalid @enderror" value="{{ old('pozisyona_uygunluk') }}">
                        @error('pozisyona_uygunluk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>38. Başka Firma</label>
                        <select name="baska_firma" class="form-control @error('baska_firma') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="Evet" {{ old('baska_firma')=='Evet' ? 'selected' : '' }}>Evet</option>
                            <option value="Hayır" {{ old('baska_firma')=='Hayır' ? 'selected' : '' }}>Hayır</option>
                        </select>
                        @error('baska_firma') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>39. Başvuru Tarihi</label>
                        <input type="datetime-local" name="basvuru_tarihi" class="form-control @error('basvuru_tarihi') is-invalid @enderror" value="{{ old('basvuru_tarihi') }}">
                        @error('basvuru_tarihi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" name="onay" class="form-check-input @error('onay') is-invalid @enderror" {{ old('onay') ? 'checked' : '' }}>
                        <label class="form-check-label">40. Bilgilerim doğru</label>
                        @error('onay') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr class="mb-4">
                <button class="btn btn-primary btn-lg btn-block" type="submit">Başvuruyu Gönder</button>
            </form>
        </div>
    </div>

    <footer class="my-5 pt-5 text-muted text-center text-small">
        <p class="mb-1">&copy; 2025 Şirket Adı</p>
    </footer>
</div>

<script src="https://getbootstrap.com/docs/4.4/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

