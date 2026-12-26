<?php
require_once __DIR__ . '/../config.php';
require_admin();
$pdo = db();
$error = '';
$success = '';
$editId = (int)($_GET['edit_id'] ?? 0);
$editing = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['post_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $cat = (int)($_POST['category_id'] ?? 0);
        $image = trim($_POST['image_url'] ?? '');
        $status = $_POST['status'] ?? 'draft';
        if (!$title || !$content || !$location || !$cat || !in_array($status, ['published', 'draft'], true)) $error = 'Please complete all required fields.';
        else {
            $q = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id=?');
            $q->execute([$cat]);
            if (!$q->fetchColumn()) $error = 'Choose a valid category.';
            elseif ($id) {
                $q = $pdo->prepare('UPDATE posts SET title=?,content=?,location=?,image_url=?,category_id=?,status=? WHERE id=?');
                $q->execute([$title, $content, $location, $image ?: null, $cat, $status, $id]);
                header('Location: posts.php?updated=1');
                exit;
            } else {
                $q = $pdo->prepare('INSERT INTO posts(title,content,location,image_url,category_id,status) VALUES(?,?,?,?,?,?)');
                $q->execute([$title, $content, $location, $image ?: null, $cat, $status]);
                header('Location: posts.php?created=1');
                exit;
            }
        }
    } elseif ($action === 'delete') {
        $q = $pdo->prepare('DELETE FROM posts WHERE id=?');
        $q->execute([(int)$_POST['post_id']]);
        header('Location: posts.php?deleted=1');
        exit;
    }
}
if (isset($_GET['created'])) $success = 'Post created successfully.';
if (isset($_GET['updated'])) $success = 'Post updated successfully.';
if (isset($_GET['deleted'])) $success = 'Post deleted successfully.';
$cats = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
if ($editId) {
    $q = $pdo->prepare('SELECT * FROM posts WHERE id=?');
    $q->execute([$editId]);
    $editing = $q->fetch();
    if (!$editing) $error = 'Post not found.';
}
$posts = $pdo->query('SELECT p.*,c.name category_name FROM posts p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC')->fetchAll();
$activePage = 'posts';
$pageHeading = 'Posts Management';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/sidebar.php'; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?><div class="card mb-4">
    <div class="card-header"><strong><?= $editing ? 'Edit Post' : 'Add New Post' ?></strong></div>
    <div class="card-body"><?php if (!$cats): ?><div class="alert alert-warning">Add a category first: <a href="categories.php">Manage categories</a></div><?php else: ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="post_id" value="<?= (int)($editing['id'] ?? 0) ?>">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Post Title *</label><input class="form-control" name="title" maxlength="180" required value="<?= e($editing['title'] ?? '') ?>"></div>
                    <div class="col-md-3"><label class="form-label">Location *</label><input class="form-control" name="location" maxlength="150" required value="<?= e($editing['location'] ?? '') ?>"></div>
                    <div class="col-md-3"><label class="form-label">Category *</label><select class="form-select" name="category_id" required>
                            <option value="">Choose...</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ((int)($editing['category_id'] ?? 0) === $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-12"><label class="form-label">Image URL</label><input class="form-control" type="url" name="image_url" value="<?= e($editing['image_url'] ?? '') ?>"></div>
                    <div class="col-12"><label class="form-label">Content *</label><textarea class="form-control" name="content" rows="5" required><?= e($editing['content'] ?? '') ?></textarea></div>
                    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status">
                            <option value="published" <?= ($editing['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= ($editing['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select></div>
                    <div class="col-md-4 d-flex align-items-end gap-2"><button class="btn btn-primary"><?= $editing ? 'Save Changes' : 'Create Post' ?></button><?php if ($editing): ?><a class="btn btn-outline-secondary" href="posts.php">Cancel</a><?php endif; ?></div>
                </div>
            </form><?php endif; ?></div>
</div>
<div class="card">
    <div class="card-header"><strong>All Posts</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody><?php foreach ($posts as $p): ?><tr>
                        <td><?= $p['id'] ?></td>
                        <td><?php if ($p['image_url']): ?><img src="<?= e($p['image_url']) ?>" alt=""><?php else: ?>—<?php endif; ?></td>
                        <td><?= e($p['title']) ?><div class="text-muted small"><?= e($p['location']) ?></div>
                        </td>
                        <td><?= e($p['category_name'] ?? '—') ?></td>
                        <td><span class="badge text-bg-<?= $p['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span></td>
                        <td><?= e(date('M j, Y', strtotime($p['created_at']))) ?></td>
                        <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="posts.php?edit_id=<?= $p['id'] ?>">Edit</a>
                            <form class="d-inline" method="post" onsubmit="return confirm('Delete this post and its comments?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="post_id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                    </tr><?php endforeach; ?><?php if (!$posts): ?><tr>
                        <td colspan="7" class="text-center">No posts found.</td>
                    </tr><?php endif; ?></tbody>
        </table>
    </div>
</div><?php require __DIR__ . '/includes/footer.php'; ?>