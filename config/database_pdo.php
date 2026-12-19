<?php

class Database
{
    // biar bisa dibuka pake localhost
    private $db;
    private $servername;
    private $username;
    private $password;
    private $dbname;
    private $port = "3306";

    //koneksi database nya
    public function __construct()
    {
        // cek apakah aplikasi dijalankan di komputer sendiri (XAMPP) atau di hosting
        $host = $_SERVER['SERVER_NAME'] ?? '';
        $ip   = $_SERVER['REMOTE_ADDR'] ?? '';
        $lokal = in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || in_array($ip, ['127.0.0.1', '::1'], true);

        if ($lokal) {
            // pengaturan lokal (XAMPP)
            $this->servername = "localhost";
            $this->username = "root";
            $this->password = "";
            $this->dbname = "db_peminjaman_kampus";
        } else {
            // pengaturan hosting (InfinityFree)
            $this->servername = "sql310.infinityfree.com";
            $this->username = "if0_43685826";
            $this->password = "krnAid1444";
            $this->dbname = "if0_43685826_db_peminjaman_kampus";
        }

        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    //BUAT MENGAMBIL SELURUH DATA DARI TABEL(menampilkan semua data)
    public function show($tabel) 
    {
        $tabel = $this->cekNama($tabel);
        
        $sql = "SELECT * FROM $tabel";
        $query = $this->db->query($sql);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    //ngecek nama tabel dan kolomnya
    private function cekNama($nama)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z_0-9_]*$/', $nama)) {
            throw new InvalidArgumentException("Nama tabel atau kolom tidak valid.");
        }

        return "`$nama`";
    }

    //bikin kondisi where
    private function buatWhere($where)
    {
        if (empty($where)) {
        throw new InvalidArgumentException("Kondisi WHERE tidak boleh kosong.");
        }

        $kondisi = [];
        $nilai = [];

        foreach ($where as $kolom => $value) {
            $kolom = $this->cekNama($kolom);
            $kondisi[] = "$kolom = ?";
            $nilai[] = $value;
        }

        return [
            implode(" AND ", $kondisi),
            $nilai
        ];
    }

    //mengambil data berdasarkan kondisi
    public function getWhere($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);

        list($kondisi, $nilai) = $this->buatWhere($where);
        $sql = "SELECT * FROM $tabel WHERE $kondisi";
        $query = $this->db->prepare($sql);
        $query->execute($nilai);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    //ngambil satu data
    public function get($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);

        list($kondisi, $nilai) = $this->buatWhere($where);
        $sql = "SELECT * FROM $tabel WHERE $kondisi LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->execute($nilai);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    //ngitung data berdasarkan konsinya
    public function countWhere($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);

        list($kondisi, $nilai) = $this->buatWhere($where);

        $sql = "SELECT COUNT(*) FROM $tabel WHERE $kondisi";
        $query = $this->db->prepare($sql);
        $query->execute($nilai);

        return $query->fetchColumn();
    }

    //buat nambahin data
    public function insert($tabel, $data)
    {
        $tabel = $this->cekNama($tabel);
        $kolom = [];
        $tempat_nilai = [];
               
        foreach ($data as $nama => $value) {
            $kolom[] = $this->cekNama($nama);
            $tempat_nilai[] = "?";
        }

        $sql = "INSERT INTO $tabel (" .
            implode(", ", $kolom) .
            ") VALUES (" .
            implode(", ", $tempat_nilai) . ")";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($data));

        return $this->db->lastInsertId();
        // ngembaliin ID terakhir yang berhasil dimasukin ke database

    }

    //buat ngubah data
    public function simpan($tabel, $data, $where)
    {
        $tabel = $this->cekNama($tabel);
        $ubah = [];
        foreach ($data as $kolom => $value) {
            $kolom = $this->cekNama($kolom);
            $ubah[] = "$kolom = ?";

        }

        list($kondisi, $nilaiWhere) = $this->buatWhere($where);

        $sql = "UPDATE $tabel SET " .
            implode(", ", $ubah) .
            " WHERE $kondisi";

        $query = $this->db->prepare($sql);
        $query->execute(
            array_merge(array_values($data), $nilaiWhere)
        );

        return $query->rowCount();
    }
    
    //buat menghapus data
    public function hapus($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);
        list($kondisi, $nilai) = $this->buatWhere($where);

        $sql = "DELETE FROM $tabel WHERE $kondisi";
        $query = $this->db->prepare($sql);
        $query->execute($nilai);

        return $query->rowCount();

    }

    // ngejalanin query sql khusus
    public function sql($sql, $nilai = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($nilai);

        return $query;
    }
}
