<?php $this->load->view('partials/fb_axis_styles'); ?>
<style>
    .pr-avatar-wrap {
        position: relative;
        display: inline-block;
    }
    .pr-avatar {
        width: 116px;
        height: 116px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--brand);
        box-shadow: 0 8px 22px rgba(255, 107, 53, .22);
        background: var(--btn);
        color: #fff;
        font-size: 2.2rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .pr-cam-btn {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--card);
        color: var(--brand);
        border: 1px solid var(--line);
        box-shadow: 0 4px 10px rgba(15, 23, 42, .16);
        display: grid;
        place-items: center;
        cursor: pointer;
        transition: all .18s ease;
    }
    .pr-cam-btn:hover {
        background: var(--brand);
        color: #fff;
    }
    .pr-tabs {
        display: flex;
        gap: 6px;
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 4px;
        width: fit-content;
        margin-bottom: 20px;
    }
    .pr-tabs .nav-link {
        border: 0;
        background: transparent;
        color: var(--mut);
        font-weight: 600;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all .15s ease;
    }
    .pr-tabs .nav-link.active {
        background: var(--card);
        color: var(--brand);
        box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
    }
</style>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-gear"></i></div>
            <div class="ax-head-title">
                <h1>Profile &amp; Settings</h1>
                <p>Manage your personal information, avatar, and administrator security credentials.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Profile Summary -->
        <div class="col-12 col-lg-4">
            <div class="ax-panel mb-0 h-100">
                <div class="ax-panel-body text-center pt-4">
                    <div class="pr-avatar-wrap mb-3">
                        <?php if (!empty($admin->profile_image) && file_exists(FCPATH . $admin->profile_image)): ?>
                            <img src="<?= base_url($admin->profile_image) ?>" alt="<?= html_escape($admin->name) ?>" class="pr-avatar" id="avatarPreview">
                        <?php else: ?>
                            <div class="pr-avatar" id="avatarPreviewPlaceholder">
                                <?= strtoupper(substr($admin->name ? $admin->name : 'A', 0, 1)) ?>
                            </div>
                            <img src="" alt="Preview" class="pr-avatar d-none" id="avatarPreview">
                        <?php endif; ?>
                        <label for="profile_image_file" class="pr-cam-btn" title="Upload profile photo">
                            <i class="fa-solid fa-camera"></i>
                        </label>
                    </div>

                    <h4 class="fw-bold mb-1" style="color: var(--ax-ink);" id="displayProfileName"><?= html_escape($admin->name) ?></h4>
                    <div class="sm mut mb-2" id="displayProfileEmail"><?= html_escape($admin->email) ?></div>
                    <span class="ax-status active mb-3"><span class="ax-status-dot"></span>Administrator</span>

                    <hr style="border-color: var(--ax-line); opacity: 1;" class="my-3">

                    <div class="text-start">
                        <div class="ax-info-row">
                            <span class="ax-info-label"><i class="fa-solid fa-phone" style="color: var(--brand);"></i> Phone</span>
                            <span class="ax-info-val" id="displayProfilePhone"><?= !empty($admin->phone) ? html_escape($admin->phone) : 'Not specified' ?></span>
                        </div>
                        <div class="ax-info-row">
                            <span class="ax-info-label"><i class="fa-solid fa-shield-halved" style="color: var(--green);"></i> Role</span>
                            <span class="ax-info-val">Administrator</span>
                        </div>
                        <div class="ax-info-row">
                            <span class="ax-info-label"><i class="fa-solid fa-location-dot" style="color: var(--amber);"></i> Address</span>
                            <span class="ax-info-val" id="displayProfileAddress"><?= !empty($admin->address) ? nl2br(html_escape($admin->address)) : 'Not provided' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Forms -->
        <div class="col-12 col-lg-8">
            <div class="ax-panel mb-0">
                <div class="ax-panel-body">
                    <ul class="nav pr-tabs" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="edit-profile-tab" data-bs-toggle="tab" data-bs-target="#edit-profile-pane" type="button" role="tab" aria-selected="true">
                                <i class="fa-solid fa-user-pen"></i> Edit Profile
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security-pane" type="button" role="tab" aria-selected="false">
                                <i class="fa-solid fa-lock"></i> Password &amp; Security
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profileTabContent">
                        <!-- Edit Profile -->
                        <div class="tab-pane fade show active" id="edit-profile-pane" role="tabpanel">
                            <form action="<?= base_url('profile') ?>" method="POST" enctype="multipart/form-data" id="profileForm">
                                <input type="hidden" name="form_type" value="profile">
                                <input type="file" id="profile_image_file" name="profile_image" accept="image/*" class="d-none">

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="name" class="ax-field-label">Full Name *</label>
                                        <input type="text" class="ax-input" id="name" name="name" value="<?= html_escape(set_value('name', $admin->name)) ?>" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="email" class="ax-field-label">Email Address *</label>
                                        <input type="email" class="ax-input" id="email" name="email" value="<?= html_escape(set_value('email', $admin->email)) ?>" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="phone" class="ax-field-label">Phone Number</label>
                                        <input type="text" class="ax-input" id="phone" name="phone" value="<?= html_escape(set_value('phone', $admin->phone)) ?>" placeholder="e.g. 9876543210">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="account_role" class="ax-field-label">Role Access</label>
                                        <input type="text" class="ax-input" id="account_role" value="Administrator" readonly>
                                    </div>
                                    <div class="col-12">
                                        <label for="address" class="ax-field-label">Street Address</label>
                                        <textarea class="ax-textarea" id="address" name="address" rows="3" placeholder="Enter street address..."><?= html_escape(set_value('address', $admin->address)) ?></textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="ax-btn primary">
                                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Password & Security -->
                        <div class="tab-pane fade" id="security-pane" role="tabpanel">
                            <form action="<?= base_url('profile') ?>" method="POST" id="passwordForm">
                                <input type="hidden" name="form_type" value="password">

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="current_password" class="ax-field-label">Current Password *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password" required>
                                            <button class="btn btn-outline-secondary toggle-pass" type="button" data-target="current_password">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="new_password" class="ax-field-label">New Password *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="At least 6 characters" minlength="6" required>
                                            <button class="btn btn-outline-secondary toggle-pass" type="button" data-target="new_password">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label for="confirm_password" class="ax-field-label">Confirm Password *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" minlength="6" required>
                                            <button class="btn btn-outline-secondary toggle-pass" type="button" data-target="confirm_password">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="ax-btn primary">
                                        <i class="fa-solid fa-shield-halved"></i> Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('profile_image_file');
    const avatarPreview = document.getElementById('avatarPreview');
    const placeholder = document.getElementById('avatarPreviewPlaceholder');

    if (fileInput) {
        fileInput.addEventListener('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                const file = e.target.files[0];
                if (!file.type.match('image.*')) {
                    Swal.fire({ icon: 'error', title: 'Invalid File', text: 'Please select an image file (PNG, JPG, WEBP).' });
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (event) {
                    if (placeholder) placeholder.classList.add('d-none');
                    if (avatarPreview) {
                        avatarPreview.src = event.target.result;
                        avatarPreview.classList.remove('d-none');
                    }
                    Swal.fire({
                        toast: true, position: 'top-end', icon: 'info',
                        title: 'Photo selected — click Save Changes to apply',
                        showConfirmButton: false, timer: 2500
                    });
                };
                reader.readAsDataURL(file);
            }
        });
    }

    document.querySelectorAll('.toggle-pass').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetInput = document.getElementById(this.getAttribute('data-target'));
            const icon = this.querySelector('i');
            if (targetInput) {
                if (targetInput.type === 'password') {
                    targetInput.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    targetInput.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            }
        });
    });

    <?php if ($this->session->flashdata('error') && (strpos(strtolower($this->session->flashdata('error')), 'password') !== false)): ?>
    const securityTab = document.getElementById('security-tab');
    if (securityTab) new bootstrap.Tab(securityTab).show();
    <?php endif; ?>
});
</script>
