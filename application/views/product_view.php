<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$totalCount  = isset($total_rows) ? (int) $total_rows : (!empty($products) ? count($products) : 0);
$currentPage = isset($current_page) ? (int) $current_page : 1;
$perPage     = isset($per_page) ? (int) $per_page : 10;
$totalPages  = isset($total_pages) ? (int) $total_pages : 1;
?>

<div class="ax-wrap">
    <!-- FilterBook-style List Header -->
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-title">
                <h1><?= number_format($totalCount) ?> <?= $totalCount === 1 ? 'product' : 'products' ?></h1>
                <p>Manage digital catalog products, preview images, and downloadable CAD/vector formats.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('product/add') ?>" class="ax-btn primary">
                <i class="fa-solid fa-plus"></i> Add Product
            </a>
        </div>
    </div>

    <!-- Main List Card -->
    <div class="ax-panel mb-0">
        <!-- Toolbar -->
        <form action="<?= base_url('product') ?>" method="GET" class="ax-toolbar">
            <div class="ax-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search product name or description..." value="<?= isset($search) ? html_escape($search) : '' ?>">
                <?php if (!empty($search) || !empty($selected_category) || !empty($selected_file_type)): ?>
                    <a href="<?= base_url('product') ?>" class="text-muted" title="Clear filters"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <select name="category_id" class="ax-filter-select" data-ajax-filter="1">
                    <option value="">All Categories</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c->id ?>" <?= (isset($selected_category) && $selected_category == $c->id) ? 'selected' : '' ?>>
                                <?= html_escape($c->name) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <select name="file_type_id" class="ax-filter-select" data-ajax-filter="1">
                    <option value="">All File Types</option>
                    <?php if (!empty($file_types)): ?>
                        <?php foreach ($file_types as $ft): ?>
                            <option value="<?= $ft->id ?>" <?= (isset($selected_file_type) && $selected_file_type == $ft->id) ? 'selected' : '' ?>>
                                <?= html_escape($ft->extension) ?> (<?= html_escape($ft->name) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
        </form>

        <?php if (!empty($products)): ?>
            <div class="ax-cols" style="grid-template-columns: 2.2fr 1.4fr 1.5fr 115px 115px 115px;">
                <div>Product</div>
                <div>Category</div>
                <div>File Types</div>
                <div>Created</div>
                <div>Status</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($products as $key => $prod): ?>
                <div class="ax-row" style="grid-template-columns: 2.2fr 1.4fr 1.5fr 115px 115px 115px;">
                    <div class="ax-who">
                        <?php if (!empty($prod->image) && file_exists(FCPATH . $prod->image)): ?>
                            <img src="<?= base_url($prod->image) ?>" alt="<?= html_escape($prod->name) ?>" class="ax-thumb">
                        <?php else: ?>
                            <div class="ax-thumb-ph"><i class="fa-regular fa-image"></i></div>
                        <?php endif; ?>
                        <div class="ax-who-txt">
                            <a href="<?= base_url('product/detail/' . $prod->id) ?>" class="ax-who-name"><?= html_escape($prod->name) ?></a>
                            <span class="ax-who-sub">
                                <?= !empty($prod->description) ? html_escape(strip_tags($prod->description)) : 'No description' ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <?php if (!empty($prod->category_name)): ?>
                            <span class="ax-num-pill">
                                <i class="fa-regular fa-folder" style="color: var(--brand);"></i>
                                <?= html_escape($prod->category_name) ?>
                            </span>
                            <?php if (!empty($prod->subcategory_name)): ?>
                                <div class="xs mut mt-1 ps-1">
                                    <i class="fa-solid fa-turn-up fa-rotate-90 me-1"></i><?= html_escape($prod->subcategory_name) ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="xs mut fst-italic">Uncategorized</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php if (!empty($prod->files)): ?>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <?php foreach ($prod->files as $f): ?>
                                    <span class="ax-ext-pill" title="<?= html_escape($f->file_name) ?>">
                                        <?= html_escape($f->extension) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <span class="xs mut fst-italic">No files attached</span>
                        <?php endif; ?>
                    </div>

                    <div class="sm mut">
                        <i class="fa-regular fa-calendar me-1"></i><?= date('j M Y', strtotime($prod->created_at)) ?>
                    </div>

                    <div>
                        <a href="<?= base_url('product/status/' . $prod->id) ?>"
                           class="ax-status <?= ((int) $prod->status === 1) ? 'active' : 'inactive' ?>"
                           title="Click to toggle status">
                            <span class="ax-status-dot"></span>
                            <span><?= ((int) $prod->status === 1) ? 'Active' : 'Inactive' ?></span>
                        </a>
                    </div>

                    <div class="ax-acts">
                        <a href="<?= base_url('product/detail/' . $prod->id) ?>" class="ax-act-btn view" title="View Details">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                        <a href="<?= base_url('product/edit/' . $prod->id) ?>" class="ax-act-btn" title="Edit Product">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </a>
                        <button type="button"
                                class="ax-act-btn del"
                                onclick="confirmDelete('<?= base_url('product/delete/' . $prod->id) ?>', 'Product &quot;<?= addslashes(html_escape($prod->name)) ?>&quot;')"
                                title="Delete Product">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-box-open"></i></div>
                <h4>No products found</h4>
                <p class="mb-3">Try adjusting your filters or create a new catalog product.</p>
                <a href="<?= base_url('product/add') ?>" class="ax-btn primary sm">
                    <i class="fa-solid fa-plus"></i> Add First Product
                </a>
            </div>
        <?php endif; ?>

        <?php if ($totalCount > 0): ?>
            <div class="ax-foot">
                <div>
                    Showing <strong><?= ($currentPage - 1) * $perPage + 1 ?></strong> to
                    <strong><?= min($currentPage * $perPage, $totalCount) ?></strong> of
                    <strong><?= $totalCount ?></strong> products
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Product pagination">
                        <ul class="pagination pagination-sm mb-0 align-items-center">
                            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage > 1) ? base_url('product?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))) : '#' ?>" aria-label="Previous">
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
                                    <a class="page-link" href="<?= base_url('product?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                                </li>
                            <?php endif; endforeach; ?>
                            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage < $totalPages) ? base_url('product?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))) : '#' ?>" aria-label="Next">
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
