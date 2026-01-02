<?php

$_GET['action'] = isset($_GET['action']) ? $_GET['action'] : "";

//-------------------------hien thi form trong dat hang---------------------------
if (isset($id)) {
    foreach ($post->get_val_id('users', 'id_user', $id) as $val) : extract($val);
        $sdt = $phone;
        $name = $name;
        $diachi = $adress;
        $gmail = $email;
    endforeach;
}
//-------------------------dang ky---------------------------
if (isset($_POST['dangky_tk'])) {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $name = $_POST['name'];
    $adress = $_POST['adress'];
    $pass = $_POST['pass'];
    $avatar = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../public/img/" . $avatar);
    if (empty($email) || empty($phone) || empty($name) || empty($adress) || empty($pass)) {
        $error['one'] = "<script>alert('Bạn nhập thông tin chưa đầy đủ');</script>";
    }

    foreach ($post->get_val('users') as $val) {
        if ($email == $val['email'] || $phone == $val['phone']) {
            $error['two'] = "<script>alert('Tài khoản này đã tồn tại');</script>";
        }
    }


    if (empty($error)) {
        if (empty($avatar)) {
            $avatar = "hinh-avatar-trang.jpg";
        }
        
        // Sinh mã OTP 6 số
        $otp_code = sprintf("%06d", rand(0, 999999));
        
        // Thời gian hết hạn: 5 phút
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $otp_expires_at = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        
        // Lưu user với OTP
        $post->insert_user($email, $phone, $name, $adress, $pass, $avatar, $otp_code, $otp_expires_at);
        
        // Gửi email OTP
        try {
            $emailTitle = 'Mã OTP xác thực tài khoản - Shop BBK';
            $emailContent = "
                <div style='font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;'>
                    <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px;'>
                        <h2 style='color: #333; text-align: center;'>Xác Thực Tài Khoản</h2>
                        <p style='color: #666; font-size: 16px;'>Xin chào <strong>$name</strong>,</p>
                        <p style='color: #666; font-size: 16px;'>Cảm ơn bạn đã đăng ký tài khoản tại Shop BBK.</p>
                        <div style='background-color: #f8f9fa; padding: 20px; text-align: center; margin: 20px 0; border-radius: 5px;'>
                            <p style='color: #666; margin: 0 0 10px 0;'>Mã OTP của bạn là:</p>
                            <h1 style='color: #007bff; font-size: 36px; margin: 10px 0; letter-spacing: 5px;'>$otp_code</h1>
                            <p style='color: #999; font-size: 14px; margin: 10px 0 0 0;'>Mã này có hiệu lực trong 5 phút</p>
                        </div>
                        <p style='color: #666; font-size: 16px;'>Vui lòng nhập mã OTP này để hoàn tất đăng ký.</p>
                        <p style='color: #999; font-size: 14px; margin-top: 30px;'>Nếu bạn không thực hiện đăng ký này, vui lòng bỏ qua email.</p>
                        <p style='color: #999; font-size: 14px; text-align: center;'>Trân trọng,<br><strong>Đội ngũ Shop BBK</strong></p>
                    </div>
                </div>
            ";
            $mail->sendMail($emailTitle, $emailContent, $email);
        } catch (Exception $e) {
            error_log("Không thể gửi email OTP: " . $e->getMessage());
        }
        
        // Lưu email vào session để dùng ở trang verify
        $_SESSION['verify_email'] = $email;
        $_SESSION['verify_name'] = $name;
        
        header("location:" . CONTROLLERS_USER . "?action=verify_otp");
        exit;
    }
}

//-------------------------dang nhap---------------------------
// var_dump($post->get_val('users'));
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $pass = $_POST['pass'];

    foreach ($post->get_val('users') as $val) :
        if ($email == $val['email'] && $pass == $val['pass']) {
            // Kiểm tra xác thực email
            if ($val['is_verified'] == 0) {
                setcookie('error', "<script>alert('Tài khoản chưa được xác thực. Vui lòng kiểm tra email!');</script>", time() + 48000);
                header("location:" . CONTROLLERS_USER . "?action=login");
                exit;
            }
            
            $id = $val['id_user'];
            $role = $val['role'];
        }
    endforeach;

    if (!empty($id)) {
        if (isset($_POST['save'])) {
            setcookie('email', $email, time() + 48000);
            setcookie("pass", $pass, time() + 48000);
        }
        if ($role > 0) {
            setcookie('id_admin', $id, time() + 3600);
            setcookie('role', $role, time() + 3600);
            setcookie('error', "<script>alert('Bạn đăng nhập vào trang quản trị thành công');</script>", time() + 48000);
            header("location:" . CONTROLLERS_ADMIN . "");
        } else {
            setcookie('id_user', $id, time() + 3600);
            setcookie('role', $role, time() + 3600);
            setcookie('error', "<script>alert('Bạn đăng nhập tài khoản thành công');</script>", time() + 48000);
            header("location:" . CONTROLLERS_USER . "");
        }
    }
    if (empty($id)) {
        setcookie('error', "<script>alert('Bạn nhập sai tài khoản mật khẩu');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=login");
    }
}

