<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$totalCount  = isset($total_rows) ? (int) $total_rows : (!empty($users) ? count($users) : 0);
$currentPage = isset($current_page) ? (int) $current_page : 1;
$perPage     = isset($per_page) ? (int) $per_page : 10;
$totalPages  = isset($total_pages) ? (int) $total_pages : 1;
?>

<div class="ax-wrap">
    <!-- FilterBook-style List Header -->
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-title">
                <h1><?= number_format($totalCount) ?> <?= $totalCount === 1 ? 'user' : 'users' ?></h1>
                <p>View registered frontend users, inspect PhotoCAD credits, toggle access status, or manage accounts.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/conversions') ?>" class="ax-btn">
                <i class="fa-solid fa-wand-magic-sparkles"></i> PhotoCAD History
            </a>
        </div>
    </div>

    <!-- Main List Card -->
    <div class="ax-panel mb-0">
        <!-- Toolbar -->
        <form action="<?= base_url('user') ?>" method="GET" class="ax-toolbar">
            <div class="ax-search" style="max-width: 440px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search name, email or phone..." value="<?= isset($search) ? html_escape($search) : '' ?>">
                <?php if (!empty($search) || (isset($selected_status) && $selected_status !== null && $selected_status !== '')): ?>
                    <a href="<?= base_url('user') ?>" class="text-muted" title="Clear filters"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
                <select name="status" class="ax-filter-select" data-ajax-filter="1">
                    <option value="">All Status</option>
                    <option value="1" <?= (isset($selected_status) && $selected_status === '1') ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= (isset($selected_status) && $selected_status === '0') ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </form>

        <?php if (!empty($users)): ?>
            <div class="ax-cols" style="grid-template-columns: 2.2fr 1.4fr 110px 125px 120px 95px;">
                <div>User</div>
                <div>Mobile</div>
                <div>Credits</div>
                <div>Registered</div>
                <div>Status</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($users as $key => $u):
                $ini = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) ($u->name ?: 'U')) ?: 'U', 0, 2));
            ?>
                <div class="ax-row" style="grid-template-columns: 2.2fr 1.4fr 110px 125px 120px 95px;">
                    <div class="ax-who">
                        <?php if (!empty($u->profile_image) && file_exists(FCPATH . $u->profile_image)): ?>
                            <img src="<?= base_url($u->profile_image) ?>" alt="<?= html_escape($u->name) ?>" class="av" style="object-fit: cover;">
                        <?php else: ?>
                            <span class="av a<?= $key % 5 ?>"><?= html_escape($ini) ?></span>
                        <?php endif; ?>
                        <div class="ax-who-txt">
                            <a href="<?= base_url('user/detail/' . $u->id) ?>" class="ax-who-name"><?= html_escape($u->name) ?></a>
                            <span class="ax-who-sub"><?= html_escape($u->email) ?></span>
                        </div>
                    </div>

                    <div class="sm" style="color: var(--ax-ink);">
                        <?php if (!empty($u->phone)): ?>
                            <i class="fa-solid fa-phone me-1" style="color: var(--brand); font-size: 12px;"></i><?= html_escape($u->phone) ?>
                        <?php else: ?>
                            <span class="xs mut fst-italic">No phone</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="ax-num-pill">
                            <i class="fa-solid fa-coins" style="color: var(--brand);"></i>
                            <?= isset($u->credits) ? (int) $u->credits : 0 ?>
                        </span>
                    </div>

                    <div class="sm mut">
                        <i class="fa-regular fa-calendar me-1"></i><?= date('j M Y', strtotime($u->created_at)) ?>
                    </div>

                    <div>
                        <a href="<?= base_url('user/status/' . $u->id) ?>"
                           class="ax-status <?= ((int) $u->status === 1) ? 'active' : 'inactive' ?>"
                           title="Click to toggle status">
                            <span class="ax-status-dot"></span>
                            <span><?= ((int) $u->status === 1) ? 'Active' : 'Inactive' ?></span>
                        </a>
                    </div>

                    <div class="ax-acts">
                        <a href="<?= base_url('user/detail/' . $u->id) ?>" class="ax-act-btn view" title="View User Details">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                        <button type="button"
                                class="ax-act-btn del"
                                onclick="confirmDelete('<?= base_url('user/delete/' . $u->id) ?>', 'User &quot;<?= addslashes(html_escape($u->name)) ?>&quot;')"
                                title="Delete User">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-users"></i></div>
                <h4>No registered users found</h4>
                <p>Users registered on the frontend will appear here.</p>
            </div>
        <?php endif; ?>

        <?php if ($totalCount > 0): ?>
            <div class="ax-foot">
                <div>
                    Showing <strong><?= ($currentPage - 1) * $perPage + 1 ?></strong> to
                    <strong><?= min($currentPage * $perPage, $totalCount) ?></strong> of
                    <strong><?= $totalCount ?></strong> users
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="User pagination">
                        <ul class="pagination pagination-sm mb-0 align-items-center">
                            <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage > 1) ? base_url('user?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))) : '#' ?>" aria-label="Previous">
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
                                    <a class="page-link" href="<?= base_url('user?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                                </li>
                            <?php endif; endforeach; ?>
                            <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($currentPage < $totalPages) ? base_url('user?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))) : '#' ?>" aria-label="Next">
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
