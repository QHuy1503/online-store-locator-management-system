// add hovered class to selected list item
let list = document.querySelectorAll(".navigation li");

function activeLink() {
  list.forEach((item) => {
    item.classList.remove("hovered");
  });
  this.classList.add("hovered");
}

list.forEach((item) => item.addEventListener("mouseover", activeLink));

// Menu Toggle
let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");

toggle.onclick = function () {
  navigation.classList.toggle("active");
  main.classList.toggle("active");
};


// Phần Code js vẽ biểu đồ thống kê

document.getElementById('drawChart').addEventListener('click', function () {
  const startDate = document.getElementById('from_date').value;
  const endDate = document.getElementById('to_date').value;

  if (!startDate || !endDate) {
      alert('Vui lòng chọn cả hai mốc thời gian!');
      return;
  }
  
  fetch(`index.php?controller=detailStore&action=getRevenueData&id=${MaCH}&start_date=${startDate}&end_date=${endDate}`)
    .then(response => response.json())
    .then(data => {
        // console.log(startDate);
        // console.log(endDate);
        // console.log(data);

        const labels = data.map(item => item.LoaiSanPham);
        const revenue = data.map(item => item.TongDoanhThu);
        drawRevenueChart(labels, revenue);
    })
    .catch(error => console.error('Lỗi khi lấy dữ liệu:', error));

    fetch(`index.php?controller=detailStore&action=getLoaiSP&id=${MaCH}&start_date=${startDate}&end_date=${endDate}`)
    .then(response => response.json())
    .then(data => {
      const dropdownMenu = document.querySelector('.list_loaiSP');
      dropdownMenu.innerHTML = '';
      data.forEach(item => {
        const listItem = document.createElement('li');
        const anchor = document.createElement('a');
        anchor.textContent = item.LoaiSP;

        listItem.appendChild(anchor);

        anchor.addEventListener('click', function() {
          const selectedLoaiSP = item.LoaiSP;

          fetch(`index.php?controller=detailStore&action=getSalesByLoaiSP&id=${MaCH}&loaiSP=${selectedLoaiSP}&start_date=${startDate}&end_date=${endDate}`)
              .then(response => response.json())
              .then(salesData => {
                  console.log(salesData);
                  updateSalesTable(salesData);
              })
              .catch(error => console.error('Lỗi khi lấy dữ liệu bán hàng:', error));
        });
        
        dropdownMenu.appendChild(listItem);
      });
    })
    .catch(error => console.error('Lỗi khi lấy dữ liệu:', error));
});

let chart;

function drawRevenueChart(labels, revenue) {
  const ctx = document.getElementById('RevenueChart').getContext('2d');
  if (chart) {
    chart.destroy();
  } 
  chart = new Chart(ctx, {
    type: 'bar', 
    data: {
      labels: labels,
      datasets: [{
          label: 'Doanh thu (VND)',
          data: revenue, 
          backgroundColor: [
              'rgba(75, 192, 192, 0.2)',
              'rgba(54, 162, 235, 0.2)',
          ],
          borderColor: [
              'rgba(75, 192, 192, 1)',
              'rgba(54, 162, 235, 1)',
          ],
          borderWidth: 1
      }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Doanh thu (VND)'
                }
            }
        },
        plugins: {
            legend: {
                display: true,
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.raw || 0;
                        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
                    }
                }
            }
        }
    }
  });
}

