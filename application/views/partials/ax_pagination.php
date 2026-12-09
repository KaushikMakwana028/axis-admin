<?php
defined('BASEPATH') or exit('No direct script access allowed');

$pg_base_url    = isset($pg_base_url) ? (string)$pg_base_url : '';
$pg_param       = isset($pg_param) && $pg_param !== '' ? (string)$pg_param : 'page';
$pg_current     = isset($pg_current) ? max(1, (int)$pg_current) : 1;
$pg_total_pages = isset($pg_total_pages) ? max(1, (int)$pg_total_pages) : 1;
$pg_total_rows  = isset($pg_total_rows) ? max(0, (int)$pg_total_rows) : 0;
$pg_per_page    = isset($pg_per_page) ? max(1, (int)$pg_per_page) : 10;
$pg_label       = isset($pg_label) && $pg_label !== '' ? (string)$pg_label : 'items';

if ($pg_total_rows > 0):
    $startRow = ($pg_current - 1) * $pg_per_page + 1;
    $endRow   = min($pg_current * $pg_per_page, $pg_total_rows);
    $buildUrl = function ($targetPage) use ($pg_base_url, $pg_param) {
        $params = is_array($_GET) ? $_GET : [];
        $params[$pg_param] = (int)$targetPage;
        return base_url($pg_base_url . '?' . http_build_query($params));
    };
?>
<div class="ax-foot">
    <div>
        Showing <strong><?= number_format($startRow) ?></strong> to
        <strong><?= number_format($endRow) ?></strong> of
        <strong><?= number_format($pg_total_rows) ?></strong> <?= html_escape($pg_label) ?>
    </div>

    <?php if ($pg_total_pages > 1): ?>
        <nav aria-label="<?= html_escape(ucfirst($pg_label)) ?> pagination">
            <ul class="pagination pagination-sm mb-0 align-items-center">
                <li class="page-item <?= ($pg_current <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= ($pg_current > 1) ? $buildUrl($pg_current - 1) : '#' ?>" aria-label="Previous">
                        <i class="fa-solid fa-chevron-left small"></i>
                    </a>
                </li>
                <?php
                $pages = [];
                if ($pg_total_pages <= 5) {
                    $pages = range(1, $pg_total_pages);
                } elseif ($pg_current <= 3) {
                    $pages = [1, 2, 3, '...', $pg_total_pages];
                } elseif ($pg_current >= $pg_total_pages - 2) {
                    $pages = [1, '...', $pg_total_pages - 2, $pg_total_pages - 1, $pg_total_pages];
                } else {
                    $pages = [1, '...', $pg_current - 1, $pg_current, $pg_current + 1, '...', $pg_total_pages];
                }
                foreach ($pages as $p):
                    if ($p === '...'):
                ?>
                    <li class="page-item disabled"><span class="page-link border-0">...</span></li>
                <?php else: ?>
                    <li class="page-item <?= ($p == $pg_current) ? 'active' : '' ?>">
                        <a class="page-link" href="<?= $buildUrl($p) ?>"><?= (int)$p ?></a>
                    </li>
                <?php endif; endforeach; ?>
                <li class="page-item <?= ($pg_current >= $pg_total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= ($pg_current < $pg_total_pages) ? $buildUrl($pg_current + 1) : '#' ?>" aria-label="Next">
                        <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>
<?php endif; ?>