// Xác thực OTP
if (isset($_POST['verify_otp'])) {
    $email = $_SESSION['verify_email'];
    $otp_input = $_POST['otp_code'];
    
    $result = $post->check_otp_valid($email, $otp_input);
    
    if (!empty($result)) {
        // OTP đúng, cập nhật is_verified = 1
        $post->verify_otp($email, $otp_input);
        
        // Xóa session
        unset($_SESSION['verify_email']);
        unset($_SESSION['verify_name']);
        
        setcookie('error', "<script>alert('Xác thực thành công! Bạn có thể đăng nhập ngay.');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=login");
        exit;
    } else {
        $error['otp'] = "<script>alert('Mã OTP không đúng hoặc đã hết hạn!');</script>";
    }
}

// Gửi lại OTP
if (isset($_POST['resend_otp'])) {
    $email = $_SESSION['verify_email'];
    
    // Sinh OTP mới
    $new_otp = sprintf("%06d", rand(0, 999999));
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $new_expires = date('Y-m-d H:i:s', strtotime('+5 minutes'));
    
    // Cập nhật OTP mới
    $post->resend_otp($email, $new_otp, $new_expires);
    
    // Gửi email
    $user_data = $post->get_user_by_email($email);
    $name = $user_data[0]['name'];
    
    $emailTitle = 'Mã OTP xác thực tài khoản - Shop BBK';
    $emailContent = "
        <div style='font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px;'>
                <h2 style='color: #333; text-align: center;'>Mã OTP Mới</h2>
                <p style='color: #666; font-size: 16px;'>Xin chào <strong>$name</strong>,</p>
                <div style='background-color: #f8f9fa; padding: 20px; text-align: center; margin: 20px 0; border-radius: 5px;'>
                    <p style='color: #666; margin: 0 0 10px 0;'>Mã OTP mới của bạn là:</p>
                    <h1 style='color: #007bff; font-size: 36px; margin: 10px 0; letter-spacing: 5px;'>$new_otp</h1>
                    <p style='color: #999; font-size: 14px; margin: 10px 0 0 0;'>Mã này có hiệu lực trong 5 phút</p>
                </div>
            </div>
        </div>
    ";
    $mail->sendMail($emailTitle, $emailContent, $email);
    
    setcookie('error', "<script>alert('Đã gửi lại mã OTP mới!');</script>", time() + 48000);
    header("location:" . CONTROLLERS_USER . "?action=verify_otp");
    exit;
}


if (isset($_POST['gui_ma_mk'])) {
    var_dump($_POST);
    $email = $_POST['email'];
    foreach ($post->get_val('users') as $val) {
        if ($email != $val['email']) {
            $error['two'] = "<script>alert('Email này chưa được đăng ký');</script>";
        } else {
            $save_id = $val['id_user'];
        }
    }

    if (!empty($save_id)) {
        $macode = rand(100000, 10000000);
        $post->update_ma_code($save_id, $macode);
        $mail->sendMail('Mã để lấy mật khẩu tài khoản của shop BBK', 'Mã của bạn là: ' . $macode, $email);
        setcookie('error', "<script>alert('Bạn gửi mã thành công vào email để nhận mã');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=doimk_quen");
    }
}

