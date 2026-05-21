<?php
// ============================================================
//  dal/DersDAL.php  —  Data Access Layer (Dersler)
// ============================================================
require_once __DIR__ . '/../config/database.php';

class DersDAL {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function hepsiniGetir(): array {
        $stmt = $this->db->prepare("CALL sp_DerslerHepsi()");
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function ekle(array $d): bool {
        $stmt = $this->db->prepare("CALL sp_DersEkle(:id,:aid,:ad,:kap,:gun,:saat)");
        return $stmt->execute([':id'=>$d['id'],':aid'=>$d['antrenor_id'],
            ':ad'=>$d['ad'],':kap'=>$d['kapasite'],':gun'=>$d['gun'],':saat'=>$d['saat']]);
    }
    public function sil(string $id): bool {
        $stmt = $this->db->prepare("CALL sp_DersSil(:id)");
        return $stmt->execute([':id'=>$id]);
    }
    public function doluluk(string $id): float {
        $stmt = $this->db->prepare("SELECT fn_DersDoluluk(:id) AS oran");
        $stmt->execute([':id'=>$id]);
        return (float)$stmt->fetchColumn();
    }
}

// ============================================================
//  dal/UyelikDAL.php  —  Data Access Layer (Üyelikler)
// ============================================================
class UyelikDAL {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function hepsiniGetir(): array {
        $stmt = $this->db->prepare("CALL sp_UyeliklerHepsi()");
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function ekle(array $d): bool {
        $stmt = $this->db->prepare("CALL sp_UyelikEkle(:id,:uid,:pid,:bas,:bit,:dur)");
        return $stmt->execute([':id'=>$d['id'],':uid'=>$d['uye_id'],
            ':pid'=>$d['paket_id'],':bas'=>$d['baslangic'],
            ':bit'=>$d['bitis'],':dur'=>$d['durum']]);
    }
    public function sil(string $id): bool {
        $stmt = $this->db->prepare("CALL sp_UyelikSil(:id)");
        return $stmt->execute([':id'=>$id]);
    }
}

// ============================================================
//  dal/OdemeDAL.php  —  Data Access Layer (Ödemeler)
// ============================================================
class OdemeDAL {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function hepsiniGetir(): array {
        $stmt = $this->db->prepare("CALL sp_OdemelerHepsi()");
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function ekle(array $d): bool {
        $stmt = $this->db->prepare("CALL sp_OdemeEkle(:id,:uid,:tar,:tut,:tur,:ac)");
        return $stmt->execute([':id'=>$d['id'],':uid'=>$d['uye_id'],
            ':tar'=>$d['tarih'],':tut'=>$d['tutar'],
            ':tur'=>$d['tur'],':ac'=>$d['aciklama']]);
    }
    public function sil(string $id): bool {
        $stmt = $this->db->prepare("CALL sp_OdemeSil(:id)");
        return $stmt->execute([':id'=>$id]);
    }
    public function toplamOdeme(string $uid): float {
        $stmt = $this->db->prepare("SELECT fn_UyeToplamOdeme(:id) AS toplam");
        $stmt->execute([':id'=>$uid]);
        return (float)$stmt->fetchColumn();
    }
}
