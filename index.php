<?php
require_once __DIR__ . '/config.php';
$pdo = db();
$categories = $pdo->query('SELECT c.*, COUNT(p.id) AS post_count FROM categories c LEFT JOIN posts p ON p.category_id=c.id AND p.status="published" GROUP BY c.id ORDER BY c.name')->fetchAll();
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$search = trim($_GET['q'] ?? '');
$sql = 'SELECT p.*, c.name AS category_name FROM posts p JOIN categories c ON c.id=p.category_id WHERE p.status="published"';
$params = [];
if ($categoryId) {
    $sql .= ' AND c.id=?';
    $params[] = $categoryId;
}
if ($search !== '') {
    $sql .= ' AND (p.title LIKE ? OR p.content LIKE ? OR p.location LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like);
}
$sql .= ' ORDER BY p.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();
$pageTitle = 'Discover Egypt';
require __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="hero-shade"></div>
    <div class="container hero-content"><span class="eyebrow"><i class="bi bi-compass"></i> YOUR JOURNEY STARTS HERE</span>
        <h1>Discover the magic<br><em>of Egypt.</em></h1>
        <p>From timeless monuments to hidden coastal gems, explore the places that make Egypt unforgettable.</p><a class="btn btn-gold btn-lg" href="#destinations">Explore destinations <i class="bi bi-arrow-up-right"></i></a>
    </div>
    
</section>
<section class="intro-section py-5">
    <div class="container">
        <div class="row align-items-end g-4">
            <div class="col-lg-7"><span class="section-kicker">A LAND OF STORIES</span>
                <h2 class="section-title">One country. <em>A thousand stories.</em></h2>
            </div>
            <div class="col-lg-5">
                <p class="muted mb-0">Walk through ancient history, sail the Nile, and find your own favorite corner of Egypt.</p>
            </div>
        </div>
    </div>
</section>
<section class="container pb-5" id="destinations">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><span class="section-kicker">FIND YOUR NEXT STOP</span>
            <h2 class="section-title mb-0">Explore destinations</h2>
        </div>
        <form class="search-form" method="get"><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search places..."><button aria-label="Search"><i class="bi bi-search"></i></button></form>
    </div>
    <div class="category-pills mb-4"><a class="category-pill <?= !$categoryId ? 'active' : '' ?>" href="index.php">All places</a><?php foreach ($categories as $cat): ?><a class="category-pill <?= $categoryId == $cat['id'] ? 'active' : '' ?>" href="?category=<?= $cat['id'] ?>"><?= e($cat['name']) ?> <small><?= $cat['post_count'] ?></small></a><?php endforeach; ?></div>
    <div class="row g-4"><?php if (!$posts): ?><div class="col-12">
                <div class="empty-state"><i class="bi bi-map"></i>
                    <h3>No destinations found</h3>
                    <p>Try another search or category.</p>
                </div>
            </div><?php endif; ?>
        <?php foreach ($posts as $i => $post): ?><div class="col-md-6 col-lg-4">
                <article class="destination-card"><a class="destination-image" href="post.php?id=<?= $post['id'] ?>"><img src="<?= e($post['image_url'] ?: 'https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e?auto=format&fit=crop&w=900&q=85') ?>" alt="<?= e($post['title']) ?>" loading="lazy"><span class="image-number"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span></a>
                    <div class="destination-info"><span class="card-category"><?= e($post['category_name']) ?></span>
                        <h3><a href="post.php?id=<?= $post['id'] ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e(mb_strimwidth(strip_tags($post['content']), 0, 115, '…')) ?></p>
                        <div class="card-bottom"><span><i class="bi bi-geo-alt"></i> <?= e($post['location']) ?></span><a href="post.php?id=<?= $post['id'] ?>" aria-label="Read more"><i class="bi bi-arrow-up-right"></i></a></div>
                    </div>
                </article>
            </div><?php endforeach; ?></div>
</section>
<section class="quote-band">
    <div class="container"><span class="section-kicker">THE NILE IS CALLING</span>
        <p>“Egypt is not a country we live in, but a country that lives within us.”</p><span class="quote-caption">— A journey worth remembering</span>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>