if (isset($_POST['doi_mk_quen'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $pass2 = $_POST['pass2'];
    $code = $_POST['code'];
    foreach ($post->get_val('users') as $val) {
        if ($code != $val['code_mk'] && $email != $val['email']) {
            $error['one'] = "<script>alert('Bạn nhập sai mã hoặc mail để đổi mật khẩu');</script>";
        } else {
            $save_id = '';
            $save_id = $val['id_user'];
        }
    }
    // if($pass != $pass2){
    //     $error['two'] = "<script>alert('Bạn nhập mật khẩu không khớp');</script>";
    // }

    if (!empty($save_id)) {
        $post->update_mk($pass, $save_id, 'code_mk', $code);
        setcookie('error', "<script>alert('Bạn đổi mật khẩu thành công');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=login");
    }
}

if (isset($_POST['doi_tt'])) {
    $phone = $_POST['phone'];
    $name = $_POST['name'];
    $adress = $_POST['adress'];
    $avatar = $_FILES['avatar']['name'];
    $tmp = $_FILES['avatar']['tmp_name'];

    if (empty($avatar)) {
        foreach ($post->get_val_id('users', 'id_user', $id) as $val) {
            $post->update_user($phone, $name, $adress, $val['avatar'], $id);
        }
    } else {
        move_uploaded_file($tmp, "../public/img/" . $avatar);
        $post->update_user($phone, $name, $adress, $avatar, $id);
    }
    $error['one'] = "<script>alert('Bạn sửa thành công');</script>";
}

if (isset($_POST['doi_mk'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    if (empty($email) || empty($pass)) {
        $error['one'] = "<script>alert('Bạn nhập thông tin chưa đầy đủ');</script>";
    }
    if (empty($error['one'])) {
        foreach ($post->get_val_id('users', 'id_user', $id) as $val) {
            if ($email == $val['email']) {
                $post->update_mk($pass, $id);
                $error['two'] = "<script>alert('Bạn đổi mật khẩu thành công');</script>";
            } else {
                $error['two'] = "<script>alert('Bạn chưa nhập đúng email');</script>";
            }
        }
    }
}
//-------------------------submit review with rating---------------------------
if (isset($_POST['submit_review'])) {
    if (isset($id)) {
        $id_pro = $_GET['id_chitiet'];
        $id_user = $id;
        $comment = $_POST['comment'];
        $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
        
        // Handle image uploads
        $review_images = [];
        if (!empty($_FILES['review_images']['name'][0])) {
            $upload_dir = "../public/img/reviews/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            foreach ($_FILES['review_images']['name'] as $key => $filename) {
                if (!empty($filename)) {
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                    $new_filename = uniqid() . '_' . time() . '.' . $ext;
                    $target = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['review_images']['tmp_name'][$key], $target)) {
                        $review_images[] = $new_filename;
                    }
                }
            }
        }
        
        insert_review_with_rating($comment, $rating, $review_images, $id_pro, $id_user);
        setcookie('error', "<script>alert('Đánh giá của bạn đã được gửi và đang chờ duyệt!');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=chitiet&id_chitiet=" . $_GET['id_chitiet']);
    } else {
        header("location:" . CONTROLLERS_USER . "?action=chitiet&id_chitiet=" . $_GET['id_chitiet']);
    }
}
//-----------------------love------------------------------------------
if (isset($_GET['id_like'])) {
    if (isset($_COOKIE['id_user'])) {
        $check = $post->check_loves($_GET['id_like'], $id);
        if (!$check) {
            $post->insert_loves($_GET['id_like'], $_COOKIE['id_user']);
            header("location:" . CONTROLLERS_USER);
        } else {
            setcookie('error', "<script>alert('Bạn đã từng thêm vào yêu thích');</script>", time() + 48000);
            header("location:" . CONTROLLERS_USER);
        }
    } else {
        setcookie('error', "<script>alert('Bạn chưa có tài khoản');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER);
    }
}
//----------------------nav-----------------------------------
if (isset($id)) {
    $tym = 0;
    if (!empty($post->get_val_id('loves', 'user_id', $id))) {
        foreach ($post->get_val_id('loves', 'user_id', $id) as $val) :
            $tym++;
        endforeach;
    }
} else {
    $tym = 0;
}

$gh_nav = 0;
if (isset($_SESSION['cart_pro'])) {
    $tong = 0;
    foreach ($_SESSION['cart_pro'] as $val) {
        extract($val);
        $tong += 1;
    }
    $gh_nav = $tong;
} else {
    $gh_nav = 0;
}
//----------------------------------lienhe----------------------------------
if (isset($_POST['lienhe'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['title']) || empty($_POST['content'])) {
        $kt = "kt";
        setcookie('error', "<script>alert('Bạn nhập chưa đầy đủ thông tin');</script>", time() + 48000);
    }
    if (empty($kt)) {
        $mail->sendMail('Gmail: ' . $email, $title . '<br> Đối tượng tên là: ' . $name . '<br> Nội dung liên hê: ' . $content, 'bachctph16049@fpt.edu.vn');
        header("location:" . CONTROLLERS_USER . "?action=contact");
    }
}
//------------------------------them vao gio hang-----------------------------


if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id_chitiet'];
    $save = $post->get_val_id('products', 'id_pro', $id);
    foreach ($post->get_val_id('products', 'id_pro', $id) as $val) {
        extract($val);
        $save_img = $image_pro;
        $save_title = $title_pro;
        $save_price = $price_pro;
        $save_quantity = $_POST['quantity'];
        $save_sale = $sale_pro;
    }
    if (!isset($_SESSION['cart_pro'][$id]) || !array_key_exists($id, $_SESSION['cart_pro'])) {
        $_SESSION['cart_pro'][$id] = array(
            'id_pro' => $id,
            'anh_pro' => $save_img,
            'title_pro' => $save_title,
            'price_pro' => $save_price,
            'quantity_pro' =>  $save_quantity,
            'sale_pro' => $save_sale
        );
    } else {
        $_SESSION['cart_pro'][$id]['quantity_pro'] += $save_quantity;
    }

    setcookie('error', "<script>alert('Bạn thêm hàng thành công');</script>", time() + 48000);
    header("location:" . CONTROLLERS_USER . "?action=chitiet&id_chitiet=" . $id);
}

//-----------------------------checkbox chuyen hang---------------------------------
if ($_GET['action'] == "dathang") {

    //--------gửi id và số lượng tạo mảng mới--------------
    if (isset($_POST['capnhat_cart'])) {
        foreach ($_POST['number_cart'] as $key => $val) {
            foreach ($_POST['id_cart'] as $key2 => $val2) {
                if ($key == $key2) {
                    // echo $val;
                    // echo '<br>';
                    // echo $val2;
                    $mang[$val2] = $val;
                }
            }
        }
        //--------cập nhật sản phẩm--------------
        foreach ($mang as $key1 => $val1) {
            foreach ($_SESSION['cart_pro'] as $key2 => $val2) {
                if ($key1 == $key2) {
                    $_SESSION['cart_pro'][$key2]['quantity_pro'] = $val1;
                    header("location:" . CONTROLLERS_USER . "?action=card");
                }
            }
        }
    }

    //--------gửi dữ liệu check qua trang đặt hàng--------------
    if (isset($_POST['detal_check'])) {
        if (!empty($_POST['checkbox'])) {
            //unset($_SESSION['dattrong']);
            // var_dump($_POST['checkbox']);
            // var_dump($_SESSION['cart_pro']);
            foreach ($_SESSION['cart_pro'] as $key => $val) {
                extract($val);
                foreach ($_POST['checkbox'] as $val2) {
                    if ($key == $val2) {
                        $_SESSION['mang_dathang'][$val2] = array( // mảng con nó sẽ lặp 2 lần và bị trùng key sẽ bị lỗi nên phải thêm key mới là $val2 để phân biệt
                            'id_pro' => $id_pro,
                            'anh_pro' => $anh_pro,
                            'title_pro' => $title_pro,
                            'price_pro' => $price_pro,
                            'quantity_pro' => $quantity_pro,
                            'sale_pro' => $sale_pro
                        );
                    }
                }
            }
            // var_dump($mang_dathang);
        } else {
            setcookie('error', "<script>alert('Bạn chưa chọn sản phẩm');</script>", time() + 48000);
            //$_SESSION['dattrong'] = "<script>alert('Bạn chưa chọn sản phẩm');</script>";
            header("location:" . CONTROLLERS_USER . "?action=card"); //chuyển trang nên phải dùng session
        }
    }
}
//------------------------------dat hang vao database---------------------
//------------------------------dat hang vao database---------------------
if (isset($_POST['thanhtoan_donhang'])) {
    $name = $_POST['ten_dathang'];
    $diachi = $_POST['diachi_dathang'];
    $email = $_POST['email_dathang'];
    $phone = $_POST['phone_dathang'];
    $content = $_POST['noidung_dathang'];
    $tong_products = $_POST['tong_all'];
    
    // New fields
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'COD';
    $shipping_method = isset($_POST['shipping_method']) ? $_POST['shipping_method'] : 'standard';
    $bank_code = isset($_POST['bank_code']) ? $_POST['bank_code'] : '';
    
    // Calculate total with shipping
    $shipping_fee = ($shipping_method == 'express') ? 30000 : 0;
    $tong = $tong_products + $shipping_fee;
    
    // Append extra info to content if needed (since DB table structure might be fixed)
    $extra_info = "";
    if ($shipping_method == 'express') $extra_info .= " [Giao hàng nhanh]";
    if ($payment_method == 'VNPAY' && !empty($bank_code)) $extra_info .= " [NH: $bank_code]";
    if ($payment_method == 'STORE') $extra_info .= " [Thanh toán tại cửa hàng]";
    
    $full_content = $content . $extra_info;

    if (empty($name) || empty($diachi) || empty($email) || empty($phone)) {
        setcookie('error', "<script>alert('Bạn chưa nhập đầy đủ thông tin');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=card"); // Redirect back to cart if error
    } else {
        $zero = 0;
        //them tong don hang
        $post->insert_order($tong, $phone, $email, $diachi, $name, $full_content, $payment_method, $shipping_method, $shipping_fee);

        //tao chi tiet san pham vao mang moi 
        $products_for_email = [];
        
        foreach($_POST['id_dathang'] as $key => $val) {
             // Reconstruct product array matching original loop structure
             // Note: The original code logic was a bit convoluted with double loops. 
             // We'll trust the original logic but also capture data for email.
             
             // Since $_POST['quantity_dathang'] corresponds by index to $_POST['id_dathang']
             // We can just use the index $key directly
             if(isset($_POST['quantity_dathang'][$key])) {
                 $save[$zero] = array(
                     'id' => $val,
                     'quantity' => $_POST['quantity_dathang'][$key]
                 );
                 $zero++;
             }
        }

        //lay id tong don hang vua them lam tham so truyen vao va lay cai mang moi tao them vao
        $current_order_id = 0;
        $order_html_items = "";
        
        foreach ($post->id_order() as $val) :
            $current_order_id = $val['id'];
            foreach ($save as $val2) {
                extract($val2);
                $post->insert_order_detail($quantity, $val['id'], $id);
                
                // Get product details for email
                $prod_info = $post->get_val_id('products', 'id_pro', $id);
                if (!empty($prod_info)) {
                    $p_name = $prod_info[0]['title_pro'];
                    $p_price = number_format($prod_info[0]['price_pro']);
                    $p_img = IMAGE . $prod_info[0]['image_pro'];
                    $p_total = number_format($prod_info[0]['price_pro'] * $quantity);
                    
                    $order_html_items .= "
                    <div style='border-bottom: 1px solid #eee; padding: 10px 0; display: flex;'>
                        <img src='$p_img' style='width: 50px; height: 50px; object-fit: cover; margin-right: 10px;'>
                        <div>
                            <p style='margin: 0;'><strong>$p_name</strong></p>
                            <p style='margin: 0; color: #666;'>$quantity x $p_price đ = $p_total đ</p>
                        </div>
                    </div>";
                }
            }
        endforeach;

        //cap nhat lai kho hang 
        foreach ($post->get_val('products') as $val) : extract($val);
            foreach ($save as $val2) {
                extract($val2);
                if ($id == $id_pro) { //so sanh 2 id roi cap nhat lai gio hang
                    $quantity_save = 0;
                    $quantity_save = $quantity_pro - $quantity;
                    $post->update_quantity($quantity_save, $id);
                    unset($_SESSION['cart_pro'][$id]);
                }
            }
        endforeach;

        // --- SEND CONFIRMATION EMAIL ---
        $order_details = [
            'payment_method' => ($payment_method == 'STORE') ? 'Thanh toán tại cửa hàng' : (($payment_method == 'VNPAY') ? "VNPay ($bank_code)" : 'Thanh toán khi nhận hàng (COD)'),
            'shipping_method' => ($shipping_method == 'express') ? 'Giao hàng nhanh' : 'Giao hàng tiêu chuẩn',
            'products_html' => $order_html_items,
            'subtotal' => number_format($tong_products),
            'shipping_fee' => number_format($shipping_fee),
            'total' => number_format($tong)
        ];
        
        // This function is in extended_functions.php which is included in function.php
        if (function_exists('send_order_confirmation_email')) {
            send_order_confirmation_email($current_order_id, $email, $name, $order_details);
        }
        
        if (isset($_COOKIE['id_user'])) {
            $id_user = $_COOKIE['id_user'];
            foreach ($post->id_order() as $val) :
                extract($val);
                $post->insert_histrory($id_user, $id); //phải tạo mới 1 bảng lưu lịch sử vì dùng giỏ hàng bằng session
            endforeach;
        }

        // --- VNPAY REDIRECT ---
        if ($payment_method == 'VNPAY') {
            require_once dirname(dirname(__DIR__)) . '/models/vnpay_config.php';
            
            $vnp_TxnRef = $current_order_id; // Using order ID
            $vnp_OrderInfo = "Thanh toan don hang #" . $vnp_TxnRef;
            $vnp_OrderType = "billpayment";
            $vnp_Amount = $tong * 100;
            $vnp_Locale = 'vn';
            $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
            
            $inputData = array(
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $vnp_TmnCode,
                "vnp_Amount" => $vnp_Amount,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date('YmdHis'),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $vnp_IpAddr,
                "vnp_Locale" => $vnp_Locale,
                "vnp_OrderInfo" => $vnp_OrderInfo,
                "vnp_OrderType" => $vnp_OrderType,
                "vnp_ReturnUrl" => $vnp_Returnurl,
                "vnp_TxnRef" => $vnp_TxnRef
            );

            if (isset($bank_code) && $bank_code != "") {
                $inputData['vnp_BankCode'] = $bank_code;
            }

            ksort($inputData);
            $query = "";
            $i = 0;
            $hashdata = "";
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                } else {
                    $hashdata .= urlencode($key) . "=" . urlencode($value);
                    $i = 1;
                }
                $query .= urlencode($key) . "=" . urlencode($value) . '&';
            }

            $vnp_Url = $vnp_Url . "?" . $query;
            if (isset($vnp_HashSecret)) {
                $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);
                $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
            }
            header('Location: ' . $vnp_Url);
            die();
        }



        if ($payment_method == 'VNPAY') {
            require_once("../models/vnpay_config.php");
            
            $vnp_TxnRef = $current_order_id; //Mã đơn hàng. Trong thực tế Merchant cần insert đơn hàng vào DB và gửi mã này sang VNPAY
            $vnp_OrderInfo = 'Thanh toan don hang ' . $vnp_TxnRef;
            $vnp_OrderType = 'billpayment';
            $vnp_Amount = $tong * 100;
            $vnp_Locale = 'vn';
            $vnp_BankCode = isset($_POST['bank_code']) && !empty($_POST['bank_code']) ? $_POST['bank_code'] : ''; 
            $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
            
            $inputData = array(
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $vnp_TmnCode,
                "vnp_Amount" => $vnp_Amount,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date('YmdHis'),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $vnp_IpAddr,
                "vnp_Locale" => $vnp_Locale,
                "vnp_OrderInfo" => $vnp_OrderInfo,
                "vnp_OrderType" => $vnp_OrderType,
                "vnp_ReturnUrl" => $vnp_Returnurl,
                "vnp_TxnRef" => $vnp_TxnRef,
            );
            
            if (isset($vnp_BankCode) && $vnp_BankCode != "") {
                $inputData['vnp_BankCode'] = $vnp_BankCode;
            }
            
            ksort($inputData);
            $query = "";
            $i = 0;
            $hashdata = "";
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                } else {
                    $hashdata .= urlencode($key) . "=" . urlencode($value);
                    $i = 1;
                }
                $query .= urlencode($key) . "=" . urlencode($value) . '&';
            }
            
            // Remove trailing '&'
            $query = rtrim($query, '&');
            
            $vnp_Url = $vnp_Url . "?" . $query;
            if (isset($vnp_HashSecret)) {
                $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);
                $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;
            }
            
            // Debug: Uncomment để xem URL
            // echo "Redirect URL: " . $vnp_Url;
            // die();
            
            header('Location: ' . $vnp_Url);
            die();
        } else {
            // COD Logic
            $mail1 = $mail->sendMail('Cảm ơn bạn đặt hàng tại shop BBK', $name . ' bạn đặt hàng thành công và chờ xử lý đơn hàng', $email);
            setcookie('error', "<script>alert('Bạn mua hàng thành công');</script>", time() + 48000);
            header("location:" . CONTROLLERS_USER . "?action=card");
        }
    }
}

