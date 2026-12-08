<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$totalCount  = isset($total_rows) ? (int) $total_rows : (!empty($categories) ? count($categories) : 0);
$currentPage = isset($current_page) ? (int) $current_page : 1;
$perPage     = isset($per_page) ? (int) $per_page : 10;
$totalPages  = isset($total_pages) ? (int) $total_pages : 1;
?>

<div class="ax-wrap">
    <!-- FilterBook-style List Header -->
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-title">
                <h1><?= number_format($totalCount) ?> <?= $totalCount === 1 ? 'category' : 'categories' ?></h1>
                <p>Manage catalog categories cleanly. URLs are automatically generated from category names.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <button type="button" class="ax-btn primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fa-solid fa-plus"></i> Add Category
            </button>
        </div>
    </div>

    <!-- Main List Card -->
    <div class="ax-panel mb-0">
        <!-- Toolbar -->
        <form action="<?= base_url('category') ?>" method="GET" class="ax-toolbar">
            <div class="ax-search" style="max-width: 440px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search categories..." value="<?= isset($search) ? html_escape($search) : '' ?>">
                <?php if (!empty($search)): ?>
                    <a href="<?= base_url('category') ?>" class="text-muted" title="Clear search"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </div>
            <div class="ms-auto">
                <span class="ax-panel-count"><?= number_format($totalCount) ?> Total</span>
            </div>
        </form>

        <?php if (!empty($categories)): ?>
            <div class="ax-cols" style="grid-template-columns: 70px 2fr 1.4fr 130px 130px 105px;">
                <div>#</div>
                <div>Category Name</div>
                <div>Subcategories</div>
                <div>Created</div>
                <div>Status</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($categories as $key => $cat):
                $ini = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) $cat->name) ?: 'C', 0, 2));
                $idxNum = ($currentPage - 1) * $perPage + $key + 1;
            ?>
                <div class="ax-row" style="grid-template-columns: 70px 2fr 1.4fr 130px 130px 105px;">
                    <div><span class="ax-num-pill">#<?= $idxNum ?></span></div>

                    <div class="ax-who">
                        <span class="av a<?= $key % 5 ?>"><?= html_escape($ini) ?></span>
                        <div class="ax-who-txt">
                            <span class="ax-who-name"><?= html_escape($cat->name) ?></span>
                            <?php if (!empty($cat->slug)): ?>
                                <span class="ax-who-sub font-monospace">/<?= html_escape($cat->slug) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <a href="<?= base_url('sub_category?category_id=' . $cat->id) ?>" class="ax-num-pill">
                            <i class="fa-solid fa-sitemap" style="color: var(--brand);"></i>
                            <?= isset($cat->subcategory_count) ? (int) $cat->subcategory_count : 0 ?> Subcategories
                        </a>
                    </div>

                    <div class="sm mut">
                        <i class="fa-regular fa-calendar me-1"></i><?= date('j M Y', strtotime($cat->created_at)) ?>
                    </div>

                    <div>
                        <a href="<?= base_url('category/status/' . $cat->id) ?>"
                           class="ax-status <?= ((int) $cat->status === 1) ? 'active' : 'inactive' ?>"
                           title="Click to toggle status">
                            <span class="ax-status-dot"></span>
                            <span><?= ((int) $cat->status === 1) ? 'Active' : 'Inactive' ?></span>
                        </a>
                    </div>

                    <div class="ax-acts">
                        <button type="button"
                                class="ax-act-btn editCategoryBtn"
                                data-id="<?= $cat->id ?>"
                                data-name="<?= html_escape($cat->name) ?>"
                                data-status="<?= $cat->status ?>"
                                title="Edit Category">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        <button type="button"
                                class="ax-act-btn del"
                                onclick="confirmDelete('<?= base_url('category/delete/' . $cat->id) ?>', 'Category &quot;<?= addslashes(html_escape($cat->name)) ?>&quot;')"
                                title="Delete Category">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-shapes"></i></div>
                <h4>No categories found</h4>
                <p class="mb-3">Create your first category to start organizing products.</p>
                <button type="button" class="ax-btn primary sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fa-solid fa-plus"></i> Create First Category
                </button>
            </div>
        <?php endif; ?>

        <?php if ($totalCount > 0): ?>
            <div class="ax-foot">
                <div>
                    Showing <strong><?= ($currentPage - 1) * $perPage + 1 ?></strong> to
                    <strong><?= min($currentPage * $perPage, $totalCount) ?></strong> of
                    <strong><?= $totalCount ?></strong> categories
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Category pagination">
                        <ul class="pagination pagination-sm mb-0 align-items-center">
                            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage > 1) ? base_url('category?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))) : '#' ?>" aria-label="Previous">
                                    <i class="fa-solid fa-chevron-left small"></i>
                                </a>
                            </li>
                            <?php
                            $pages = [];
                            if ($totalPages <= 5) {
                                $pages = range(1, $totalPages);
                            } elseif ($currentPage <= 3) {
                                $pages = [1, 2, 3, '...', $totalPages];
                            } elseif ($currentPage >= $totalPages - 2) {
                                $pages = [1, '...', $totalPages - 2, $totalPages - 1, $totalPages];
                            } else {
                                $pages = [1, '...', $currentPage - 1, $currentPage, $currentPage + 1, '...', $totalPages];
                            }
                            foreach ($pages as $p):
                                if ($p === '...'):
                            ?>
                                <li class="page-item disabled"><span class="page-link border-0">...</span></li>
                            <?php else: ?>
                                <li class="page-item <?= ($p == $currentPage) ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= base_url('category?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                                </li>
                            <?php endif; endforeach; ?>
                            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage < $totalPages) ? base_url('category?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))) : '#' ?>" aria-label="Next">
                                    <i class="fa-solid fa-chevron-right small"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ================= ADD CATEGORY MODAL ================= -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: var(--btn); padding: 1.2rem 1.4rem;">
                <h5 class="modal-title fw-bold text-white" id="addCategoryModalLabel">
                    <i class="fa-solid fa-folder-plus me-2"></i>Add New Category
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('category/save') ?>" method="POST" autocomplete="off">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="addCategoryName" class="ax-field-label">Category Name *</label>
                        <input type="text" class="ax-input" id="addCategoryName" name="name" placeholder="e.g. Wall Decor, 3D Puzzles" required autofocus>
                    </div>
                    <div class="mb-2">
                        <label for="addCategoryStatus" class="ax-field-label">Status *</label>
                        <select class="ax-select" id="addCategoryStatus" name="status" required>
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="background: var(--soft); border-top: 1px solid var(--line);">
                    <button type="button" class="ax-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ax-btn primary">
                        <i class="fa-solid fa-check"></i> Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= EDIT CATEGORY MODAL ================= -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: var(--btn); padding: 1.2rem 1.4rem;">
                <h5 class="modal-title fw-bold text-white" id="editCategoryModalLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i>Edit Category
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('category/save') ?>" method="POST" autocomplete="off">
                <input type="hidden" name="category_id" id="editCategoryId">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="editCategoryName" class="ax-field-label">Category Name *</label>
                        <input type="text" class="ax-input" id="editCategoryName" name="name" required>
                    </div>
                    <div class="mb-2">
                        <label for="editCategoryStatus" class="ax-field-label">Status *</label>
                        <select class="ax-select" id="editCategoryStatus" name="status" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="background: var(--soft); border-top: 1px solid var(--line);">
                    <button type="button" class="ax-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ax-btn primary">
                        <i class="fa-solid fa-check"></i> Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModalEl = document.getElementById('editCategoryModal');
        const editIdInput = document.getElementById('editCategoryId');
        const editNameInput = document.getElementById('editCategoryName');
        const editStatusInput = document.getElementById('editCategoryStatus');

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.editCategoryBtn');
            if (!btn) return;
            editIdInput.value = btn.dataset.id;
            editNameInput.value = btn.dataset.name;
            editStatusInput.value = btn.dataset.status;
            bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        });

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('action') === 'add') {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addCategoryModal')).show();
        }
    });
</script>
