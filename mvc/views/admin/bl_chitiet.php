<main>

    <h2 class="dash-title">Chi tiết bình luận</h2>
    <a href="<?= CONTROLLERS_ADMIN ?>?action=danhsachbl" class="btn them">danh sách bình luận
    </a>
    <div class="table-responsive">
        <table class="table table-xuly ">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" name="" id="checkall" hidden>
                        <button class="btn btn-danger">
                            <label for="checkall" class="select">chọn tất</label>
                            <label for="checkall" class="unselect" style="display: none;">bỏ chọn</label>
                        </button>
                    </th>
                    <th>Người bình</th>
                    <th width="30%">Nội dung</th>
                    <th>Đánh giá</th>
                    <th>Hình ảnh</th>
                    <th>Trạng thái</th>
                    <th>Ngày bình</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <pre>
                <?php
                if (!empty($post->thongke_cm_chitiet($_GET['id']))) {
                    foreach ($post->thongke_cm_chitiet($_GET['id']) as $val) : extract($val); 
                        $review_images = !empty($images) ? json_decode($images, true) : [];
                    ?>
                        <tr>
                            <form action="" method="post">
                                <td><input type="checkbox" name="checkbox[]" id="check" value="<?= $id ?>"></td>
                                <td><?=  $name_bl ?></td>
                                <td><?= htmlspecialchars($content) ?></td>
                                <td><?= $rating ?> <i class="fas fa-star text-warning"></i></td>
                                <td>
                                    <?php if(!empty($review_images)): ?>
                                        <?php foreach($review_images as $img): ?>
                                            <img src="<?= IMAGE ?>reviews/<?= $img ?>" width="50" style="margin:2px;">
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($is_approved == 1): ?>
                                        <span class="badge bg-success">Đã duyệt</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $date ?></td>
                                <td>
                                    <?php if($is_approved == 0): ?>
                                        <a href="<?= CONTROLLERS_ADMIN ?>?action=approve_review&id=<?= $id ?>&product_id=<?= $_GET['id'] ?>" class="btn btn-success btn-sm">Duyệt</a>
                                    <?php endif; ?>
                                    <a href="<?= CONTROLLERS_ADMIN ?>?action=reject_review&id=<?= $id ?>&product_id=<?= $_GET['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a>
                                </td>
                        </tr>
                <?php endforeach;
                } ?>
            </tbody>

        </table>
        <tr>
            <td><input onclick="return confirm('bạn muốn xóa theo lua chon');" class="btn btn-danger" type="submit" name="delete_bl_ct" value="xóa click" id="checkall"></td>
        </tr>
        </form>
    </div>
</main>