if (isset($_POST['lichsu_sdt'])) {
    if (isset($_SESSION['phone'])) {
        unset($_SESSION['phone']);
    }

    foreach ($post->get_val('orders') as $val) {
        extract($val);
        if ($_POST['phone'] == $phone_order) {
            $save = $_POST['phone'];
            break;
        }
        //  else { 
        //     setcookie('error', "<script>alert('Số điện thoại này chưa từng đặt hàng');</script>", time() + 48000);
        //     header("location:" . CONTROLLERS_USER . "?action=lichsu");
        // }
    }

    if (!empty($save)) {
        $_SESSION['phone'] =  $save;
    } else {
        setcookie('error', "<script>alert('Số điện thoại này chưa từng đặt hàng');</script>", time() + 48000);
        header("location:" . CONTROLLERS_USER . "?action=lichsu");
    }
}




//------------------------------Address Management-----------------------------
// Add Address
if (isset($_POST['add_address_submit'])) {
    if (isset($_COOKIE['id_user'])) {
        $user_id = $_COOKIE['id_user'];
        $data = [
            'full_name' => $_POST['full_name'],
            'phone' => $_POST['phone'],
            'address' => $_POST['address'],
            'city' => $_POST['city'],
            'district' => $_POST['district'],
            'ward' => $_POST['ward'],
            'is_default' => isset($_POST['is_default']) ? 1 : 0
        ];
        
        if (function_exists('add_user_address')) {
            add_user_address($user_id, $data);
            setcookie('error', "<script>alert('Thêm địa chỉ thành công');</script>", time() + 3000);
        }
        header("location:" . CONTROLLERS_USER . "?action=address");
    } else {
        header("location:" . CONTROLLERS_USER . "?action=login");
    }
}

