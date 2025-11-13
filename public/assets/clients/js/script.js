mapboxgl.accessToken = 'pk.eyJ1IjoicXVhbmdodXkxNTAzIiwiYSI6ImNtMmxtOHdrejBkNmoyanB2ZWFhdnp6NDcifQ._dc-vDs3FWPZGHRCV6OGdA';

window.onload = function () {
    var map = new mapboxgl.Map({
        container: 'map',
        style: 'mapbox://styles/mapbox/streets-v11', 
        center: [105.150529, 10.013987], 
        zoom: 10 
    });

    map.addControl(new mapboxgl.NavigationControl());
    var directionsService = new MapboxDirections({
        accessToken: mapboxgl.accessToken,
        unit: 'metric',
        profile: 'mapbox/driving'
    });

    map.addControl(directionsService, 'bottom-right');

    map.on('click', function (e) {
        var coordinates = e.lngLat; 
        document.getElementById('kinhdo').value = coordinates.lng;
        document.getElementById('vido').value = coordinates.lat;
        console.log('Kinh độ:', coordinates.lng, 'Vĩ độ:', coordinates.lat);
    });

    var markers = [];

    // Thêm điểm đánh dấu cho từng cửa hàng
    stores.forEach(function (store) {
        var marker = new mapboxgl.Marker()
            .setLngLat([parseFloat(store.KinhDo), parseFloat(store.ViDo)]) 
            .setPopup(new mapboxgl.Popup().setHTML(`
                <div>
                    <form action="" class="info_store">
                        <h3 class="name_store">${store.TenCH}</h3>
                        <img src="./public/assets/clients/images/${store.HinhAnh}" alt="" class="img_store">
                        <p class="content_store">Kinh độ: ${store.KinhDo}</p>
                        <p class="content_store">Vĩ độ: ${store.ViDo}</p>
                        <p class="content_store">Địa chỉ: ${store.DiaChi}</p>
                        <p class="content_store">Số điện thoại: ${store.SDT}</p>
                        <div class="action_store">
                            <a href="index.php?controller=deleteStore&action=deleteStore&id=${store.MaCH}" class="btn_store" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a>
                            <a href="index.php?controller=addStore&action=showMap&id=${store.MaCH}" class="btn_store">Sửa</a>
                            <a href="index.php?controller=detailStore&id=${store.MaCH}" class="btn_store">Xem chi tiết</a>
                            <button type="button" class="btn_store directions-btn" data-lat="${store.ViDo}" data-lng="${store.KinhDo}">Đường Đi</button>
                        </div>
                    </form>
                </div>
            `))
            .addTo(map);

        markers.push({ marker: marker, store: store });

        // Gán sự kiện click cho nút "Đường Đi"
        marker.getPopup().on('open', function () {
            document.querySelector('.directions-btn').addEventListener('click', function () {
                const destination = [parseFloat(this.getAttribute('data-lng')), parseFloat(this.getAttribute('data-lat'))];
                calculateAndDisplayRoute(destination);
            });
        });
    });

    // Tính toán và hiển thị đường đi
    function calculateAndDisplayRoute(destination) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                const origin = [position.coords.longitude, position.coords.latitude];

                directionsService.setOrigin(origin); 
                directionsService.setDestination(destination); 
            }, function () {
                alert('Không thể lấy vị trí hiện tại của bạn.');
            });
        } else {
            alert('Trình duyệt của bạn không hỗ trợ định vị.');
        }
    }

    // Tìm kiếm cửa hàng
    document.getElementById('searchStoreInput').addEventListener('input', function () {
        const searchTerm = this.value ? this.value.trim().toLowerCase() : '';
        const suggestionList = document.getElementById('storeSuggestions');
        suggestionList.innerHTML = '';

        if (searchTerm === '') return;

        markers.forEach(function (item) {
            const maCH = item.store.MaCH ? String(item.store.MaCH).toLowerCase() : '';
            const tenCH = item.store.TenCH ? String(item.store.TenCH).toLowerCase() : '';
            const diaChi = item.store.DiaChi ? String(item.store.DiaChi).toLowerCase() : '';

            if (maCH.includes(searchTerm) || tenCH.includes(searchTerm) || diaChi.includes(searchTerm)) {
                const listItem = document.createElement('li');
                listItem.textContent = `${item.store.TenCH} - ${item.store.DiaChi}`;
                listItem.addEventListener('click', function () {
                    map.flyTo({ center: [parseFloat(item.store.KinhDo), parseFloat(item.store.ViDo)], zoom: 15 });
                    item.marker.togglePopup(); // Hiển thị Popup
                    suggestionList.innerHTML = '';
                    document.getElementById('searchStoreInput').value = '';
                });
                suggestionList.appendChild(listItem);
            }
        });
    
    });
};

