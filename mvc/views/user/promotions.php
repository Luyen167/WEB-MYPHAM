<?php
$page = get_page_by_slug('promotions');
if ($page):
?>

<main class="container mt-4">
    <div class="tieude-main p-3">
        <a href="">
            <span class="text-white"><i class="fas fa-gift"></i> <?= $page['title'] ?></span>
        </a>
    </div>
    
    <section class="p-4 bg-white" style="box-shadow: 0px 0px 10px rgba(134, 133, 133, 0.37); border-radius: 0px 0px 40px 40px;">
        <div class="promotions-content">
            <?= $page['content'] ?>
        </div>
    </section>
</main>

<style>
.promotions-content {
    line-height: 1.8;
}

.promotions-content h3 {
    color: #333;
    margin-top: 20px;
    margin-bottom: 20px;
    text-align: center;
}

.promotions-content h4 {
    color: #d9534f;
    margin-top: 20px;
    margin-bottom: 10px;
}

.promotion-item {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid #d9534f;
}

.promotions-content ul, .promotions-content ol {
    margin-left: 20px;
    margin-bottom: 15px;
}

.promotions-content li {
    margin-bottom: 8px;
}

.promotions-content p {
    margin-bottom: 15px;
}

.promotions-content strong {
    color: #333;
}
</style>

<?php else: ?>
<main class="container mt-4">
    <div class="alert alert-warning">
        Nội dung đang được cập nhật.
    </div>
</main>
<?php endif; ?>
