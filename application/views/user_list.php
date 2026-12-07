<style>
    .user-avatar-cell {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffe4d6;
        background: #fff8f5;
    }
    .user-avatar-initials {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-gradient);
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 3px 10px rgba(255, 107, 53, 0.25);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-users me-2" style="color: var(--primary);"></i>Users</h3>
        <p class="text-muted small mb-0">View registered frontend users, inspect account details, toggle access status, or delete accounts.</p>
    </div>
</div>

<div class="custom-card p-0 overflow-hidden">
    <!-- Toolbar -->
    <div class="table-toolbar">
        <form action="<?= base_url('user') ?>" method="GET" class="d-flex align-items-center gap-2 flex-wrap" style="max-width: 680px; width: 100%;">
            <select name="status" class="form-select form-select-sm filter-select-custom" style="max-width: 170px;" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="1" <?= (isset($selected_status) && $selected_status === '1') ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= (isset($selected_status) && $selected_status === '0') ? 'selected' : '' ?>>Inactive</option>
            </select>

            <div class="search-input-wrapper flex-grow-1" style="min-width: 220px; max-width: 340px;">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" name="search" class="form-control form-control-sm search-input-custom" placeholder="Search by name, email or phone..." value="<?= isset($search) ? html_escape($search) : '' ?>">
            </div>

            <?php if (!empty($search) || (isset($selected_status) && $selected_status !== null && $selected_status !== '')): ?>
                <a href="<?= base_url('user') ?>" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px;" title="Clear filters">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            <?php endif; ?>
        </form>

        <div class="badge-count-pill">
            <i class="fa-solid fa-users text-primary"></i>
            <span>Total: <strong><?= isset($total_rows) ? $total_rows : count($users) ?></strong> users</span>
        </div>
    </div>

    <!-- Users Table -->
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 55px;">#</th>
                    <th style="width: 70px;">Avatar</th>
                    <th>User Details</th>
                    <th>Contact</th>
                    <th style="width: 130px;">Status</th>
                    <th style="width: 145px;">Registered</th>
                    <th class="text-end" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $key => $u): ?>
                        <tr>
                            <td>
                                <span class="table-index-pill"><?= (isset($current_page) ? ($current_page - 1) * $per_page : 0) + $key + 1 ?></span>
                            </td>

                            <td>
                                <?php if (!empty($u->profile_image) && file_exists(FCPATH . $u->profile_image)): ?>
                                    <img src="<?= base_url($u->profile_image) ?>" alt="<?= html_escape($u->name) ?>" class="user-avatar-cell">
                                <?php else: ?>
                                    <div class="user-avatar-initials">
                                        <?= strtoupper(substr($u->name ? $u->name : 'U', 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="fw-bold text-dark fs-6"><?= html_escape($u->name) ?></div>
                                <div class="text-muted small mt-1" style="font-size: 0.82rem;">
                                    <i class="fa-regular fa-envelope me-1 text-secondary"></i><?= html_escape($u->email) ?>
                                </div>
                            </td>

                            <td>
                                <?php if (!empty($u->phone)): ?>
                                    <div class="small text-dark fw-medium">
                                        <i class="fa-solid fa-phone me-1 text-muted"></i><?= html_escape($u->phone) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">No phone provided</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="<?= base_url('user/status/' . $u->id) ?>" class="badge-status <?= ((int)$u->status === 1) ? 'active' : 'inactive' ?>" title="Click to toggle status">
                                    <span class="status-dot"></span>
                                    <span><?= ((int)$u->status === 1) ? 'Active' : 'Inactive' ?></span>
                                </a>
                            </td>

                            <td class="text-muted small">
                                <?= date('M d, Y', strtotime($u->created_at)) ?>
                            </td>

                            <td class="text-end">
                                <div class="action-btn-group">
                                    <a href="<?= base_url('user/detail/' . $u->id) ?>"
                                       class="btn-action btn-action-view"
                                       title="View User Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <button type="button"
                                            class="btn-action btn-action-delete"
                                            onclick="confirmDelete('<?= base_url('user/delete/' . $u->id) ?>', 'User &quot;<?= addslashes(html_escape($u->name)) ?>&quot;')"
                                            title="Delete User">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-users d-block fs-2 mb-2 opacity-50"></i>
                            No registered users found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <?php if (isset($total_pages) && $total_pages > 1): ?>
    <div class="p-3 border-top bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted small">
            Showing <strong><?= ($total_rows > 0) ? (($current_page - 1) * $per_page + 1) : 0 ?></strong> to
            <strong><?= min($current_page * $per_page, $total_rows) ?></strong> of
            <strong><?= $total_rows ?></strong> users
        </div>

        <nav aria-label="User pagination">
            <ul class="pagination pagination-sm mb-0 align-items-center">
                <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= ($current_page > 1) ? base_url('user?' . http_build_query(array_merge($_GET, ['page' => $current_page - 1]))) : '#' ?>" aria-label="Previous">
                        <i class="fa-solid fa-chevron-left small"></i>
                    </a>
                </li>

                <?php
                $pages = [];
                if ($total_pages <= 5) {
                    $pages = range(1, $total_pages);
                } elseif ($current_page <= 3) {
                    $pages = [1, 2, 3, '...', $total_pages];
                } elseif ($current_page >= $total_pages - 2) {
                    $pages = [1, '...', $total_pages - 2, $total_pages - 1, $total_pages];
                } else {
                    $pages = [1, '...', $current_page - 1, $current_page, $current_page + 1, '...', $total_pages];
                }

                foreach ($pages as $p):
                    if ($p === '...'):
                ?>
                    <li class="page-item disabled"><span class="page-link border-0 text-muted px-2">...</span></li>
                <?php else: ?>
                    <li class="page-item <?= ($p == $current_page) ? 'active' : '' ?>">
                        <a class="page-link" href="<?= base_url('user?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                    </li>
                <?php endif; endforeach; ?>

                <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= ($current_page < $total_pages) ? base_url('user?' . http_build_query(array_merge($_GET, ['page' => $current_page + 1]))) : '#' ?>" aria-label="Next">
                        <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php elseif (isset($total_rows) && $total_rows > 0): ?>
    <div class="p-3 border-top bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted small">
            Showing <strong>1</strong> to <strong><?= $total_rows ?></strong> of <strong><?= $total_rows ?></strong> users
        </div>
    </div>
    <?php endif; ?>
</div>