// Update Address
if (isset($_POST['update_address_submit'])) {
    if (isset($_COOKIE['id_user'])) {
        $user_id = $_COOKIE['id_user'];
        $address_id = $_POST['address_id'];
        $data = [
            'full_name' => $_POST['full_name'],
            'phone' => $_POST['phone'],
            'address' => $_POST['address'],
            'city' => $_POST['city'],
            'district' => $_POST['district'],
            'ward' => $_POST['ward'],
            'is_default' => isset($_POST['is_default']) ? 1 : 0
        ];
        
        if (function_exists('update_user_address')) {
            update_user_address($address_id, $user_id, $data);
            setcookie('error', "<script>alert('Cập nhật địa chỉ thành công');</script>", time() + 3000);
        }
        header("location:" . CONTROLLERS_USER . "?action=address");
    }
}

// Delete Address
if (isset($_GET['action']) && $_GET['action'] == "delete_address") {
    if (isset($_COOKIE['id_user']) && isset($_GET['id'])) {
        $user_id = $_COOKIE['id_user'];
        $address_id = $_GET['id'];
        
        if (function_exists('delete_user_address')) {
            delete_user_address($address_id, $user_id);
            setcookie('error', "<script>alert('Xóa địa chỉ thành công');</script>", time() + 3000);
        }
        header("location:" . CONTROLLERS_USER . "?action=address");
    }
}

