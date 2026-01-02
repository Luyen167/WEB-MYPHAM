<?php
$page = get_page_by_slug('return-policy');
if ($page):
?>

<main class="container mt-4">
    <div class="tieude-main p-3">
        <a href="">
            <span class="text-white"><i class="fas fa-exchange-alt"></i> <?= $page['title'] ?></span>
        </a>
    </div>
    
    <section class="p-4 bg-white" style="box-shadow: 0px 0px 10px rgba(134, 133, 133, 0.37); border-radius: 0px 0px 40px 40px;">
        <div class="policy-content">
            <?= $page['content'] ?>
        </div>
    </section>
</main>

<style>
.policy-content {
    line-height: 1.8;
}

.policy-content h3 {
    color: #333;
    margin-top: 20px;
    margin-bottom: 15px;
}

.policy-content h4 {
    color: #555;
    margin-top: 15px;
    margin-bottom: 10px;
}

.policy-content ul, .policy-content ol {
    margin-left: 20px;
    margin-bottom: 15px;
}

.policy-content li {
    margin-bottom: 8px;
}

.policy-content p {
    margin-bottom: 15px;
}
</style>

<?php else: ?>
<main class="container mt-4">
    <div class="alert alert-warning">
        Nội dung đang được cập nhật.
    </div>
</main>
<?php endif; ?>
