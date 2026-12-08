<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$totalCount  = isset($total_rows) ? (int) $total_rows : (!empty($subcategories) ? count($subcategories) : 0);
$currentPage = isset($current_page) ? (int) $current_page : 1;
$perPage     = isset($per_page) ? (int) $per_page : 10;
$totalPages  = isset($total_pages) ? (int) $total_pages : 1;
?>

<div class="ax-wrap">
    <!-- FilterBook-style List Header -->
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-title">
                <h1><?= number_format($totalCount) ?> <?= $totalCount === 1 ? 'subcategory' : 'subcategories' ?></h1>
                <p>Manage child categories linked to primary parent categories.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <button type="button" class="ax-btn primary" data-bs-toggle="modal" data-bs-target="#addSubcategoryModal">
                <i class="fa-solid fa-plus"></i> Add Subcategory
            </button>
        </div>
    </div>

    <!-- Main List Card -->
    <div class="ax-panel mb-0">
        <!-- Toolbar -->
        <form action="<?= base_url('sub_category') ?>" method="GET" class="ax-toolbar">
            <div class="ax-search" style="max-width: 400px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search subcategories..." value="<?= isset($search) ? html_escape($search) : '' ?>">
                <?php if (!empty($search) || !empty($selected_category)): ?>
                    <a href="<?= base_url('sub_category') ?>" class="text-muted" title="Clear filters"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
                <select name="category_id" class="ax-filter-select" data-ajax-filter="1">
                    <option value="">All Parent Categories</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c->id ?>" <?= (isset($selected_category) && $selected_category == $c->id) ? 'selected' : '' ?>>
                                <?= html_escape($c->name) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
        </form>

        <?php if (!empty($subcategories)): ?>
            <div class="ax-cols" style="grid-template-columns: 70px 2fr 1.5fr 130px 130px 105px;">
                <div>#</div>
                <div>Subcategory Name</div>
                <div>Parent Category</div>
                <div>Created</div>
                <div>Status</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($subcategories as $key => $sub):
                $ini = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) $sub->name) ?: 'S', 0, 2));
                $idxNum = ($currentPage - 1) * $perPage + $key + 1;
            ?>
                <div class="ax-row" style="grid-template-columns: 70px 2fr 1.5fr 130px 130px 105px;">
                    <div><span class="ax-num-pill">#<?= $idxNum ?></span></div>

                    <div class="ax-who">
                        <span class="av a<?= ($key + 1) % 5 ?>"><?= html_escape($ini) ?></span>
                        <div class="ax-who-txt">
                            <span class="ax-who-name"><?= html_escape($sub->name) ?></span>
                            <?php if (!empty($sub->slug)): ?>
                                <span class="ax-who-sub font-monospace">/<?= html_escape($sub->slug) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <span class="ax-num-pill">
                            <i class="fa-regular fa-folder" style="color: var(--brand);"></i>
                            <?= html_escape($sub->category_name) ?>
                        </span>
                    </div>

                    <div class="sm mut">
                        <i class="fa-regular fa-calendar me-1"></i><?= date('j M Y', strtotime($sub->created_at)) ?>
                    </div>

                    <div>
                        <a href="<?= base_url('sub_category/status/' . $sub->id) ?>"
                           class="ax-status <?= ((int) $sub->status === 1) ? 'active' : 'inactive' ?>"
                           title="Click to toggle status">
                            <span class="ax-status-dot"></span>
                            <span><?= ((int) $sub->status === 1) ? 'Active' : 'Inactive' ?></span>
                        </a>
                    </div>

                    <div class="ax-acts">
                        <button type="button"
                                class="ax-act-btn editSubcategoryBtn"
                                data-id="<?= $sub->id ?>"
                                data-category-id="<?= $sub->category_id ?>"
                                data-name="<?= html_escape($sub->name) ?>"
                                data-status="<?= $sub->status ?>"
                                title="Edit Subcategory">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        <button type="button"
                                class="ax-act-btn del"
                                onclick="confirmDelete('<?= base_url('sub_category/delete/' . $sub->id) ?>', 'Subcategory &quot;<?= addslashes(html_escape($sub->name)) ?>&quot;')"
                                title="Delete Subcategory">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-sitemap"></i></div>
                <h4>No subcategories found</h4>
                <p class="mb-3">Create child subcategories linked to your parent categories.</p>
                <button type="button" class="ax-btn primary sm" data-bs-toggle="modal" data-bs-target="#addSubcategoryModal">
                    <i class="fa-solid fa-plus"></i> Create First Subcategory
                </button>
            </div>
        <?php endif; ?>

        <?php if ($totalCount > 0): ?>
            <div class="ax-foot">
                <div>
                    Showing <strong><?= ($currentPage - 1) * $perPage + 1 ?></strong> to
                    <strong><?= min($currentPage * $perPage, $totalCount) ?></strong> of
                    <strong><?= $totalCount ?></strong> subcategories
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Subcategory pagination">
                        <ul class="pagination pagination-sm mb-0 align-items-center">
                            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage > 1) ? base_url('sub_category?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))) : '#' ?>" aria-label="Previous">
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
                                    <a class="page-link" href="<?= base_url('sub_category?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                                </li>
                            <?php endif; endforeach; ?>
                            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage < $totalPages) ? base_url('sub_category?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))) : '#' ?>" aria-label="Next">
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

<!-- ================= ADD SUBCATEGORY MODAL ================= -->
<div class="modal fade" id="addSubcategoryModal" tabindex="-1" aria-labelledby="addSubcategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: var(--btn); padding: 1.2rem 1.4rem;">
                <h5 class="modal-title fw-bold text-white" id="addSubcategoryModalLabel">
                    <i class="fa-solid fa-folder-plus me-2"></i>Add New Subcategory
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('sub_category/save') ?>" method="POST" autocomplete="off">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="addParentCategory" class="ax-field-label">Parent Category *</label>
                        <select class="ax-select" id="addParentCategory" name="category_id" required>
                            <option value="">-- Select Parent Category --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>"><?= html_escape($cat->name) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="addSubcategoryName" class="ax-field-label">Subcategory Name *</label>
                        <input type="text" class="ax-input" id="addSubcategoryName" name="name" placeholder="e.g. Wall Clocks, Gift Boxes" required>
                    </div>
                    <div class="mb-2">
                        <label for="addSubcategoryStatus" class="ax-field-label">Status *</label>
                        <select class="ax-select" id="addSubcategoryStatus" name="status" required>
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="background: var(--soft); border-top: 1px solid var(--line);">
                    <button type="button" class="ax-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ax-btn primary">
                        <i class="fa-solid fa-check"></i> Save Subcategory
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= EDIT SUBCATEGORY MODAL ================= -->
<div class="modal fade" id="editSubcategoryModal" tabindex="-1" aria-labelledby="editSubcategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header text-white" style="background: var(--btn); padding: 1.2rem 1.4rem;">
                <h5 class="modal-title fw-bold text-white" id="editSubcategoryModalLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i>Edit Subcategory
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('sub_category/save') ?>" method="POST" autocomplete="off">
                <input type="hidden" name="subcategory_id" id="editSubcategoryId">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="editParentCategory" class="ax-field-label">Parent Category *</label>
                        <select class="ax-select" id="editParentCategory" name="category_id" required>
                            <option value="">-- Select Parent Category --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>"><?= html_escape($cat->name) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editSubcategoryName" class="ax-field-label">Subcategory Name *</label>
                        <input type="text" class="ax-input" id="editSubcategoryName" name="name" required>
                    </div>
                    <div class="mb-2">
                        <label for="editSubcategoryStatus" class="ax-field-label">Status *</label>
                        <select class="ax-select" id="editSubcategoryStatus" name="status" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="background: var(--soft); border-top: 1px solid var(--line);">
                    <button type="button" class="ax-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ax-btn primary">
                        <i class="fa-solid fa-check"></i> Update Subcategory
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModalEl = document.getElementById('editSubcategoryModal');
        const editIdInput = document.getElementById('editSubcategoryId');
        const editCatInput = document.getElementById('editParentCategory');
        const editNameInput = document.getElementById('editSubcategoryName');
        const editStatusInput = document.getElementById('editSubcategoryStatus');

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.editSubcategoryBtn');
            if (!btn) return;
            editIdInput.value = btn.dataset.id;
            editCatInput.value = btn.dataset.categoryId;
            editNameInput.value = btn.dataset.name;
            editStatusInput.value = btn.dataset.status;
            bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        });

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('action') === 'add') {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addSubcategoryModal')).show();
        }
    });
</script>
