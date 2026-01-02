<?php
if(!isset($_COOKIE['id_admin'])){
    header("location:../controllers/user.php");
}
//file dc include tat ca cac xu ly chi de file 1 cap
// neu ma su dung post o from ta chuyen du lieu tai chinh trang admin.php
include_once "../models/function.php";
include_once "../controllers/admin/post.php";

include_once "../views/admin/nav.php";
if(isset($_GET['action'])){
    switch($_GET['action']){
        case "main":
            // Prepare dashboard data
            $tong1 = 0;
            $sp = 0;
            $ttview = 0;
            $save_mon = [];
            $tong_gia = 0;
            $save_date = '';
            $id_or = 0;
            $save_img = '';
            $ten = '';
            $save_max = 0;
            
            // Calculate total revenue from completed orders
            foreach ($post->thongke_buy_pro() as $val) {
                $tong = $val['soct_theosp'] * $val['gia'];
                $sale_chinh = $tong - $tong * ($val['sale'] / 100);
                $tong1 += $sale_chinh;
                $sp += $val['soct_theosp'];
            }
            
            // Get total views
            foreach ($post->view_thongke() as $val) {
                $ttview = $val['view'];
            }
            
            // Get orders (all or by month)
            if (isset($_POST['chon_date'])) {
                if ($_POST['date'] == 0) {
                    $save_mon = $post->select_order_date();
                } else {
                    $save_mon = $post->ngay_thongke($_POST['date']);
                }
                $save_date = $_POST['date'];
            } else {
                $save_mon = $post->select_order_date();
                $save_date = 0;
            }
            
            // Calculate total for selected month
            foreach ($save_mon as $val) {
                $tong_gia += $val['total_order'];
            }
            $id_or = count($save_mon);
            
            // Get best selling product
            if (!empty($post->banchay())) {
                foreach ($post->banchay() as $val) {
                    extract($val);
                    $save_max = $banchay;
                    $save_img = $image;
                    $ten = $name;
                    break;
                }
            }
            
            // Set date label
            if (isset($_POST['date'])) {
                if ($_POST['date'] == 0) {
                    $save_date = "Tất cả các tháng";
                } else {
                    $save_date = "Tháng: " . $_POST['date'];
                }
            } else {
                $save_date = "Tất cả các tháng";
            }
            
            include_once "../views/admin/main.php";
        break;
        case "danhsachtk":
            include_once "../views/admin/users.php";
        break;
        case "danhsachsp":
            include_once "../views/admin/sanpham.php";
        break;
        case "themsp":
            include_once "../views/admin/themsp.php";
        break;
        case "sua_atri":
            include_once "../views/admin/suatri.php";
        break;
        case "thuoctinh_sp":
            include_once "../views/admin/thuoctinh_sp.php";
        break;
        case "them_sl_sp":
            include_once "../views/admin/soluong_sp.php";
        break;
        case "sua_user":
            include_once "../views/admin/sua_user.php";
        break;
        case "danhmuc":
            include_once "../views/admin/danhmuc.php";
        break;
        case "sua_dm":
            include_once "../views/admin/suadanhmuc.php";
        break;
        case "sua_sp":
            include_once "../views/admin/suasanpham.php";
        break;
        case "danhsachbl":
            include_once "../views/admin/binhluan.php";
        break;
        case "chitiet_cm":
            include_once "../views/admin/bl_chitiet.php";
        break;
        case "approve_review":
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                if (function_exists('approve_review')) {
                    approve_review($id);
                    echo "<script>alert('Đã duyệt bình luận'); window.location.href='" . CONTROLLERS_ADMIN . "?action=chitiet_cm&id=" . $_GET['product_id'] . "';</script>";
                }
            }
        break;
        case "reject_review":
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                if (function_exists('reject_review')) {
                    reject_review($id);
                    echo "<script>alert('Đã từ chối (xóa) bình luận'); window.location.href='" . CONTROLLERS_ADMIN . "?action=chitiet_cm&id=" . $_GET['product_id'] . "';</script>";
                }
            }
        break;
        case "danhsachdh":
            include_once "../views/admin/donhang.php";
        break;
        case "thongkesp":
            include_once "../views/admin/thongkesp.php";
        break;
        case "chitiet_order":
            include_once "../views/admin/donhang_ct.php";
        break;
        case "danhsach":
            include_once "../views/admin/donhang_ct.php";
        break;
        case "thongkesp":
            include_once "../views/admin/thongkesp.php";
        break;
        case "danhsachinfo":
            include_once "../views/admin/info.php";
        break;
        case "dsbanner":
            include_once "../views/admin/banner.php";
        break;
        case "dsyeuthich":
            include_once "../views/admin/yeuthich.php";
        break;
        case "dsalbum":
            include_once "../views/admin/album.php";
        break;
        case "danhsachnew":
            include_once "../views/admin/new.php";
        break;
        case "them_new":
            include_once "../views/admin/them_new.php";
        break;
        case "sua_new":
            include_once "../views/admin/sua_new.php";
        break;
        case "chat_management":
        case "send_admin_reply":
        case "close_conversation":
            include_once "../views/admin/chat_management.php";
        break;
        case "coupon_management":
        case "create_coupon":
        case "update_coupon":
        case "delete_coupon":
            include_once "../views/admin/coupon_management.php";
        break;
        case "customer_analytics":
        case "lock_customer":
        case "unlock_customer":
            include_once "../views/admin/customer_analytics.php";
        break;
        case "supplier_management":
        case "create_supplier":
        case "update_supplier":
        case "delete_supplier":
            include_once "../views/admin/supplier_management.php";
        break;
        case "statistics_dashboard":
            include_once "../views/admin/statistics_dashboard.php";
        break;
        case "export_best_selling":
            $data = get_best_selling_products(50);
            $headers = ['ID', 'Tên sản phẩm', 'Số lượng bán', 'Doanh thu'];
            $export_data = [];
            foreach ($data as $row) {
                $export_data[] = [
                    $row['id_pro'],
                    $row['title_pro'],
                    $row['total_sold'],
                    $row['total_revenue']
                ];
            }
            export_to_csv($export_data, 'san-pham-ban-chay-' . date('Y-m-d') . '.csv', $headers);
        break;
        case "export_slow_selling":
            $data = get_slow_selling_products(50);
            $headers = ['ID', 'Tên sản phẩm', 'Số lượng bán', 'Tồn kho'];
            $export_data = [];
            foreach ($data as $row) {
                $export_data[] = [
                    $row['id_pro'],
                    $row['title_pro'],
                    $row['total_sold'],
                    $row['quantity_pro']
                ];
            }
            export_to_csv($export_data, 'san-pham-ban-cham-' . date('Y-m-d') . '.csv', $headers);
        break;
        case "export_revenue":
            $period = $_GET['period'] ?? 'month';
            $data = get_revenue_by_period($period);
            $headers = ['Thời gian', 'Số đơn hàng', 'Doanh thu', 'Giá trị TB'];
            $export_data = [];
            foreach ($data as $row) {
                $export_data[] = [
                    $row['period_label'],
                    $row['order_count'],
                    $row['total_revenue'],
                    $row['avg_order_value']
                ];
            }
            export_to_csv($export_data, 'doanh-thu-' . $period . '-' . date('Y-m-d') . '.csv', $headers);
        break;
        default:
            // Prepare dashboard data (same as main case)
            $tong1 = 0;
            $sp = 0;
            $ttview = 0;
            $save_mon = [];
            $tong_gia = 0;
            $save_date = '';
            $id_or = 0;
            $save_img = '';
            $ten = '';
            $save_max = 0;
            
            // Calculate total revenue from completed orders
            foreach ($post->thongke_buy_pro() as $val) {
                $tong = $val['soct_theosp'] * $val['gia'];
                $sale_chinh = $tong - $tong * ($val['sale'] / 100);
                $tong1 += $sale_chinh;
                $sp += $val['soct_theosp'];
            }
            
            // Get total views
            foreach ($post->view_thongke() as $val) {
                $ttview = $val['view'];
            }
            
            // Get all orders by default
            $save_mon = $post->select_order_date();
            $save_date = 0;
            
            // Calculate total for selected month
            foreach ($save_mon as $val) {
                $tong_gia += $val['total_order'];
            }
            $id_or = count($save_mon);
            
            // Get best selling product
            if (!empty($post->banchay())) {
                foreach ($post->banchay() as $val) {
                    extract($val);
                    $save_max = $banchay;
                    $save_img = $image;
                    $ten = $name;
                    break;
                }
            }
            
            include_once "../views/admin/main.php";
        break;
    }
}else{
    // When no action is set, also prepare data
    $tong1 = 0;
    $sp = 0;
    $ttview = 0;
    $save_mon = [];
    $tong_gia = 0;
    $save_date = '';
    $id_or = 0;
    $save_img = '';
    $ten = '';
    $save_max = 0;
    
    foreach ($post->thongke_buy_pro() as $val) {
        $tong = $val['soct_theosp'] * $val['gia'];
        $sale_chinh = $tong - $tong * ($val['sale'] / 100);
        $tong1 += $sale_chinh;
        $sp += $val['soct_theosp'];
    }
    
    foreach ($post->view_thongke() as $val) {
        $ttview = $val['view'];
    }
    
    $save_mon = $post->select_order_date();
    $save_date = 0;
    
    foreach ($save_mon as $val) {
        $tong_gia += $val['total_order'];
    }
    $id_or = count($save_mon);
    
    if (!empty($post->banchay())) {
        foreach ($post->banchay() as $val) {
            extract($val);
            $save_max = $banchay;
            $save_img = $image;
            $ten = $name;
            break;
        }
    }
    
    $save_date = "Tất cả các tháng";
    
    include_once "../views/admin/main.php";
}
include_once "../views/admin/footer.php";
