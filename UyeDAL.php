<?php
// ============================================================
//  dal/UyeDAL.php  —  Data Access Layer (Üyeler)
//  ÖNEMLİ: Tüm DB işlemleri SADECE Stored Procedure üzerinden!
//  SELECT/INSERT/UPDATE/DELETE SQL komutları KULLANILMAZ.
// ============================================================
require_once __DIR__ . '/../config/database.php';

class UyeDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function hepsiniGetir(): array {
        $stmt = $this->db->prepare("CALL sp_UyeliHepsi()");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function ekle(array $d): bool {
        $stmt = $this->db->prepare(
            "CALL sp_UyeEkle(:id,:ad,:soyad,:tel,:mail,:adres,:dogum)"
        );
        return $stmt->execute([
            ':id'=>$d['id'], ':ad'=>$d['ad'], ':soyad'=>$d['soyad'],
            ':tel'=>$d['tel'], ':mail'=>$d['mail'],
            ':adres'=>$d['adres'], ':dogum'=>$d['dogum']
        ]);
    }

    public function guncelle(array $d): bool {
        $stmt = $this->db->prepare(
            "CALL sp_UyeGuncelle(:id,:ad,:soyad,:tel,:mail,:adres,:dogum)"
        );
        return $stmt->execute([
            ':id'=>$d['id'], ':ad'=>$d['ad'], ':soyad'=>$d['soyad'],
            ':tel'=>$d['tel'], ':mail'=>$d['mail'],
            ':adres'=>$d['adres'], ':dogum'=>$d['dogum']
        ]);
    }

    public function sil(string $id): bool {
        $stmt = $this->db->prepare("CALL sp_UyeSil(:id)");
        return $stmt->execute([':id' => $id]);
    }

    public function ara(string $filtre): array {
        $stmt = $this->db->prepare("CALL sp_UyeBul(:filtre)");
        $stmt->execute([':filtre' => $filtre]);
        return $stmt->fetchAll();
    }

    public function aktifMi(string $id): string {
        $stmt = $this->db->prepare("SELECT fn_UyeAktifMi(:id) AS durum");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn();
    }
}
