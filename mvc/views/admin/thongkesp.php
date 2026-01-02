<main>

    <h2 class="dash-title">Số sản phẩm được bán</h2>

    <div class="table-responsive">
        <table class="table table-xuly ">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số sản phẩm</th>
                    <th>Giá sản phẩm</th>
                    <th>Sale</th>
                    <th>Tổng giá theo sản phẩm</th>
                    <th>Tổng giá theo đơn Hàng</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $data = $post->thongke_buy_pro();
                
                if (empty($data)) {
                    echo "<tr><td colspan='6' class='text-center text-danger'><strong>Chưa có sản phẩm nào được bán (hoặc chưa có đơn hàng hoàn thành)</strong></td></tr>";
                } else {
                    foreach ($data as $val) : 
                        extract($val); 
                        $tong = $soct_theosp * $gia;
                        $sale_chinh = $tong - $tong * ($sale / 100);
                    ?>
                        <tr>
                            <td><?= $tensp ?></td>
                            <td><?= $soct_theosp ?></td>
                            <td><?= number_format($gia) ?>đ</td>
                            <td><?= $sale ?>%</td>
                            <td><?= number_format($tong) ?>đ</td>
                            <td><?= number_format($sale_chinh) ?>đ</td>
                        </tr>
                    <?php 
                    endforeach;
                } 
                ?>
            </tbody>

        </table>
        
    </div>
</main>

