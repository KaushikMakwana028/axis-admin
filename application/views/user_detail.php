<style>
    .ud-page {
        --ud-primary: var(--primary, #ff6b35);
        --ud-primary-light: var(--primary-light, #fff1ea);
        --ud-primary-dark: var(--primary-dark, #e8501a);
        --ud-ink: #0f172a;
        --ud-text: #334155;
        --ud-muted: #64748b;
        --ud-line: #e2e8f0;
        --ud-soft: #f8fafc;
        --ud-radius: 18px;
        --ud-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -8px rgba(15, 23, 42, .08);
        font-family: 'Poppins', sans-serif;
        color: var(--ud-text);
    }

    .ud-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 1.5rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .ud-back {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .35rem .85rem;
        margin-bottom: .75rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--ud-muted);
        background: #fff;
        border: 1px solid var(--ud-line);
        border-radius: 999px;
        text-decoration: none;
        transition: all .2s ease;
    }

    .ud-back:hover {
        color: var(--ud-primary-dark);
        border-color: #ffd4c2;
        background: var(--ud-primary-light);
    }

    .ud-title {
        margin: 0 0 .25rem;
        font-size: clamp(1.3rem, 1rem + 1.2vw, 1.85rem);
        font-weight: 700;
        color: var(--ud-ink);
    }

    .ud-subtitle {
        margin: 0;
        font-size: .88rem;
        color: var(--ud-muted);
    }

    .ud-actions {
        display: flex;
        align-items: center;
        gap: .65rem;
        flex-wrap: wrap;
    }

    .ud-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .62rem 1.15rem;
        font-size: .86rem;
        font-weight: 600;
        border-radius: 12px;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        transition: all .18s ease;
    }

    .ud-btn-light {
        background: #fff;
        border-color: var(--ud-line);
        color: var(--ud-text);
    }

    .ud-btn-light:hover {
        border-color: #cbd5e1;
        color: var(--ud-ink);
    }

    .ud-btn-danger-outline {
        color: #dc2626;
        background: #fff;
        border-color: #fecaca;
    }

    .ud-btn-danger-outline:hover {
        color: #fff;
        background: #dc2626;
        border-color: #dc2626;
    }

    .ud-card {
        background: #fff;
        border: 1px solid var(--ud-line);
        border-radius: var(--ud-radius);
        box-shadow: var(--ud-shadow);
        padding: clamp(1.25rem, 2vw, 2rem);
    }

    .ud-profile-banner {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1.5rem;
    }

    .ud-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ffd4c2;
        background: #fff8f5;
        flex-shrink: 0;
    }

    .ud-avatar-initials {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-gradient);
        color: #fff;
        font-size: 2.2rem;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(255, 107, 53, .28);
        flex-shrink: 0;
    }

    .ud-badges {
        display: flex;
        align-items: center;
        gap: .55rem;
        flex-wrap: wrap;
        margin-top: .5rem;
    }

    .ud-role-chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .35rem .85rem;
        font-size: .78rem;
        font-weight: 600;
        border-radius: 999px;
        color: var(--ud-primary-dark);
        background: var(--ud-primary-light);
        border: 1px solid #ffd4c2;
    }

    .ud-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 1.15rem;
    }

    .ud-info-item {
        background: var(--ud-soft);
        border: 1px solid var(--ud-line);
        border-radius: 14px;
        padding: 1rem 1.15rem;
    }

    .ud-info-label {
        font-size: .75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: var(--ud-muted);
        margin-bottom: .35rem;
    }

    .ud-info-value {
        font-size: .95rem;
        font-weight: 600;
        color: var(--ud-ink);
        overflow-wrap: anywhere;
    }
</style>

<div class="ud-page">
    <div class="ud-header">
        <div>
            <a href="<?= base_url('user') ?>" class="ud-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to Users</span>
            </a>
            <h1 class="ud-title">User Account Details</h1>
            <p class="ud-subtitle">Complete profile information and account status for registered user.</p>
        </div>

        <?php if ((int)$user->role !== 1): ?>
        <div class="ud-actions">
            <a href="<?= base_url('user/status/' . $user->id . '?redirect=detail') ?>" class="ud-btn ud-btn-light">
                <i class="fa-solid fa-power-off"></i>
                <span><?= ((int)$user->status === 1) ? 'Deactivate User' : 'Activate User' ?></span>
            </a>

            <button type="button"
                    class="ud-btn ud-btn-danger-outline"
                    onclick="confirmDelete('<?= base_url('user/delete/' . $user->id) ?>', 'User &quot;<?= addslashes(html_escape($user->name)) ?>&quot;')">
                <i class="fa-solid fa-trash"></i>
                <span>Delete User</span>
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="ud-card">
        <div class="ud-profile-banner">
            <?php if (!empty($user->profile_image) && file_exists(FCPATH . $user->profile_image)): ?>
                <img src="<?= base_url($user->profile_image) ?>" alt="<?= html_escape($user->name) ?>" class="ud-avatar">
            <?php else: ?>
                <div class="ud-avatar-initials">
                    <?= strtoupper(substr($user->name ? $user->name : 'U', 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div>
                <h2 class="h4 fw-bold text-dark mb-1"><?= html_escape($user->name) ?></h2>
                <div class="text-muted small">
                    <i class="fa-regular fa-envelope me-1"></i><?= html_escape($user->email) ?>
                </div>
                <div class="ud-badges">
                    <span class="ud-role-chip">
                        <i class="fa-solid fa-user-tag"></i>
                        <?= ((int)$user->role === 1) ? 'Administrator' : 'Registered User' ?>
                    </span>

                    <span class="badge-status <?= ((int)$user->status === 1) ? 'active' : 'inactive' ?>">
                        <span class="status-dot"></span>
                        <span><?= ((int)$user->status === 1) ? 'Active' : 'Inactive' ?></span>
                    </span>
                </div>
            </div>
        </div>

        <div class="ud-info-grid">
            <div class="ud-info-item">
                <div class="ud-info-label">User ID</div>
                <div class="ud-info-value">#<?= (int)$user->id ?></div>
            </div>

            <div class="ud-info-item">
                <div class="ud-info-label">Full Name</div>
                <div class="ud-info-value"><?= html_escape($user->name) ?></div>
            </div>

            <div class="ud-info-item">
                <div class="ud-info-label">Email Address</div>
                <div class="ud-info-value"><?= html_escape($user->email) ?></div>
            </div>

            <div class="ud-info-item">
                <div class="ud-info-label">Phone Number</div>
                <div class="ud-info-value">
                    <?= !empty($user->phone) ? html_escape($user->phone) : '<span class="text-muted fst-italic fw-normal">Not provided</span>' ?>
                </div>
            </div>

            <div class="ud-info-item">
                <div class="ud-info-label">Registered On</div>
                <div class="ud-info-value"><?= date('M d, Y · h:i A', strtotime($user->created_at)) ?></div>
            </div>

            <div class="ud-info-item">
                <div class="ud-info-label">Last Updated</div>
                <div class="ud-info-value"><?= !empty($user->updated_at) ? date('M d, Y · h:i A', strtotime($user->updated_at)) : '—' ?></div>
            </div>

            <div class="ud-info-item" style="grid-column: 1 / -1;">
                <div class="ud-info-label">Address</div>
                <div class="ud-info-value">
                    <?= !empty($user->address) ? nl2br(html_escape($user->address)) : '<span class="text-muted fst-italic fw-normal">No address saved</span>' ?>
                </div>
            </div>
        </div>
    </div>
</div>
