<?php
class DetailStoreModel extends Database {
    protected $connect;

    public function __construct(){
        $this->connect = $this->connect();
    }

    public function getLoaiSP($id, $startDate, $endDate) {
        $sql = "SELECT  hh.LoaiSP
                FROM    cthoadon cthd
                JOIN    hanghoa hh ON cthd.MaHang = hh.MaHang
                JOIN    hoadon hd ON cthd.MaHD = hd.MaHD
                WHERE   hd.MaCH = ? AND hd.NgayLap BETWEEN ? AND ?
                GROUP BY hh.LoaiSP;";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("sss", $id, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getRevenueByDateRange($id, $startDate, $endDate){
        $sql = "SELECT 
                    hanghoa.LoaiSP AS LoaiSanPham, 
                    SUM(cthoadon.SoLuongBan * hanghoa.DonGia) AS TongDoanhThu
                FROM hoadon
                JOIN cthoadon ON hoadon.MaHD = cthoadon.MaHD
                JOIN hanghoa ON cthoadon.MaHang = hanghoa.MaHang
                WHERE hoadon.MaCH = ? AND hoadon.NgayLap BETWEEN ? AND ?
                GROUP BY hanghoa.LoaiSP";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("sss", $id, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getSalesByLoaiSP($id, $loaiSP, $startDate, $endDate) {
        $sql = "SELECT 
                    hanghoa.TenHang AS TenSanPham, 
                    SUM(cthoadon.SoLuongBan) AS SoLuongBan, 
                    SUM(cthoadon.SoLuongBan * hanghoa.DonGia) AS TongDoanhThu
                FROM hoadon
                JOIN cthoadon ON hoadon.MaHD = cthoadon.MaHD
                JOIN hanghoa ON cthoadon.MaHang = hanghoa.MaHang
                WHERE hoadon.MaCH = ? AND hanghoa.LoaiSP = ? AND hoadon.NgayLap BETWEEN ? AND ?
                GROUP BY hanghoa.TenHang";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("ssss", $id, $loaiSP, $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getListBill($id) {
        $sql = "SELECT hoadon.MaHD, NgayLap, TenKH, khachhang.SDT FROM hoadon JOIN khachhang ON hoadon.MaKH = khachhang.MaKH WHERE MaCH = ?";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getBillDetailsByMaHD($maHD) {
        $sql = "SELECT TenHang, cthoadon.SoLuongBan, DonGia FROM cthoadon JOIN hanghoa ON cthoadon.MaHang = hanghoa.MaHang WHERE MaHD = ?";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("s", $maHD);
        $stmt->execute();
        $result = $stmt->get_result();
        $details = [];
    
        while ($row = $result->fetch_assoc()) {
            $details[] = $row;
        }
        return $details;
    }

    public function getBillsByDate($date, $mach) {
        $sql = "SELECT hoadon.MaHD, NgayLap, TenKH, khachhang.SDT FROM hoadon JOIN khachhang ON hoadon.MaKH = khachhang.MaKH WHERE NgayLap = ? AND MaCH = ?";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("ss", $date, $mach);
        $stmt->execute();
        $result = $stmt->get_result();
        $bills = [];
    
        while ($row = $result->fetch_assoc()) {
            $bills[] = $row;
        }
        return $bills;
    }

    public function getListCus($id) {
        $sql = "SELECT hd.MaKH, kh.TenKH, SUM(ct.SoLuongBan * hh.DonGia) AS TongTien
                FROM hoadon hd
                JOIN khachhang kh ON hd.MaKH = kh.MaKH
                JOIN cthoadon ct ON hd.MaHD = ct.MaHD
                JOIN hanghoa hh ON ct.MaHang = hh.MaHang
                WHERE hd.MaCH = ?
                GROUP BY hd.MaKH
                ORDER BY TongTien DESC;";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getInfoBill($mach, $date) {
        if ($date != null){
            $sql = "SELECT hd.MaHD, hd.NgayLap, kh.TenKH, kh.SDT, SUM(ct.SoLuongBan * hh.DonGia) AS TongTien
                    FROM hoadon hd
                    JOIN khachhang kh ON hd.MaKH = kh.MaKH
                    JOIN cthoadon ct ON hd.MaHD = ct.MaHD
                    JOIN hanghoa hh ON ct.MaHang = hh.MaHang
                    WHERE hd.MaCH = ? AND hd.NgayLap = ? 
                    GROUP BY hd.MaHD
                    ORDER BY TongTien DESC;";
            $stmt = $this->connect->prepare($sql);
            $stmt->bind_param("ss", $mach, $date);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            return $data;
        } else {
            $sql = "SELECT hd.MaHD, hd.NgayLap, kh.TenKH, kh.SDT, SUM(ct.SoLuongBan * hh.DonGia) AS TongTien
                    FROM hoadon hd
                    JOIN khachhang kh ON hd.MaKH = kh.MaKH
                    JOIN cthoadon ct ON hd.MaHD = ct.MaHD
                    JOIN hanghoa hh ON ct.MaHang = hh.MaHang
                    WHERE hd.MaCH = ?
                    GROUP BY hd.MaHD
                    ORDER BY TongTien DESC;";
            $stmt = $this->connect->prepare($sql);
            $stmt->bind_param("s", $mach);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            return $data;
        }
    }



}