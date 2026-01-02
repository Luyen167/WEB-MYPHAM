<main class="main__one mt-3 container-xl">
    <div class="tieude-main p-3 mt-3">
        <a href="">
            <span class="text-white"><i class="fab fa-shopify"></i> Tiến hành thanh toán</span>
        </a>
    </div>
    <form action="" class="container" method="post">
        <div class="list">
            <table class="list_card">
                <tr class="list_card_name">
                    <th>Image</th>
                    <th>Tên sản phẩm</th>
                    <th>Price</th>
                    <th>Số lượng</th>
                    <th>Giá sale</th>
                    <th>Tổng</th>
                </tr>
                <?php
                $tong = 0;
                $tongall = 0;
                if (isset($_SESSION['mang_dathang']) && is_array($_SESSION['mang_dathang'])) {
                    foreach ($_SESSION['mang_dathang'] as $val) : extract($val); ?>
                    <tr class="list_card_item list_like_item">
                        <td><img src="<?= IMAGE ?><?= $anh_pro ?>" alt=""></td>
                        <td><?= $title_pro ?></td>
                        <td><?= number_format($price_pro) ?></td>
                        <td><?= $quantity_pro ?></td>
                        <td><?= number_format($sale_chinh = $price_pro - $price_pro * ($sale_pro / 100)) ?></td>
                        <td><?= number_format($tong = $quantity_pro * $sale_chinh) ?></td>
                    </tr>
                    <?php $tongall += $tong ?>
                    <input type="text" name="id_dathang[]" value="<?= $id_pro ?>" hidden>
                    <input type="number" name="quantity_dathang[]" value="<?= $quantity_pro ?>" hidden>
                    <?php endforeach;
                } else {
                    echo '<tr><td colspan="6" class="text-center p-4">Giỏ hàng trống. Vui lòng thêm sản phẩm vào giỏ hàng.</td></tr>';
                }
                ?>
            </table>
        </div>

        <div class="row dat_hang ">
            <div class="col-xl-5 col-12">
                <div class="row" style="height:100%">
                    <div class="tieude-main p-3 mt-3">
                        <a href="">
                            <span class="text-white"><i class="far fa-heart"></i> Nhập thông tin</span>
                        </a>
                    </div>
                    <div class="col-12 dat_hang_2 box_main_cart_sp h-100">
                        <div class="form mt-3">
                            <table class="don">
                                <div class="input__form__icon card">
                                    <i class="far fa-user"></i>
                                    <input class=" nhap_input_login" type="text" name="ten_dathang" placeholder="Tên của bạn" value="<?= $name = isset($name) ? $name : ""; ?>">
                                </div>
                                <div class="input__form__icon card">
                                    <i class="far fa-address-card"></i>
                                    <input class=" nhap_input_login" type="text" name="diachi_dathang" placeholder="địa chỉ của bạn" value="<?= $diachi = isset($diachi) ?  $diachi : ""; ?>">
                                </div>
                                <div class="input__form__icon card">
                                    <i class="far fa-envelope"></i>
                                    <input class=" nhap_input_login" type="email" name="email_dathang" id="" placeholder="Email của bạn" value="<?= $gmail = isset($gmail) ? $gmail : ""; ?>">
                                </div>
                                <div class="input__form__icon card ">
                                    <i class="fas fa-phone"></i>
                                    <input class=" nhap_input_login" type="number" name="phone_dathang" placeholder="Phone của bạn" value="<?= $sdt = isset($sdt) ? $sdt : ""; ?>">
                                </div>
                                <div class="card p-3">
                                    <i class="far fa-address-card fs-4"></i>
                                    <textarea name="noidung_dathang" id="" cols="30" rows="10" placeholder="Nhập nội dung"></textarea>
                                </div>
                            </table>
                            
                            <!-- Shipping Method -->
                            <div class="shipping-method mt-3 p-3 card">
                                <h5><i class="fas fa-shipping-fast"></i> Hình thức giao hàng</h5>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="shipping_method" id="shipping_standard" value="standard" checked>
                                    <label class="form-check-label" for="shipping_standard">
                                        <strong>Giao hàng tiêu chuẩn</strong> - Miễn phí
                                        <br><small class="text-muted">Giao trong 3-5 ngày làm việc</small>
                                    </label>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="shipping_method" id="shipping_express" value="express">
                                    <label class="form-check-label" for="shipping_express">
                                        <strong>Giao hàng nhanh</strong> - 30,000đ
                                        <br><small class="text-muted">Giao trong 1-2 ngày làm việc</small>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Payment Method -->
                            <div class="payment-method mt-3 p-3 card">
                                <h5><i class="fas fa-credit-card"></i> Phương thức thanh toán</h5>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="COD" checked>
                                    <label class="form-check-label" for="payment_cod">
                                        <i class="fas fa-money-bill-wave text-success"></i> <strong>Thanh toán khi nhận hàng (COD)</strong>
                                        <br><small class="text-muted">Thanh toán bằng tiền mặt khi nhận hàng</small>
                                    </label>
                                </div>
                                
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_vnpay" value="VNPAY">
                                    <label class="form-check-label" for="payment_vnpay">
                                        <strong>Thanh toán qua VNPay</strong>
                                        <img src="https://vnpay.vn/assets/img/logo-primary.svg" alt="VNPay" style="height: 20px; margin-left: 10px;">
                                        <br><small class="text-muted">ATM/Internet Banking, Visa, MasterCard</small>
                                    </label>
                                    <div class="mt-2" id="bank_code_select" style="display: none; margin-left: 20px;">
                                        <label for="bank_code" class="form-label">Chọn ngân hàng</label>
                                        <select name="bank_code" id="bank_code" class="form-select">
                                            <option value="">Không chọn</option>
                                            <option value="NCB">Ngân hàng NCB</option>
                                            <option value="AGRIBANK">Ngân hàng Agribank</option>
                                            <option value="SCB">Ngân hàng SCB</option>
                                            <option value="SACOMBANK">Ngân hàng Sacombank</option>
                                            <option value="EXIMBANK">Ngân hàng EximBank</option>
                                            <option value="MSBANK">Ngân hàng MSBANK</option>
                                            <option value="NAMABANK">Ngân hàng NamABank</option>
                                            <option value="VNMART">Ví điện tử VnMart</option>
                                            <option value="VIETINBANK">Ngân hàng Vietinbank</option>
                                            <option value="VIETCOMBANK">Ngân hàng VCB</option>
                                            <option value="HDBANK">Ngân hàng HDBank</option>
                                            <option value="DONGABANK">Ngân hàng Đông Á</option>
                                            <option value="TPBANK">Ngân hàng TPBank</option>
                                            <option value="OJB">Ngân hàng OceanBank</option>
                                            <option value="BIDV">Ngân hàng BIDV</option>
                                            <option value="TECHCOMBANK">Ngân hàng Techcombank</option>
                                            <option value="VPBANK">Ngân hàng VPBank</option>
                                            <option value="MBBANK">Ngân hàng MBBank</option>
                                            <option value="ACB">Ngân hàng ACB</option>
                                            <option value="OCB">Ngân hàng OCB</option>
                                            <option value="IVB">Ngân hàng IVB</option>
                                            <option value="VISA">Thanh toán qua VISA/MASTER</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_store" value="STORE">
                                    <label class="form-check-label" for="payment_store">
                                        <i class="fas fa-store text-primary"></i> <strong>Thanh toán tại cửa hàng</strong>
                                        <br><small class="text-muted">Đến cửa hàng để thanh toán và nhận hàng</small>
                                    </label>
                                </div>
                            </div>
                            
                            <script>
                                document.querySelectorAll('input[name="payment_method"]').forEach((elem) => {
                                    elem.addEventListener("change", function(event) {
                                        var item = event.target.value;
                                        if(item == "VNPAY"){
                                           document.getElementById("bank_code_select").style.display = "block";
                                        } else {
                                           document.getElementById("bank_code_select").style.display = "none";
                                        }
                                    });
                                });
                            </script>

                        </div>
                    </div>
                </div>

            </div>
            <div class="col-lg-2"></div>
            <div class="col-xl-5 col-12">
                <div class="row" style="height:100%">
                    <div class="tieude-main p-3 mt-3">
                        <a href="">
                            <span class="text-white"><i class="far fa-heart"></i> Tổng đơn hàng</span>
                        </a>
                    </div>
                    <div class="col-12 dat_hang_2 box_main_cart_sp h-100">
                        <div class=" row tong">
                            <div class="col-8">
                                <p>Tổng đơn hàng</p>
                                <p>Phí vận chuyển</p>
                                <p>Giảm giá</p>
                                <p>Số tiền cần trả</p>
                            </div>
                            <div class="col-4">
                                <p><?= number_format($tongall) ?>đ</p>
                                <p>0đ</p>
                                <p>0đ</p>
                                <p>0đ</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="number" name="tong_all" value="<?= $tongall ?>" hidden>
        <button type="submit" name="thanhtoan_donhang" class="btn dat_hang_3 m-3">thanh toán</button>
    </form>
</main>