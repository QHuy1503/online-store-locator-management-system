-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2024 at 10:06 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `detaihtttdl`
--

-- --------------------------------------------------------

--
-- Table structure for table `cthoadon`
--

CREATE TABLE `cthoadon` (
  `MaHD` int(11) NOT NULL,
  `MaHang` int(11) NOT NULL,
  `SoLuongBan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cthoadon`
--

INSERT INTO `cthoadon` (`MaHD`, `MaHang`, `SoLuongBan`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(6, 4, 1),
(8, 6, 1),
(9, 1, 1),
(11, 1, 1),
(11, 2, 1),
(12, 9, 1),
(12, 9, 1),
(13, 13, 1),
(14, 10, 1),
(15, 12, 1),
(16, 11, 1),
(17, 10, 1),
(18, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `ctphieunhap`
--

CREATE TABLE `ctphieunhap` (
  `MaPN` int(11) NOT NULL,
  `MaHang` int(11) NOT NULL,
  `SoLuongNhap` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `cuahang`
--

CREATE TABLE `cuahang` (
  `MaCH` int(11) NOT NULL,
  `TenCH` varchar(100) NOT NULL,
  `DiaChi` varchar(200) NOT NULL,
  `SDT` varchar(15) NOT NULL,
  `KinhDo` text NOT NULL,
  `ViDo` text NOT NULL,
  `HinhAnh` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cuahang`
--

INSERT INTO `cuahang` (`MaCH`, `TenCH`, `DiaChi`, `SDT`, `KinhDo`, `ViDo`, `HinhAnh`) VALUES
(13, 'TGDĐ1', 'Rạch Giá, Kiên Giang', '0987654321', '105.30800920261527', '10.0083990493406', 'tgdd1.jpg'),
(16, 'TGDĐ3', 'Tây Yên, An Biên, Kiên Giang', '0112233445', '105.06081681980277', '9.895830489117794', 'tgdd3.jpg'),
(21, 'TGDĐ2', 'Thuận Tiến, Hòn Đất, Kiên Giang', '0123456789', '104.82276062762821', '10.27035604447463', 'tgdd2.jpg'),
(22, 'TGDĐ4', 'Thái Tân, Hòn Đất, Kiên Giang', '0223344556', '105.0303254582002', '10.241026755867296', 'tgdd4.jpg'),
(23, 'TGDĐ5', 'Phi Thông, Rạch Giá, Kiên Giang', '0223344556', '105.11875731695454', '10.038604719898117', 'tgdd5.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `hanghoa`
--

CREATE TABLE `hanghoa` (
  `MaHang` int(11) NOT NULL,
  `TenHang` varchar(50) NOT NULL,
  `DonGia` float NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `MaKho` int(11) NOT NULL,
  `LoaiSP` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hanghoa`
--

INSERT INTO `hanghoa` (`MaHang`, `TenHang`, `DonGia`, `SoLuong`, `MaKho`, `LoaiSP`) VALUES
(1, 'Iphone 12 pro', 10000000, 10, 1, 'DT'),
(2, 'Iphone 16 pro', 24000000, 20, 1, 'DT'),
(3, 'Iphone 16 promax', 39000000, 50, 2, 'DT'),
(4, 'MSI mordern 14', 17000000, 5, 2, 'Laptop'),
(5, 'Dell Inspiron15 3530', 14000000, 5, 2, 'Laptop'),
(6, 'Hp pavilion', 15000000, 10, 2, 'Laptop'),
(7, 'Samsung Z flip5 ', 30000000, 40, 1, 'DT'),
(8, 'Samsung Z Fold 5', 40000000, 10, 1, 'DT'),
(9, 'AirPods Pro Gen2', 5790000, 10, 1, 'PK'),
(10, 'Marshall Major V', 4290000, 20, 1, 'PK'),
(11, 'Apple MK2E3 ', 1890000, 50, 2, 'PK'),
(12, 'Ipad Air 6 ', 17000000, 10, 2, 'Tablet'),
(13, 'Galaxy Tab S10+', 26000000, 20, 2, 'Tablet');

-- --------------------------------------------------------

--
-- Table structure for table `hoadon`
--

CREATE TABLE `hoadon` (
  `MaHD` int(11) NOT NULL,
  `NgayLap` date NOT NULL,
  `MaKH` int(11) NOT NULL,
  `MaNV` int(11) NOT NULL,
  `MaCH` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hoadon`
--

INSERT INTO `hoadon` (`MaHD`, `NgayLap`, `MaKH`, `MaNV`, `MaCH`) VALUES
(1, '2024-10-10', 1, 1, 13),
(2, '2024-10-10', 2, 4, 13),
(3, '2024-10-10', 3, 3, 16),
(6, '2024-10-11', 6, 2, 13),
(8, '2024-10-12', 3, 4, 13),
(9, '2024-10-12', 4, 1, 16),
(11, '2024-10-12', 6, 1, 13),
(12, '2024-10-15', 4, 3, 13),
(13, '2024-10-15', 4, 4, 13),
(14, '2024-10-16', 3, 1, 13),
(15, '2024-10-17', 5, 3, 13),
(16, '2024-10-17', 6, 4, 13),
(17, '2024-10-18', 1, 2, 13),
(18, '2024-10-19', 2, 4, 13);

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKH` int(11) NOT NULL,
  `TenKH` varchar(30) NOT NULL,
  `SDT` varchar(15) NOT NULL,
  `DiaChi` text NOT NULL,
  `NamSinh` int(11) NOT NULL,
  `GioiTinh` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`MaKH`, `TenKH`, `SDT`, `DiaChi`, `NamSinh`, `GioiTinh`) VALUES
(1, 'Đặng Thành Phát', '0123456789', 'Hòn Đất, Kiên Giang', 2003, 'Nam'),
(2, 'Trịnh Thúy Quỳnh', '0112233445', 'Thứ 7, An Biên, Kiên Giang', 2003, 'Nữ'),
(3, 'Trần Minh Tân', '0123123123', 'Châu Thành, Kiên Giang', 2003, 'Nam'),
(4, 'Trần Huỳnh Vĩ Khương', '0123443210', 'U Minh Thượng, Kiên Giang', 2003, 'Nam'),
(5, 'Trần Thanh Tú', '0998877665', 'Phi Thông, Rạch Giá, Kiên Giang', 2003, 'Nam'),
(6, 'Huỳnh Quang Huy', '0984337042', 'Phi Thông, Rạch Giá, Kiên Giang', 2003, 'Nam');

-- --------------------------------------------------------

--
-- Table structure for table `khohang`
--

CREATE TABLE `khohang` (
  `MaKho` int(11) NOT NULL,
  `TenKho` varchar(100) NOT NULL,
  `DiaChi` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `khohang`
--

INSERT INTO `khohang` (`MaKho`, `TenKho`, `DiaChi`) VALUES
(1, 'Kho Hàng 1', 'Vĩnh Thanh Vân, Rạch Giá, Kiên Giang'),
(2, 'Kho hàng 2', 'Vĩnh Hòa Hiệp, Châu Thành, Kiên Giang');

-- --------------------------------------------------------

--
-- Table structure for table `nhacc`
--

CREATE TABLE `nhacc` (
  `MaNCC` int(11) NOT NULL,
  `TenNCC` text NOT NULL,
  `SDT` varchar(15) NOT NULL,
  `DiaChi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `nhacc`
--

INSERT INTO `nhacc` (`MaNCC`, `TenNCC`, `SDT`, `DiaChi`) VALUES
(1, 'Đại Lý Quang Huy', '0984337042', 'Số 123, đường Abc, Tp Rạch Giá, Kiên Giang'),
(2, 'Đại Lý Wuang Wuy', '0987654321', '12345 Xyz Street, Rach Gia City, Kien Giang province'),
(4, 'Đại Lý WYWY', '0987654321', '12345 ABC Street');

-- --------------------------------------------------------

--
-- Table structure for table `nhanvien`
--

CREATE TABLE `nhanvien` (
  `MaNV` int(11) NOT NULL,
  `HoTen` varchar(30) NOT NULL,
  `SDT` varchar(15) NOT NULL,
  `ChucVu` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `nhanvien`
--

INSERT INTO `nhanvien` (`MaNV`, `HoTen`, `SDT`, `ChucVu`) VALUES
(1, 'Nguyễn Văn Tèo', '0123456789', 'Bán Hàng'),
(2, 'Bành Thị Nụ', '0112233445', 'Bán Hàng'),
(3, 'Cà Thị Tím', '0123123123', 'Bán Hàng'),
(4, 'Lựu Văn Đạn', '0123443210', 'Quản Lý');

-- --------------------------------------------------------

--
-- Table structure for table `phieunhap`
--

CREATE TABLE `phieunhap` (
  `MaPN` int(11) NOT NULL,
  `NgayNhap` date NOT NULL,
  `MaNCC` int(11) NOT NULL,
  `MaNV` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `taikhoan`
--

CREATE TABLE `taikhoan` (
  `Username` varchar(20) NOT NULL,
  `Password` varchar(35) NOT NULL,
  `Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `taikhoan`
--

INSERT INTO `taikhoan` (`Username`, `Password`, `Email`) VALUES
('1', 'c4ca4238a0b923820dcc509a6f75849b', 'huynhquanghuyhs@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cthoadon`
--
ALTER TABLE `cthoadon`
  ADD KEY `MaHang` (`MaHang`),
  ADD KEY `fk_cthoadon_hoadon` (`MaHD`);

--
-- Indexes for table `ctphieunhap`
--
ALTER TABLE `ctphieunhap`
  ADD KEY `MaPN` (`MaPN`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Indexes for table `cuahang`
--
ALTER TABLE `cuahang`
  ADD PRIMARY KEY (`MaCH`),
  ADD UNIQUE KEY `KinhDo` (`KinhDo`,`ViDo`) USING HASH;

--
-- Indexes for table `hanghoa`
--
ALTER TABLE `hanghoa`
  ADD PRIMARY KEY (`MaHang`),
  ADD KEY `MaKho` (`MaKho`);

--
-- Indexes for table `hoadon`
--
ALTER TABLE `hoadon`
  ADD PRIMARY KEY (`MaHD`),
  ADD KEY `MaKH` (`MaKH`),
  ADD KEY `MaNV` (`MaNV`),
  ADD KEY `fk_hoadon_cuahang` (`MaCH`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKH`);

--
-- Indexes for table `khohang`
--
ALTER TABLE `khohang`
  ADD PRIMARY KEY (`MaKho`);

--
-- Indexes for table `nhacc`
--
ALTER TABLE `nhacc`
  ADD PRIMARY KEY (`MaNCC`);

--
-- Indexes for table `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`MaNV`);

--
-- Indexes for table `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD PRIMARY KEY (`MaPN`),
  ADD KEY `MaNCC` (`MaNCC`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Indexes for table `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cuahang`
--
ALTER TABLE `cuahang`
  MODIFY `MaCH` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `hanghoa`
--
ALTER TABLE `hanghoa`
  MODIFY `MaHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `hoadon`
--
ALTER TABLE `hoadon`
  MODIFY `MaHD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKH` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `khohang`
--
ALTER TABLE `khohang`
  MODIFY `MaKho` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `nhacc`
--
ALTER TABLE `nhacc`
  MODIFY `MaNCC` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `MaNV` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `phieunhap`
--
ALTER TABLE `phieunhap`
  MODIFY `MaPN` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cthoadon`
--
ALTER TABLE `cthoadon`
  ADD CONSTRAINT `cthoadon_ibfk_1` FOREIGN KEY (`MaHang`) REFERENCES `hanghoa` (`MaHang`),
  ADD CONSTRAINT `fk_cthoadon_hoadon` FOREIGN KEY (`MaHD`) REFERENCES `hoadon` (`MaHD`) ON DELETE CASCADE;

--
-- Constraints for table `ctphieunhap`
--
ALTER TABLE `ctphieunhap`
  ADD CONSTRAINT `ctphieunhap_ibfk_1` FOREIGN KEY (`MaPN`) REFERENCES `phieunhap` (`MaPN`),
  ADD CONSTRAINT `ctphieunhap_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hanghoa` (`MaHang`);

--
-- Constraints for table `hanghoa`
--
ALTER TABLE `hanghoa`
  ADD CONSTRAINT `hanghoa_ibfk_2` FOREIGN KEY (`MaKho`) REFERENCES `khohang` (`MaKho`);

--
-- Constraints for table `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `fk_hoadon_cuahang` FOREIGN KEY (`MaCH`) REFERENCES `cuahang` (`MaCH`) ON DELETE CASCADE,
  ADD CONSTRAINT `hoadon_ibfk_1` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`),
  ADD CONSTRAINT `hoadon_ibfk_2` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Constraints for table `phieunhap`
--
ALTER TABLE `phieunhap`
  ADD CONSTRAINT `phieunhap_ibfk_1` FOREIGN KEY (`MaNCC`) REFERENCES `nhacc` (`MaNCC`),
  ADD CONSTRAINT `phieunhap_ibfk_2` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
