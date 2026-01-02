
<div class="container main__one mt-5">
    <div class="header clearfix">
        <h3 class="text-muted">KẾT QUẢ THANH TOÁN VNPAY</h3>
    </div>
    <div class="table-responsive">
        <?php
        require_once("../models/vnpay_config.php");
        $vnp_SecureHash = $_GET['vnp_SecureHash'];
        $inputData = array();
        foreach ($_GET as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        ?>
        <div class="form-group">
            <label >Mã đơn hàng:</label>
            <label><?php echo $_GET['vnp_TxnRef'] ?></label>
        </div>    
        <div class="form-group">
            <label >Số tiền:</label>
            <label><?php echo number_format($_GET['vnp_Amount'] / 100) ?> VND</label>
        </div>  
        <div class="form-group">
            <label >Nội dung thanh toán:</label>
            <label><?php echo $_GET['vnp_OrderInfo'] ?></label>
        </div> 
        <div class="form-group">
            <label >Mã phản hồi (vnp_ResponseCode):</label>
            <label><?php echo $_GET['vnp_ResponseCode'] ?></label>
        </div> 
        <div class="form-group">
            <label >Mã GD Tại VNPAY:</label>
            <label><?php echo $_GET['vnp_TransactionNo'] ?></label>
        </div> 
        <div class="form-group">
            <label >Mã Ngân hàng:</label>
            <label><?php echo $_GET['vnp_BankCode'] ?></label>
        </div> 
        <div class="form-group">
            <label >Thời gian thanh toán:</label>
            <label><?php echo $_GET['vnp_PayDate'] ?></label>
        </div> 
        <div class="form-group">
            <label >Kết quả:</label>
            <label>
                <?php
                if ($secureHash == $vnp_SecureHash) {
                    if ($_GET['vnp_ResponseCode'] == '00') {
                        echo "<span style='color:blue' class='h4'>Giao dịch thành công</span>";
                        
                        // Update order status and history
                        require_once("../models/function.php");
                        $post = new xuly();
                        $order_id = $_GET['vnp_TxnRef'];
                        
                        // Update order status to 2 (Paid/Confirmed?) - Assuming 0 is Pending, 1 is Shipping, 2 is Completed/Paid. 
                        // However, strictly speaking, 0=Chờ xác nhận, 1=Đang giao, 2=Hoàn thành.
                        // If paid, it should probably be '0' (Confirmed and waiting for shipping) or customized.
                        // But let's check what '0' implies. 0 is 'Chờ xác nhận'.
                        // If payment is successful, we should probably keep it as 0 (Confirmed) or move to 1?
                        // Usually online payment success -> Confirmed.
                        // But wait, if previous status was just created, it's equivalent to 0.
                        // The user issue is 'not updating'.
                        // Maybe they want to ensure it's recorded.
                        // Let's set it to 0 (Confirming it's a valid order) or maintain it.
                        // Actually, let's explicitly set it to 0 ensures it's not some invalid state.
                        $post->gui_dh(0, $order_id); 
                        
                        // Ensure history link exists
                        if (isset($_COOKIE['id_user'])) {
                            $user_id = $_COOKIE['id_user'];
                            // Check if history exists
                            $check_hist_sql = "SELECT * FROM `histrorys` WHERE `id_user` = '$user_id' AND `id_order` = '$order_id'";
                            $hist = $post->select($check_hist_sql);
                            if (empty($hist)) {
                                $post->insert_histrory($user_id, $order_id);
                            }
                        }
                        
                    } else {
                        echo "<span style='color:red' class='h4'>Giao dịch không thành công</span>";
                    }
                } else {
                    echo "<span style='color:red' class='h4'>Chữ ký không hợp lệ</span>";
                }
                ?>
            </label>
        </div> 
        <div class="mt-4">
            <a href="<?= CONTROLLERS_USER ?>" class="btn btn-primary">Về trang chủ</a>
            <a href="<?= CONTROLLERS_USER ?>?action=lichsu" class="btn btn-success">Xem lịch sử đơn hàng</a>
        </div>
    </div>
</div>  