// Set Default Address
if (isset($_GET['action']) && $_GET['action'] == "set_default_address") {
    if (isset($_COOKIE['id_user']) && isset($_GET['id'])) {
        $user_id = $_COOKIE['id_user'];
        $address_id = $_GET['id'];
        
        if (function_exists('set_default_address')) {
            set_default_address($address_id, $user_id);
            setcookie('error', "<script>alert('Đã đặt làm địa chỉ mặc định');</script>", time() + 3000);
        }
        header("location:" . CONTROLLERS_USER . "?action=address");
    }
}

//-----------------------------------------Advanced Filter-----------------------------------

// Build filter parameters from GET request
$filter_params = [];

if (!empty($_GET['search'])) {
    $filter_params['search'] = $_GET['search'];
}
if (!empty($_GET['cate_id'])) {
    $filter_params['cate_id'] = $_GET['cate_id'];
}
if (!empty($_GET['brand'])) {
    $filter_params['brand'] = $_GET['brand'];
}
if (!empty($_GET['min_price'])) {
    $filter_params['min_price'] = $_GET['min_price'];
}
if (!empty($_GET['max_price'])) {
    $filter_params['max_price'] = $_GET['max_price'];
}
if (!empty($_GET['min_rating'])) {
    $filter_params['min_rating'] = $_GET['min_rating'];
}
if (!empty($_GET['color'])) {
    $filter_params['color'] = $_GET['color'];
}
if (!empty($_GET['size'])) {
    $filter_params['size'] = $_GET['size'];
}
if (!empty($_GET['sort'])) {
    $filter_params['sort'] = $_GET['sort'];
}

