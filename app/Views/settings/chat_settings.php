<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="card-title fw-bold mb-1">
                            <i class="mdi mdi-message-cog-outline me-1" style="color: var(--hr-primary, #0b3d2e);"></i>
                            Chat Settings
                        </h4>
                        <small class="text-muted">Configure company-wide real-time messaging policies, attachment limits, retention, and group synchronization.</small>
                    </div>
                    <a href="<?= base_url('chat') ?>" class="btn btn-sm hr-btnbg fw-semibold">
                        <i class="mdi mdi-forum-outline me-1"></i> Open Chat
                    </a>
                </div>

                <form id="chatSettingsForm" class="row g-3">
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="fw-bold text-dark">Enable Company Chat</div>
                                    <small class="text-muted">Turn real-time chat on or off for employees and managers.</small>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="csEnabled" <?= !empty($settings['chat_enabled']) ? 'checked' : '' ?> style="width:44px;height:22px;cursor:pointer;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <div class="fw-bold text-dark">Allow Cross-Branch 1-to-1 Chat</div>
                                    <small class="text-muted">Allow regular employees to start direct chats across different branches.</small>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="csCrossBranch" <?= !empty($settings['allow_cross_branch_direct']) ? 'checked' : '' ?> style="width:44px;height:22px;cursor:pointer;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="csMaxFileSize" class="form-label fw-semibold">Max Attachment Size (MB)</label>
                        <input type="number" id="csMaxFileSize" class="form-control" min="1" max="50" value="<?= (int) ($settings['max_file_size_mb'] ?? 10) ?>">
                        <small class="text-muted">Default is 10 MB per file (1–50 MB).</small>
                    </div>

                    <div class="col-md-4">
                        <label for="csAllowedTypes" class="form-label fw-semibold">Allowed File Extensions</label>
                        <input type="text" id="csAllowedTypes" class="form-control" value="<?= esc($settings['allowed_file_types'] ?? 'jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx') ?>">
                        <small class="text-muted">Comma-separated (e.g. jpg,png,pdf,docx,xlsx).</small>
                    </div>

                    <div class="col-md-4">
                        <label for="csAutoDeleteDays" class="form-label fw-semibold">Auto-Delete Messages After (Days)</label>
                        <input type="number" id="csAutoDeleteDays" class="form-control" min="0" max="3650" placeholder="Off (keep forever)" value="<?= !empty($settings['auto_delete_days']) ? (int) $settings['auto_delete_days'] : '' ?>">
                        <small class="text-muted">Leave empty or 0 to keep chat history indefinitely.</small>
                    </div>

                    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" id="csSyncGroupsBtn" class="btn btn-light border fw-semibold">
                                <i class="mdi mdi-sync me-1"></i> Sync All Branch &amp; Dept Groups
                            </button>
                            <button type="button" id="csCleanupNowBtn" class="btn btn-outline-danger fw-semibold">
                                <i class="mdi mdi-delete-clock-outline me-1"></i> Run Auto-Delete Cleanup Now
                            </button>
                        </div>
                        <button type="submit" id="csSaveBtn" class="btn hr-btnbg px-4 fw-semibold">
                            <i class="mdi mdi-content-save-outline me-1"></i> Save Chat Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    if (token) headers['Authorization'] = 'Bearer ' + token;

    async function saveChatSettings(extra = {}) {
        const autoDaysRaw = document.getElementById('csAutoDeleteDays').value.trim();
        const payload = Object.assign({
            chat_enabled: document.getElementById('csEnabled').checked,
            allow_cross_branch_direct: document.getElementById('csCrossBranch').checked,
            max_file_size_mb: parseInt(document.getElementById('csMaxFileSize').value || '10', 10),
            allowed_file_types: document.getElementById('csAllowedTypes').value.trim(),
            auto_delete_days: (autoDaysRaw !== '' && parseInt(autoDaysRaw, 10) > 0) ? parseInt(autoDaysRaw, 10) : null,
        }, extra);

        const res = await fetch('<?= base_url('api/chat/settings') ?>', {
            method: 'POST',
            headers: headers,
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || json.status !== 'success') {
            Swal.fire('Error', json?.message || 'Failed to update chat settings.', 'error');
            return;
        }
        let detail = json.message;
        if (extra.run_sync_now && json.sync_result) {
            detail = `Synced ${json.sync_result.branch_groups} branch group(s) & ${json.sync_result.department_groups} department group(s).`;
        } else if (extra.run_cleanup_now) {
            detail = `Cleanup finished: ${json.purged_count || 0} old message(s) removed.`;
        }
        Swal.fire('Saved', detail, 'success');
    }

    document.getElementById('chatSettingsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveChatSettings();
    });
    document.getElementById('csSyncGroupsBtn').addEventListener('click', function() {
        saveChatSettings({ run_sync_now: true });
    });
    document.getElementById('csCleanupNowBtn').addEventListener('click', function() {
        saveChatSettings({ run_cleanup_now: true });
    });
});
</script>

<?= $this->endSection() ?>
