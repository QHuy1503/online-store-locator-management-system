<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/assets/clients/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="./public/assets/clients/css/uikit.min.css" />
    <title>Chi Tiết Cửa Hàng</title>
</head>
<body>
    <div class="wrapper">
        <header class="navbar_header">
            <nav class="navbar-container">
                <div class="uk-container">
                    <div class="uk-navbar">
                        <div class="uk-navbar-left">
                            <h2 class="uk-navbar-nav navbar_title">Wiwi Map</h2>

                            <form action="" class="navbar_search_form">
                                <input type="text" placeholder="Tìm kiếm cửa hàng..." class="uk-input">
                                <button class="uk-button uk-button-default"><i class="fas fa-search"></i></button>  
                            </form>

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
                <div class="block_side_bar">
                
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
    <script async defer type="text/javascript" src="http://maps.google.com/maps/api/js"></script>
</body>
</html>