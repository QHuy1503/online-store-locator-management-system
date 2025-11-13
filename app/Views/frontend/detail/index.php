<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?></title>
    <!-- ======= Styles ====== -->
    <link rel="stylesheet" href="./public/assets/clients/css/style_dash.css">
    <link rel="stylesheet" href="./public/assets/clients/css/uikit.min.css" />

    <!-- SheetJS CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>


</head>

<body>
    <!-- =============== Navigation ================ -->
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#topbar">
                        

                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: home; ratio: 2"></span>
                            <span class="title">Cửa Hàng </span>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="#TongDoanhSo" class="case_mode">
                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: yelp; ratio: 1.5"></span>
                            <span class="title">Doanh Số</span>
                        </div>
                        
                    </a>
                </li>

                <li>
                    <a href="#HoaDonBan">
                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: twitch; ratio: 1.5"></span>
                            <span class="title">Hóa Đơn Bán</span>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: gitter; ratio: 1.5"></span>
                            <span class="title">Best Saler</span>
                        </div>
                    </a>
                </li>

                <!-- <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="help-outline"></ion-icon>
                        </span>
                        <span class="title">Help</span>
                    </a>
                </li> -->

                <!-- <li>
                    <a href="#">
                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: heart; ratio: 1.5"></span>
                            <span class="title"></span>
                        </div>
                    </a>
                </li> -->

                <li>
                    <a href="#">
                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: bag; ratio: 1.5"></span>
                            <span class="title">Kho Hàng</span>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <div class="case_item">
                            <span class="icon_custom" uk-icon="icon: users; ratio: 1.5"></span>
                            <span class="title">Nhân Viên</span>
                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <!-- ========================= Main ==================== -->
        <div class="main">
            <section id="topbar">
                <div class="topbar">
                    <div class="toggle">
                        <ion-icon name="menu-outline"></ion-icon>
                    </div>

                    <div class="search">

                        <label>
                            <h2 class="title_dashboard">Thông Tin Cửa Hàng</h2>

                            <!-- <input type="text" placeholder="Search here">
                            <ion-icon name="search-outline"></ion-icon> -->
                        </label>
                    </div>

                    <!-- <div class="user">
                        <img src="assets/imgs/customer01.jpg" alt="">
                    </div> -->
                </div>
            </section>
            

            <!-- ======================= Cards ================== -->
            <section id="TongDoanhSo">
                <!-- <div class="cardBox">
                    <div class="card">
                        <div>
                            <div class="numbers">1,504</div>
                            <div class="cardName">Daily Views</div>
                        </div>

                        <div class="iconBx">
                            <ion-icon name="eye-outline"></ion-icon>
                        </div>
                    </div>

                    <div class="card">
                        <div>
                            <div class="numbers">80</div>
                            <div class="cardName">Sales</div>
                        </div>

                        <div class="iconBx">
                            <ion-icon name="cart-outline"></ion-icon>
                        </div>
                    </div>

                    <div class="card">
                        <div>
                            <div class="numbers">284</div>
                            <div class="cardName">Comments</div>
                        </div>

                        <div class="iconBx">
                            <ion-icon name="chatbubbles-outline"></ion-icon>
                        </div>
                    </div>

                    <div class="card">
                        <div>
                            <div class="numbers">$7,842</div>
                            <div class="cardName">Earning</div>
                        </div>

                        <div class="iconBx">
                            <ion-icon name="cash-outline"></ion-icon>
                        </div>
                    </div>
                </div> -->

                <div class="revenue"> 
                    <h3 class="revenue_title">Thống Kê Tổng Doanh Số</h3>
                    <div class="revenue_over_time">
                        <div class="revenue_date">
                            <span>Từ ngày:</span>
                            <input type="date" class="from_date" id="from_date">
                        </div>

                        <div class="revenue_date">
                            <span>Đến ngày:</span>
                            <input type="date" class="to_date" id="to_date">
                            
                        </div>
                        <div class="revenue_date">
                            <button class="drawChart" id="drawChart">Lọc</button>
                        </div>
                    </div>
                    <div class="revenue_chart">
                        <canvas id="RevenueChart"></canvas>
                    </div>
                </div>

                <div class="detail_revenue">
                    <h3 class="detail_revenue_title">Chi Tiết Doanh Số</h3>

                    <div class="uk-inline">
                        <button class="uk-button uk-button-default" type="button">Loại Sản Phẩm</button>
                        <div uk-dropdown="animation: slide-left; animate-out: true; duration: 700">
                            <ul class="uk-nav uk-dropdown-nav list_loaiSP">
                                
                            </ul>
                        </div>
                    </div>
                <div class="detail_revenue_table">
                    <table class="uk-table uk-table-striped detail_revenue_table">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Số lượng bán</th>
                                <th>Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ================ Details List ================= -->
            <section id="HoaDonBan">
                <div class="details">
                    <div class="recentOrders">
                        <div class="cardHeader">
                            <h2>Hóa Đơn Bán</h2>
                            <div class="revenue_action">
                                <div class="revenue_date">
                                    <span>Chọn ngày:</span>
                                    <input type="date" class="from_date" id="filter-date">
                                </div>
                                <!-- <button id="filter-btn" class="drawChart">Lọc</button> -->
                                <button class="btn_xuatExcel">Xuất Excel</button>

                            </div>
                            <!-- <a href="#" class="btn">View All</a> -->
                        </div>

                        <table class="custom_table">
                            <thead>
                                <tr>
                                    <th>Mã hóa đơn</th>
                                    <th>Ngày lập</th>
                                    <th>Tên khách hàng</th>
                                    <th>Số điện thoại</th>
                                    <th>Chi tiết</th>
                                </tr>
                            </thead>

                            <tbody id="bill-list">
                            </tbody>
                        </table>

                        <!-- Nơi phân trang -->
                        <div id="pagination">
                            <!-- Nút phân trang sẽ được thêm vào đây -->
                        </div>

                    </div>

                    <!-- ================= New Customers ================ -->
                    <div class="recentCustomers">
                        <div class="cardHeader">
                            <h2>Khách Hàng</h2>
                        </div>

                        <table>
                            <?php foreach ($list_cust as $cust): ?>
                                <tr>
                                    <td>
                                        <h4><?php echo $cust['TenKH']?><br> <span><?php echo number_format($cust['TongTien'], 0, ',', '.'); ?> VND</span></h4>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>
            </section> 

            <section></section>

            
        </div>
    </div>

    <!-- =========== Scripts =========  -->
    <script>
        var MaCH = <?php echo $_GET['id']; ?>
    </script>

    <script src="./public/assets/clients/js/main.js"></script>
    <script src="./public/assets/clients/js/uikit.min.js"></script>
    <script src="./public/assets/clients/js/uikit-icons.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



    <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>