// Get total count for pagination
$tongsp = count_filtered_products_data($filter_params);

// Pagination
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$items_per_page = 12;
$mang = phantrang($tongsp, $items_per_page, $page);

// Add pagination to filter params
$filter_params['limit'] = $items_per_page;
$filter_params['offset'] = $mang['start'];

// Get filtered products
$save_dm = filter_products_advanced($filter_params);

// Legacy support for old filter form (if still used)
if (isset($_POST['loc'])) {
    //loc hang va gia
    $mang_gia = explode('-', $_POST['price']);
    $mang_gia[1] = !empty($mang_gia[1]) ? $mang_gia[1] : 0;
    $id_cate = !empty($_POST['cate']) ? $_POST['cate'] : '';
    $save_dm = $post->loc_sp($mang_gia[0], $mang_gia[1], $id_cate);

    // lay tong so san pham dc loc theo gia va hang cho vao lam tong sp

    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $sp_dtb = $post->get_val('products');
    $tongsp = count($save_dm);

    $mang = phantrang($tongsp, 4, $page);
    // var_dump($mang);

    $save_dm = $post->loc_sp($mang_gia[0], $mang_gia[1], $id_cate, '', $mang['start'], $mang['sp']);
}

if (isset($_POST['timkiem'])) {
    $save_dm = $post->loc_sp(0, 0, '', $_POST['search']);
    // lay tong so san pham dc loc ten cho vao lam tong sp
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $sp_dtb = $post->get_val('products');
    $tongsp = count($save_dm);
    $mang = phantrang($tongsp, 4, $page);
    $save_dm = $post->loc_sp(0, 0, '', $_POST['search'], $mang['start'], $mang['sp']);
}

