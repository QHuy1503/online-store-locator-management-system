<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/assets/clients/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="./public/assets/clients/css/uikit.min.css" />

    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.1.1/mapbox-gl-directions.js"></script>
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.3.0/mapbox-gl.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.3.0/mapbox-gl.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.1.1/mapbox-gl-directions.css" type="text/css"/>

    <title>Trang Chủ</title>
</head>
<body>
    <div class="wrapper">
        <header class="navbar_header">
            <nav class="navbar-container">
                <div class="uk-container">
                    <div class="uk-navbar">
                        <div class="uk-navbar-left">
                            <h2 class="uk-navbar-nav navbar_title">Wiwi Map</h2>

                            <form action=""  class="navbar_search_form">
                                <input id="searchStoreInput" type="text" placeholder="Tìm kiếm cửa hàng..." class="uk-input">
                                <button class="uk-button uk-button-default" id="searchStoreButton"><i class="fas fa-search"></i></button>  
                            </form>
                            <ul id="storeSuggestions" class="suggestion-list"></ul>

                        </div>
                        <div class="uk-navbar-right">
                            <button class="navbar_auth_btn">Login</button>
                        </div>
                    </div>
                </div>
            </nav>
        </header>
        <main class="container_main">
            <div class="main_block">
                <div class="main_block_left">
                    <form class="form_add_point" method="POST" action="index.php?controller=updateStore&action=updateStore">
                        <p class="title">Cập Nhật Thông Tin</p>
                        <label>
                            <input class="input" id="macuahang" name="macuahang" type="text" placeholder="" required="" value="<?php echo $store['MaCH']; ?>" readonly>
                            <!-- <span>Mã Cửa Hàng</span> -->
                        </label>
                        <div class="flex">
                            <label>
                                <input class="input" id="kinhdo" name="kinhdo_update" type="text" placeholder="" required="" value="<?php echo $store['KinhDo']; ?>">
                                <span>Kinh Độ</span>
                            </label>

                            <label>
                                <input class="input" id="vido" name="vido_update" type="text" placeholder="" required="" value="<?php echo $store['ViDo']; ?>">
                                <span>Vĩ Độ</span>
                            </label>
                        </div>  
                                
                        <label>
                            <input class="input" id="tencuahang_update" name="tencuahang_update" type="text" placeholder="" required="" value="<?php echo $store['TenCH']; ?>">
                            <span>Tên cửa hàng</span>
                        </label> 
                            
                        <label>
                            <input class="input" id="diachi_update" name="diachi_update" type="text" placeholder="" required="" value="<?php echo $store['DiaChi']; ?>">
                            <span>Địa chỉ</span>
                        </label>

                        <label>
                            <input class="input" idd="sdt_update" name="sdt_update" type="text" placeholder="" required="" value="<?php echo $store['SDT']; ?>">
                            <span>SĐT</span>
                        </label>

                        <label>
                            <span>Upload hình ảnh</span>
                        </label>

                        <label>
                            <input class="input" id="hinhanh_update" name="hinhanh_update" type="file" placeholder="" required="">
                            <!-- <span>Upload</span> -->
                        </label>

                        <button class="submit">Lưu</button>
                    </form>

                    <?php if (isset($mess_delete)): ?>
                        <?php if ($mess_delete == true): ?>
                            <div class="uk-alert-success" uk-alert>
                                <a href class="uk-alert-close" uk-close></a>
                                <p>Thêm thành công!</p>
                            </div>
                        <?php else:?>
                            <div class="uk-alert-danger" uk-alert>
                                <a href class="uk-alert-close" uk-close></a>
                                <p>Thêm thất bại!</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="main_block_right">
                    <div id="map"></div>
                </div>
            </div>
            
        </main>
        
    </div>

    <!-- JAVASCRIPT -->
    <script>
        // Chuyển dữ liệu sang biến JavaScript
        var stores = <?php echo json_encode($stores); ?>;
    </script>
    <script src="./public/assets/clients/js/uikit.min.js"></script>
    <script src="./public/assets/clients/js/uikit-icons.min.js"></script>
    <script src="./public/assets/clients/js/script.js"></script>
    <!-- <script async defer type="text/javascript" src="http://maps.google.com/maps/api/js"></script> -->
</body>
</html>