function updateSalesTable(salesData) {
  const tableBody = document.querySelector('.detail_revenue_table tbody');
  tableBody.innerHTML = '';

  salesData.forEach(sale => {
      const row = document.createElement('tr');

      const nameCell = document.createElement('td');
      nameCell.textContent = sale.TenSanPham;  
      row.appendChild(nameCell);

      const quantityCell = document.createElement('td');
      quantityCell.textContent = sale.SoLuongBan;  
      row.appendChild(quantityCell);

      const revenueCell = document.createElement('td');
      revenueCell.textContent = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(sale.TongDoanhThu);  
      row.appendChild(revenueCell);

      tableBody.appendChild(row);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const filterDateInput = document.getElementById('filter-date');
  const billList = document.getElementById('bill-list');
  const pagination = document.getElementById('pagination');
  let currentPage = 1;
  const rowsPerPage = 3; // Số hóa đơn hiển thị mỗi trang

  // Hàm hiển thị các hóa đơn theo trang
  function displayBills(bills, page) {
      const start = (page - 1) * rowsPerPage;
      const end = start + rowsPerPage;
      const paginatedBills = bills.slice(start, end);
      billList.innerHTML = '';
      if (paginatedBills.length > 0) {
          paginatedBills.forEach(bill => {      // <button class="detail-bill-btn" data-mahd="${bill.MaHD}">Chi tiết</button>
              const row = `
                  <tr>
                      <td>${bill.MaHD}</td>
                      <td>${bill.NgayLap}</td>
                      <td>${bill.TenKH}</td>
                      <td>${bill.SDT}</td>
                      <td>
                          
                          <div class="uk-inline">
                              <button id="" class="detail_bill custom_btn uk-button uk-button-default " type="button" data-mahd="${bill.MaHD}">Chi tiết</button>
                              <div class="uk-card uk-card-body uk-card-default uk-text-left" uk-drop="mode: click">
                                  
                                <h4>Chi tiết Hóa Đơn</h4>
                                
                                <table class="custom_table uk-table uk-table-striped">
                                  <thead>
                                    <tr>
                                      <th>Tên sản phẩm</th>
                                      <th>Số lượng</th>
                                      <th>Đơn giá</th>
                                    </tr>
                                  </thead>
                                  
                                  <tbody class="product-details-${bill.MaHD}">

                                  </tbody>    
                                </table>
                              </div>
                          </div>
                      </td>
                  </tr>
              `;
              billList.insertAdjacentHTML('beforeend', row);
          });

          // Thêm sự kiện click cho nút "Chi tiết"
          document.querySelectorAll('.detail_bill').forEach(button => {
              button.addEventListener('click', (event) => {
                  const mahd = event.target.getAttribute('data-mahd');
                  loadBillDetails(mahd);
              });
          });

      } else {
          billList.innerHTML = '<tr><td colspan="5">Không tìm thấy hóa đơn nào.</td></tr>';
      }
  }

  // Hàm tải chi tiết hóa đơn
  function loadBillDetails(mahd) {
      fetch(`index.php?controller=detailStore&action=getBillDetails`, {
          method: 'POST',
          headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `MaHD=${mahd}` // Gửi mã hóa đơn
      })
      .then(response => response.json())
      .then(details => {
          const detailTableBody = document.querySelector(`.product-details-${mahd}`);
          detailTableBody.innerHTML = ''; // Xóa dữ liệu cũ

          // Đổ dữ liệu chi tiết hóa đơn vào bảng
          details.forEach(detail => {
              const row = `
                  <tr>
                      <td>${detail.TenHang}</td>
                      <td>${detail.SoLuongBan}</td>
                      <td>${detail.DonGia}</td>
                  </tr>
              `;
              detailTableBody.insertAdjacentHTML('beforeend', row);
          });
      })
      .catch(error => {
          console.error('Lỗi khi tải chi tiết hóa đơn:', error);
      });
  }

  // Hàm tạo nút phân trang
  function setupPagination(bills, wrapper) {
      wrapper.innerHTML = '';
      const pageCount = Math.ceil(bills.length / rowsPerPage);

      for (let i = 1; i <= pageCount; i++) {
          const btn = paginationButton(i, bills);
          wrapper.appendChild(btn);
      }
  }

  // Hàm tạo nút cho mỗi trang
  function paginationButton(page, bills) {
      const button = document.createElement('button');
      button.innerText = page;

      if (currentPage === page) button.classList.add('active');

      button.addEventListener('click', function () {
          currentPage = page;
          displayBills(bills, currentPage);

          document.querySelector('.active').classList.remove('active');
          button.classList.add('active');
      });

      return button;
  }

  // Hàm load tất cả hóa đơn hoặc lọc theo ngày
  function loadBills() {
      const selectedDate = filterDateInput.value;

      let url = 'index.php?controller=detailStore&action=filterByDate';
      let data = selectedDate ? `date=${selectedDate}&mach=${MaCH}` : `mach=${MaCH}`;
      console.log(data);
      fetch(url, {
          method: 'POST',
          headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: data 
      })
          .then(response => response.text())
          .then(text => {
            console.log(text);
            try {
              const bills = JSON.parse(text);
              displayBills(bills, currentPage);
              setupPagination(bills, pagination);
            } catch (error) {
              console.error("Phản hồi không phải là JSON hợp lệ: ", error);
            }
              
          })
          .catch(error => {
              console.error('Lỗi khi tải hóa đơn:', error);
          });
  }

  loadBills();

  filterDateInput.addEventListener('change', loadBills);
});


// Hàm để tạo file Excel từ dữ liệu
function exportToExcel(data, filename = '') {
    const worksheet = XLSX.utils.json_to_sheet(data);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Hóa đơn");

    // Xuất file Excel
    XLSX.writeFile(workbook, filename || 'hoadon.xlsx');
}

document.querySelector('.btn_xuatExcel').addEventListener('click', function() {
    const selectedDate = document.getElementById('filter-date').value;

    let url = 'index.php?controller=detailStore&action=exportExcel';
    let data = `mach=${MaCH}`;
    
    if (selectedDate) {
        data += `&date=${selectedDate}`; // Nếu ngày được chọn, thêm tham số ngày vào
    }

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: data
    })
    .then(response => response.json())
    .then(bills => {
        if (bills.length > 0) {
            const excelData = bills.map(bill => ({
                'Mã Hóa Đơn': bill.MaHD,
                'Ngày Lập': bill.NgayLap,
                'Tên Khách Hàng': bill.TenKH,
                'Số Điện Thoại': bill.SDT,
                'Tổng Tiền': new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(bill.TongTien)
            }));
            // Gọi hàm xuất Excel 
            exportToExcel(excelData, selectedDate ? `hoadon_${selectedDate}.xlsx` : 'hoadon_toanbo.xlsx');
        } else {
            alert('Không có hóa đơn nào để xuất.');
        }
    })
    .catch(error => console.error('Lỗi khi xuất dữ liệu Excel:', error));
});