//------------------------------Product Comparison-----------------------------
// Add to comparison
if (isset($_GET['add_to_compare'])) {
    $product_id = $_GET['add_to_compare'];
    $user_id = isset($_COOKIE['id_user']) ? $_COOKIE['id_user'] : null;
    $session_id = session_id();
    
    $result = add_to_comparison($product_id, $user_id, $session_id);
    
    if ($result['success']) {
        setcookie('error', "<script>alert('{$result['message']}');</script>", time() + 3000);
    } else {
        setcookie('error', "<script>alert('{$result['message']}');</script>", time() + 3000);
    }
    
    // Redirect back to previous page
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("location:" . $_SERVER['HTTP_REFERER']);
    } else {
        header("location:" . CONTROLLERS_USER);
    }
    exit;
}

// Remove from comparison
if (isset($_GET['remove_from_compare'])) {
    $product_id = $_GET['remove_from_compare'];
    $user_id = isset($_COOKIE['id_user']) ? $_COOKIE['id_user'] : null;
    $session_id = session_id();
    
    $result = remove_from_comparison($product_id, $user_id, $session_id);
    
    setcookie('error', "<script>alert('{$result['message']}');</script>", time() + 3000);
    
    // Redirect back to previous page
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("location:" . $_SERVER['HTTP_REFERER']);
    } else {
        header("location:" . CONTROLLERS_USER);
    }
    exit;
}

// Clear all comparison
if (isset($_GET['clear_compare'])) {
    $user_id = isset($_COOKIE['id_user']) ? $_COOKIE['id_user'] : null;
    $session_id = session_id();
    
    $result = clear_comparison($user_id, $session_id);
    
    setcookie('error', "<script>alert('{$result['message']}');</script>", time() + 3000);
    header("location:" . CONTROLLERS_USER . "?action=compare");
    exit;
}

// Get comparison count for navigation
$compare_count = 0;
if (isset($id)) {
    $compare_count = get_comparison_count($id, session_id());
} else {
    $compare_count = get_comparison_count(null, session_id());
}

//------------------------------Customer Feedback-----------------------------
if (isset($_GET['action']) && $_GET['action'] == 'submit_feedback' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = isset($_COOKIE['id_user']) ? $_COOKIE['id_user'] : null;
    
    $feedback_data = [
        'user_id' => $user_id,
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'phone' => isset($_POST['phone']) ? $_POST['phone'] : '',
        'category' => $_POST['category'],
        'subject' => $_POST['subject'],
        'message' => $_POST['message']
    ];
    
    $result = submit_feedback($feedback_data);
    
    setcookie('error', "<script>alert('{$result['message']}');</script>", time() + 3000);
    header("location:" . CONTROLLERS_USER . "?action=feedback");
    exit;
}


//----------------------------------------kiểm lỗi---------------------------------------------/
if (isset($_COOKIE['error'])) {
    echo $_COOKIE['error'];
    setcookie('error', "", time() - 48000);
}
if (!empty($error['one'])) {
    echo $error['one'];
}
if (!empty($error['two'])) {
    echo $error['two'];
}
