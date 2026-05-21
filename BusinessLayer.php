<?php
// ============================================================
//  bl/UyeBL.php  —  Business Layer (İş Katmanı)
//  Doğrulama ve iş kuralları burada — DAL'ı çağırır.
// ============================================================
require_once __DIR__ . '/../dal/UyeDAL.php';

class UyeBL {
    private UyeDAL $dal;
    public function __construct() { $this->dal = new UyeDAL(); }

    public function hepsiniGetir(): array { return $this->dal->hepsiniGetir(); }
    public function ara(string $f): array { return $this->dal->ara($f); }

    public function ekle(array $d): array {
        if (empty($d['ad']) || empty($d['soyad']))
            return ['basari'=>false,'mesaj'=>'Ad ve Soyad zorunludur.'];
        if (!filter_var($d['mail'], FILTER_VALIDATE_EMAIL))
            return ['basari'=>false,'mesaj'=>'Geçersiz e-posta adresi.'];
        if (empty($d['tel']))
            return ['basari'=>false,'mesaj'=>'Telefon zorunludur.'];
        $d['id'] = $this->uuid();
        $this->dal->ekle($d);
        return ['basari'=>true,'mesaj'=>'Üye başarıyla eklendi.'];
    }

    public function guncelle(array $d): array {
        if (empty($d['id']))
            return ['basari'=>false,'mesaj'=>'ID bulunamadı.'];
        $this->dal->guncelle($d);
        return ['basari'=>true,'mesaj'=>'Üye güncellendi.'];
    }

    public function sil(string $id): array {
        if (empty($id)) return ['basari'=>false,'mesaj'=>'ID gerekli.'];
        $this->dal->sil($id);
        return ['basari'=>true,'mesaj'=>'Üye silindi.'];
    }

    public function aktifMi(string $id): string { return $this->dal->aktifMi($id); }

    private function uuid(): string { return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0x0fff)|0x4000,
        mt_rand(0,0x3fff)|0x8000,mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff));
    }
}

// ============================================================
//  bl/DersBL.php  —  Business Layer (Dersler)
// ============================================================
require_once __DIR__ . '/../dal/OtherDAL.php';

class DersBL {
    private DersDAL $dal;
    public function __construct() { $this->dal = new DersDAL(); }
    public function hepsiniGetir(): array { return $this->dal->hepsiniGetir(); }
    public function doluluk(string $id): float { return $this->dal->doluluk($id); }
    public function ekle(array $d): array {
        if (empty($d['ad'])) return ['basari'=>false,'mesaj'=>'Ders adı zorunludur.'];
        if ((int)$d['kapasite'] <= 0) return ['basari'=>false,'mesaj'=>'Kapasite 0\'dan büyük olmalı.'];
        $d['id'] = $this->uuid();
        $this->dal->ekle($d);
        return ['basari'=>true,'mesaj'=>'Ders eklendi.'];
    }
    public function sil(string $id): array { $this->dal->sil($id); return ['basari'=>true,'mesaj'=>'Ders silindi.']; }
    private function uuid(): string { return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0x0fff)|0x4000,
        mt_rand(0,0x3fff)|0x8000,mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff)); }
}

class UyelikBL {
    private UyelikDAL $dal;
    public function __construct() { $this->dal = new UyelikDAL(); }
    public function hepsiniGetir(): array { return $this->dal->hepsiniGetir(); }
    public function ekle(array $d): array {
        if (empty($d['uye_id'])||empty($d['paket_id'])) return ['basari'=>false,'mesaj'=>'Üye ve paket seçilmeli.'];
        $d['id'] = $this->uuid(); $d['durum'] = 'Aktif';
        $this->dal->ekle($d);
        return ['basari'=>true,'mesaj'=>'Üyelik eklendi.'];
    }
    public function sil(string $id): array { $this->dal->sil($id); return ['basari'=>true,'mesaj'=>'Üyelik silindi.']; }
    private function uuid(): string { return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0x0fff)|0x4000,
        mt_rand(0,0x3fff)|0x8000,mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff)); }
}

class OdemeBL {
    private OdemeDAL $dal;
    public function __construct() { $this->dal = new OdemeDAL(); }
    public function hepsiniGetir(): array { return $this->dal->hepsiniGetir(); }
    public function toplamOdeme(string $id): float { return $this->dal->toplamOdeme($id); }
    public function ekle(array $d): array {
        if ((float)$d['tutar'] <= 0) return ['basari'=>false,'mesaj'=>'Tutar 0\'dan büyük olmalı.'];
        $d['id'] = $this->uuid(); $d['tarih'] = date('Y-m-d H:i:s');
        $this->dal->ekle($d);
        return ['basari'=>true,'mesaj'=>'Ödeme kaydedildi.'];
    }
    public function sil(string $id): array { $this->dal->sil($id); return ['basari'=>true,'mesaj'=>'Ödeme silindi.']; }
    private function uuid(): string { return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0x0fff)|0x4000,
        mt_rand(0,0x3fff)|0x8000,mt_rand(0,0xffff),mt_rand(0,0xffff),mt_rand(0,0xffff)); }
}
