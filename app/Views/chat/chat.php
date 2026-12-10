<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .chat-page-wrap {
        font-family: "Manrope", "Poppins", sans-serif;
    }
    .chat-shell {
        display: grid;
        grid-template-columns: 350px minmax(0, 1fr);
        height: calc(100vh - 108px);
        min-height: 540px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
    }

    /* Left Sidebar */
    .chat-sidebar-pane {
        display: flex;
        flex-direction: column;
        border-right: 1px solid #e2e8f0;
        background: #ffffff;
        min-height: 0;
        overflow: hidden;
    }
    .chat-sidebar-top {
        background: var(--hr-primary, #0b3d2e);
        color: #ffffff;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
    }
    .chat-ws-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .chat-ws-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #fbbf24;
    }
    .chat-ws-dot.online { background: #4ade80; }
    .chat-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .chat-icon-btn:hover { background: rgba(255, 255, 255, 0.24); }
    .chat-search-box {
        padding: 10px 12px 6px;
        flex-shrink: 0;
    }
    .chat-search-input-wrap {
        position: relative;
    }
    .chat-search-input-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }
    .chat-search-input-wrap input {
        width: 100%;
        height: 36px;
        padding: 0 12px 0 34px;
        border: 1px solid #dbe2ea;
        border-radius: 9px;
        font-size: 13px;
        background: #f8fafc;
        outline: none;
    }
    .chat-search-input-wrap input:focus {
        border-color: var(--hr-primary, #0b3d2e);
        background: #ffffff;
    }
    .chat-tabs-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 4px;
        padding: 6px 12px 10px;
        border-bottom: 1px solid #f1f5f9;
        flex-shrink: 0;
    }
    .chat-filter-tab {
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 11.5px;
        font-weight: 600;
        padding: 6px 2px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .chat-filter-tab.active {
        background: var(--hr-primary, #0b3d2e);
        color: #ffffff;
    }
    .chat-conv-list {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 4px 0;
    }
    .chat-conv-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        cursor: pointer;
        border-bottom: 1px solid #f8fafc;
        transition: background 0.12s ease;
    }
    .chat-conv-item:hover { background: #f8fafc; }
    .chat-conv-item.active {
        background: #ecfdf5;
        border-left: 3px solid var(--hr-primary, #0b3d2e);
        padding-left: 9px;
    }
    .chat-avatar-wrap {
        position: relative;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
    }
    .chat-avatar-img {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        background: #ffffff;
        border: 1px solid #e2e8f0;
    }
    .chat-group-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
        color: var(--hr-primary-text, #0b3d2e);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
    }
    .chat-online-dot {
        position: absolute;
        right: 1px;
        bottom: 1px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #22c55e;
        border: 2px solid #ffffff;
    }
    .chat-conv-mid {
        flex: 1 1 auto;
        min-width: 0;
    }
    .chat-conv-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 6px;
        margin-bottom: 2px;
    }
    .chat-conv-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .chat-conv-time {
        font-size: 11px;
        color: #64748b;
        flex-shrink: 0;
    }
    .chat-conv-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
    }
    .chat-conv-preview {
        font-size: 12px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .chat-unread-pill {
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: var(--hr-primary, #0b3d2e);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Right Conversation Area */
    .chat-main-pane {
        display: flex;
        flex-direction: column;
        min-height: 0;
        background: #f3f6f4;
        position: relative;
        overflow: hidden;
    }
    .chat-empty-state {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 24px;
        background: #f8fafc;
    }
    .chat-active-pane {
        display: none;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }
    .chat-active-pane.visible {
        display: flex;
    }
    .chat-header-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }
    .chat-header-action {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 17px;
        transition: all 0.15s ease;
    }
    .chat-header-action:hover,
    .chat-header-action.active {
        background: #ecfdf5;
        border-color: var(--hr-primary, #0b3d2e);
        color: var(--hr-primary-text, #0b3d2e);
    }
    .chat-insearch-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 8px 14px;
        display: none;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .chat-insearch-bar.open { display: flex; }
    .chat-pinned-bar {
        background: #ecfdf5;
        border-bottom: 1px solid #bbf7d0;
        padding: 7px 14px;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 12.5px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .chat-pinned-bar.open { display: flex; }

    .chat-messages-area {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .chat-date-divider {
        align-self: center;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 999px;
        margin: 8px 0 4px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .chat-system-pill {
        align-self: center;
        background: #e2e8f0;
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 999px;
        margin: 4px 0;
        text-align: center;
        max-width: 85%;
    }
    .chat-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 74%;
        position: relative;
    }
    .chat-msg-row.own {
        align-self: flex-end;
        align-items: flex-end;
    }
    .chat-msg-row.peer {
        align-self: flex-start;
        align-items: flex-start;
    }
    .chat-bubble {
        position: relative;
        padding: 8px 11px 6px;
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
        font-size: 13.5px;
        line-height: 1.45;
        word-break: break-word;
        min-width: 90px;
    }
    .chat-msg-row.peer .chat-bubble {
        background: #ffffff;
        color: #0f172a;
        border-top-left-radius: 3px;
    }
    .chat-msg-row.own .chat-bubble {
        background: #dcfce7;
        color: #0f172a;
        border-top-right-radius: 3px;
    }
    .chat-msg-row.flash .chat-bubble {
        box-shadow: 0 0 0 3px #16a34a;
    }
    .chat-bubble-sender {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--hr-primary-text, #0b3d2e);
        margin-bottom: 2px;
    }
    .chat-reply-quote {
        border-left: 3px solid var(--hr-primary, #0b3d2e);
        background: rgba(15, 23, 42, 0.05);
        border-radius: 6px;
        padding: 4px 8px;
        margin-bottom: 5px;
        font-size: 12px;
        cursor: pointer;
    }
    .chat-msg-img-thumb {
        max-width: 240px;
        max-height: 240px;
        border-radius: 8px;
        cursor: pointer;
        display: block;
        margin-bottom: 4px;
        object-fit: cover;
    }
    .chat-file-card {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 7px 10px;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.05);
        margin-bottom: 4px;
        min-width: 200px;
    }
    .chat-bubble-meta {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
        margin-top: 3px;
        font-size: 10.5px;
        color: #64748b;
    }
    .chat-tick-read {
        color: #15803d;
        font-weight: 700;
    }
    .chat-msg-actions-btn {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.85);
        color: #475569;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    .chat-bubble:hover .chat-msg-actions-btn,
    .chat-msg-actions-btn.show {
        display: inline-flex;
    }

    /* Typing + Composer */
    .chat-typing-bar {
        padding: 3px 16px;
        font-size: 12px;
        font-style: italic;
        color: var(--hr-primary-text, #0b3d2e);
        min-height: 22px;
        background: #f3f6f4;
        flex-shrink: 0;
    }
    .chat-composer-wrap {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 8px 12px;
        flex-shrink: 0;
        position: relative;
    }
    .chat-composer-banner {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        background: #f8fafc;
        border-left: 3px solid var(--hr-primary, #0b3d2e);
        border-radius: 6px;
        padding: 6px 10px;
        margin-bottom: 6px;
        font-size: 12px;
    }
    .chat-composer-banner.open { display: flex; }
    .chat-composer-row {
        display: flex;
        align-items: flex-end;
        gap: 8px;
    }
    .chat-textarea {
        flex: 1 1 auto;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 13.5px;
        resize: none;
        max-height: 110px;
        line-height: 1.4;
        outline: none;
        background: #f8fafc;
    }
    .chat-textarea:focus {
        border-color: var(--hr-primary, #0b3d2e);
        background: #ffffff;
    }
    .chat-send-btn {
        height: 40px;
        min-width: 44px;
        padding: 0 14px;
        border: none;
        border-radius: 10px;
        background: var(--hr-primary, #0b3d2e);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: 600;
    }
    .chat-send-btn:disabled { opacity: 0.6; cursor: not-allowed; }
    .chat-emoji-popover {
        position: absolute;
        bottom: 62px;
        left: 12px;
        width: 280px;
        max-width: calc(100% - 24px);
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
        padding: 8px;
        display: none;
        z-index: 50;
    }
    .chat-emoji-popover.open { display: block; }
    .chat-emoji-grid {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 3px;
        max-height: 190px;
        overflow-y: auto;
    }
    .chat-emoji-btn {
        border: none;
        background: transparent;
        font-size: 19px;
        padding: 4px;
        border-radius: 6px;
        cursor: pointer;
    }
    .chat-emoji-btn:hover { background: #f1f5f9; }
    .chat-announce-lock {
        display: none;
        text-align: center;
        padding: 10px;
        font-size: 12.5px;
        color: #64748b;
        background: #f8fafc;
        border-radius: 8px;
        font-weight: 600;
    }

    @media (max-width: 991.98px) {
        .content-wrapper:has(.chat-page-wrap) {
            padding: 0 0 64px 0 !important;
        }
        .chat-shell {
            grid-template-columns: 1fr;
            height: calc(100vh - 126px);
            border-radius: 0;
            border-left: 0;
            border-right: 0;
        }
        .chat-shell:not(.mobile-chat-open) .chat-main-pane {
            display: none;
        }
        .chat-shell.mobile-chat-open .chat-sidebar-pane {
            display: none;
        }
        .chat-msg-row {
            max-width: 86%;
        }
    }
</style>

<div class="chat-page-wrap">
    <?php if (empty($chatSettings['chat_enabled']) && $role !== 'admin'): ?>
        <div class="card border-0 shadow-sm p-5 text-center my-4">
            <i class="mdi mdi-chat-remove-outline fs-1 text-muted mb-2"></i>
            <h5 class="fw-bold">Company Chat is Currently Disabled</h5>
            <p class="text-muted mb-0">An administrator has temporarily disabled chat across the organization.</p>
        </div>
    <?php else: ?>
    <div class="chat-shell" id="chatShell">
        <!-- Left Conversations List Panel -->
        <aside class="chat-sidebar-pane">
            <div class="chat-sidebar-top">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <img src="<?= esc($currentUser['avatar_url']) ?>" alt="Me" class="rounded-circle js-round-avatar" data-logo-pad="3" style="width:34px;height:34px;object-fit:cover;background:#fff;border:1.5px solid #fff;" onload="window.applyRoundAvatarFit && window.applyRoundAvatarFit(this)">
                    <div class="min-w-0">
                        <div class="fw-bold text-truncate" style="font-size:14px;">Korvia Chat</div>
                        <div class="chat-ws-badge">
                            <span class="chat-ws-dot" id="chatWsDot"></span>
                            <span id="chatWsStatus">Connecting...</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="chat-icon-btn position-relative" id="btnChatNotifToggle" title="Browser Notifications">
                        <i class="mdi mdi-bell-outline" id="chatNotifIcon"></i>
                    </button>
                    <?php if (in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true)): ?>
                        <button type="button" class="chat-icon-btn" id="btnOpenManagerChat" title="Department / Branch Manager Chats">
                            <i class="mdi mdi-account-tie-outline"></i>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="chat-icon-btn" id="btnOpenNewChat" title="New 1-to-1 Chat">
                        <i class="mdi mdi-message-plus-outline"></i>
                    </button>
                </div>
            </div>

            <div class="chat-search-box">
                <div class="chat-search-input-wrap">
                    <i class="mdi mdi-magnify"></i>
                    <input type="text" id="chatGlobalSearch" placeholder="Search conversations or messages...">
                </div>
            </div>

            <div class="chat-tabs-row">
                <button type="button" class="chat-filter-tab active" data-chat-tab="all">Chats</button>
                <button type="button" class="chat-filter-tab" data-chat-tab="employees">Employees</button>
                <button type="button" class="chat-filter-tab" data-chat-tab="department">Department</button>
                <button type="button" class="chat-filter-tab" data-chat-tab="branch">Branch</button>
            </div>

            <div id="chatEmpDeptFilterWrap" class="px-2 py-2 border-bottom bg-light d-none" style="flex-shrink:0;">
                <select id="chatSidebarDeptFilter" class="form-select form-select-sm">
                    <option value="0">All Departments</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= (int) $d['id'] ?>"><?= esc(($d['branch_name'] ? $d['branch_name'] . ' – ' : '') . $d['department_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="chat-conv-list" id="chatConvList">
                <div class="text-center py-5 text-muted small">Loading conversations...</div>
            </div>
        </aside>

        <!-- Right Active Chat Panel -->
        <section class="chat-main-pane">
            <div class="chat-empty-state" id="chatEmptyState">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:74px;height:74px;background:rgba(11,61,46,0.1);color:var(--hr-primary,#0b3d2e);">
                    <i class="mdi mdi-forum-outline" style="font-size:36px;"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">Korvia HR Real-Time Chat</h5>
                <p class="text-muted small mb-3" style="max-width:340px;">
                    Select a conversation on the left, message teammates directly, or coordinate across department and branch groups.
                </p>
                <button type="button" class="btn hr-btnbg btn-sm px-3 fw-semibold" id="btnEmptyStartChat">
                    <i class="mdi mdi-message-plus-outline me-1"></i> Start New Chat
                </button>
            </div>

            <div class="chat-active-pane" id="chatActivePane">
                <header class="chat-header-bar">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" class="chat-header-action d-lg-none" id="btnMobileBack" title="Back to conversations">
                            <i class="mdi mdi-arrow-left"></i>
                        </button>
                        <div id="activeChatAvatarWrap"></div>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate d-flex align-items-center gap-2" style="font-size:14.5px;">
                                <span id="activeChatName">-</span>
                                <span class="badge bg-warning text-dark d-none" id="activeChatAnnBadge" style="font-size:10px;">Announcement Only</span>
                            </div>
                            <div class="text-muted text-truncate" id="activeChatSubtitle" style="font-size:11.5px;">-</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="chat-header-action" id="btnToggleInSearch" title="Search in chat"><i class="mdi mdi-magnify"></i></button>
                        <button type="button" class="chat-header-action" id="btnToggleMute" title="Mute / Unmute"><i class="mdi mdi-bell-outline"></i></button>
                        <button type="button" class="chat-header-action" id="btnTogglePin" title="Pin / Unpin conversation"><i class="mdi mdi-pin-outline"></i></button>
                        <button type="button" class="chat-header-action d-none" id="btnToggleAnnOnly" title="Toggle Announcement-Only Mode"><i class="mdi mdi-bullhorn-outline"></i></button>
                        <button type="button" class="chat-header-action d-none" id="btnGroupMembers" title="Group Members & Admins"><i class="mdi mdi-account-group-outline"></i></button>
                    </div>
                </header>

                <div class="chat-insearch-bar" id="chatInSearchBar">
                    <input type="text" id="chatInSearchInput" class="form-control form-control-sm" placeholder="Search inside this conversation...">
                    <button type="button" class="btn btn-sm btn-light border" id="btnClearInSearch">Clear</button>
                </div>

                <div class="chat-pinned-bar" id="chatPinnedBar">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <i class="mdi mdi-pin text-success"></i>
                        <span class="fw-semibold text-success">Pinned:</span>
                        <span class="text-dark text-truncate" id="chatPinnedText"></span>
                    </div>
                    <button type="button" class="btn btn-sm py-0 px-1 text-muted d-none" id="btnUnpinMessage" title="Unpin message">
                        <i class="mdi mdi-close"></i>
                    </button>
                </div>

                <div class="chat-messages-area" id="chatMessagesWrap">
                    <div id="chatLoadMoreHolder" class="text-center py-2 d-none">
                        <span class="badge bg-light text-secondary border">Loading older messages...</span>
                    </div>
                    <div id="chatMessagesList" class="d-flex flex-column gap-1"></div>
                </div>

                <div class="chat-typing-bar" id="chatTypingBar"></div>

                <footer class="chat-composer-wrap">
                    <div class="chat-emoji-popover" id="chatEmojiPopover">
                        <div class="small fw-bold text-muted mb-1 px-1">Emojis</div>
                        <div class="chat-emoji-grid" id="chatEmojiGrid"></div>
                    </div>

                    <div class="chat-composer-banner" id="chatReplyBanner">
                        <div class="min-w-0">
                            <div class="fw-bold text-success" id="chatBannerTitle">Replying</div>
                            <div class="text-muted text-truncate" id="chatBannerText"></div>
                        </div>
                        <button type="button" class="btn btn-sm py-0 px-1 text-muted" id="btnCancelBanner"><i class="mdi mdi-close"></i></button>
                    </div>

                    <div class="chat-composer-banner" id="chatFileBanner">
                        <div class="min-w-0">
                            <div class="fw-bold text-dark"><i class="mdi mdi-paperclip me-1"></i><span id="chatFileBannerName"></span></div>
                            <div class="text-muted" id="chatFileBannerSize" style="font-size:11px;"></div>
                        </div>
                        <button type="button" class="btn btn-sm py-0 px-1 text-muted" id="btnRemoveAttachment"><i class="mdi mdi-close"></i></button>
                    </div>

                    <div class="chat-announce-lock" id="chatAnnounceLock">
                        <i class="mdi mdi-bullhorn-outline me-1"></i> Only group managers or admins can send messages in this announcement group.
                    </div>

                    <div class="chat-composer-row" id="chatComposerRow">
                        <button type="button" class="chat-header-action" id="btnEmojiToggle" title="Emoji">
                            <i class="mdi mdi-emoticon-outline"></i>
                        </button>
                        <label for="chatFileInput" class="chat-header-action mb-0" title="Attach image, PDF, Word, Excel (max <?= (int) ($chatSettings['max_file_size_mb'] ?? 10) ?> MB)">
                            <i class="mdi mdi-paperclip"></i>
                        </label>
                        <input type="file" id="chatFileInput" class="d-none">
                        <textarea id="chatMessageInput" class="chat-textarea" rows="1" placeholder="Type a message..."></textarea>
                        <button type="button" class="chat-send-btn" id="btnSendMessage" title="Send">
                            <i class="mdi mdi-send"></i>
                        </button>
                    </div>
                </footer>
            </div>
        </section>
    </div>
    <?php endif; ?>
</div>

<!-- New 1-to-1 Chat Modal -->
<div class="modal fade" id="newChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 540px; max-width: 540px;">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header text-white py-2 px-3" style="background: var(--hr-primary, #0b3d2e);">
                <h6 class="modal-title fw-bold mb-0"><i class="mdi mdi-account-search-outline me-1"></i> Start New Direct Chat</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="row g-2 mb-2">
                    <div class="col-sm-7">
                        <input type="text" id="contactSearchInput" class="form-control form-control-sm" placeholder="Search by Name or Emp ID (e.g. K-0015)...">
                    </div>
                    <div class="col-sm-5">
                        <select id="contactDeptFilter" class="form-select form-select-sm">
                            <option value="0">All Departments</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= (int) $d['id'] ?>"><?= esc(($d['branch_name'] ? $d['branch_name'] . ' – ' : '') . $d['department_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div id="contactPickerList" style="max-height:360px;overflow-y:auto;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Manager Chat Modal (Dept <-> Dept, Branch <-> Branch, Branch Managers Group) -->
<div class="modal fade" id="managerChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="--bs-modal-width: 500px; max-width: 500px;">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header text-white py-2 px-3" style="background: var(--hr-primary, #0b3d2e);">
                <h6 class="modal-title fw-bold mb-0"><i class="mdi mdi-account-tie-outline me-1"></i> Manager Coordination Chats</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <?php if (in_array($role, ['branch_admin', 'hr', 'admin'], true)): ?>
                    <div class="border rounded-3 p-2 mb-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold small text-dark">Branch Managers Group</div>
                                <div class="text-muted" style="font-size:11px;">All Branch Managers, HR &amp; Admin</div>
                            </div>
                            <button type="button" class="btn btn-sm hr-btnbg fw-semibold" id="btnOpenManagersGroup">Open Group</button>
                        </div>
                    </div>

                    <div class="border rounded-3 p-2 mb-3">
                        <div class="fw-bold small text-dark mb-2">Branch ↔ Branch Chat</div>
                        <div class="row g-2">
                            <?php if (in_array($role, ['admin', 'hr'], true)): ?>
                                <div class="col-6">
                                    <select id="b2bSource" class="form-select form-select-sm">
                                        <option value="">Branch 1</option>
                                        <?php foreach ($branches as $br): ?>
                                            <option value="<?= (int) $br['id'] ?>"><?= esc($br['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <div class="<?= in_array($role, ['admin', 'hr'], true) ? 'col-6' : 'col-8' ?>">
                                <select id="b2bTarget" class="form-select form-select-sm">
                                    <option value="">Select Target Branch</option>
                                    <?php foreach ($branches as $br): ?>
                                        <option value="<?= (int) $br['id'] ?>"><?= esc($br['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="<?= in_array($role, ['admin', 'hr'], true) ? 'col-12 d-grid' : 'col-4 d-grid' ?>">
                                <button type="button" class="btn btn-sm hr-btnbg fw-semibold" id="btnStartB2B">Open Branch Chat</button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="border rounded-3 p-2">
                    <div class="fw-bold small text-dark mb-2">Department ↔ Department Chat</div>
                    <div class="row g-2">
                        <?php if ($role !== 'department_manager'): ?>
                            <div class="col-6">
                                <select id="d2dSource" class="form-select form-select-sm">
                                    <option value="">Department 1</option>
                                    <?php foreach ($departments as $d): ?>
                                        <option value="<?= (int) $d['id'] ?>"><?= esc(($d['branch_name'] ? $d['branch_name'] . ' – ' : '') . $d['department_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="<?= $role !== 'department_manager' ? 'col-6' : 'col-8' ?>">
                            <select id="d2dTarget" class="form-select form-select-sm">
                                <option value="">Select Target Department</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int) $d['id'] ?>"><?= esc(($d['branch_name'] ? $d['branch_name'] . ' – ' : '') . $d['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="<?= $role !== 'department_manager' ? 'col-12 d-grid' : 'col-4 d-grid' ?>">
                            <button type="button" class="btn btn-sm hr-btnbg fw-semibold" id="btnStartD2D">Open Dept Chat</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Group Members & Read-By Modals + Image Lightbox -->
<div class="modal fade" id="chatMembersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 480px; max-width: 480px;">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header text-white py-2 px-3" style="background: var(--hr-primary, #0b3d2e);">
                <h6 class="modal-title fw-bold mb-0"><i class="mdi mdi-account-group-outline me-1"></i> Group Members</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="chatMembersBody" style="max-height:380px;overflow-y:auto;"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="chatReadsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 420px; max-width: 420px;">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header text-white py-2 px-3" style="background: var(--hr-primary, #0b3d2e);">
                <h6 class="modal-title fw-bold mb-0"><i class="mdi mdi-check-all me-1"></i> Message Read By</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="chatReadsBody" style="max-height:340px;overflow-y:auto;"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="chatImageLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="--bs-modal-width: 720px; max-width: 720px;">
        <div class="modal-content border-0 bg-dark text-white rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-2 px-3">
                <span class="small fw-semibold text-truncate" id="lightboxCaption">Image Preview</span>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" id="lightboxDownload" class="btn btn-sm btn-success" download><i class="mdi mdi-download me-1"></i>Download</a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body text-center p-2 bg-black">
                <img src="" id="lightboxImg" alt="Preview" style="max-width:100%;max-height:75vh;object-fit:contain;">
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const CURRENT_USER = <?= json_encode($currentUser) ?>;
    const CHAT_SETTINGS = <?= json_encode($chatSettings) ?>;
    const WS_TOKEN = <?= json_encode($wsToken) ?>;
    const WS_PORT = <?= (int) $wsPort ?>;
    const WS_CUSTOM_URL = <?= json_encode($wsCustomUrl) ?>;
    const INITIAL_CONV_ID = <?= (int) $initialConvId ?>;
    const ALLOWED_EXTS = new Set(String(CHAT_SETTINGS.allowed_file_types || '').split(',').map(s => s.trim().toLowerCase()).filter(Boolean));
    const MAX_BYTES = (parseInt(CHAT_SETTINGS.max_file_size_mb || 10, 10) || 10) * 1024 * 1024;
    const BASE_URL = '<?= rtrim(base_url(), '/') ?>';

    const state = {
        tab: 'all',
        globalSearch: '',
        conversations: [],
        activeConvId: null,
        activeConv: null,
        activeMemberIds: [],
        messages: [],
        hasMore: false,
        loadingMessages: false,
        replyTo: null,
        editingMsg: null,
        pendingFile: null,
        inChatSearch: '',
        onlineUsers: new Set(),
        typingTimer: null,
        remoteTypingTimer: null,
        ws: null,
        wsConnected: false,
        lastMsgId: 0,
    };

    function authHeaders(extra = {}) {
        const tok = localStorage.getItem('token') || localStorage.getItem('auth_token') || WS_TOKEN || '';
        const h = Object.assign({ 'X-Requested-With': 'XMLHttpRequest' }, extra);
        if (tok) h['Authorization'] = 'Bearer ' + tok;
        return h;
    }

    async function apiFetch(path, opts = {}) {
        opts.headers = authHeaders(opts.headers || {});
        opts.credentials = 'same-origin';
        const res = await fetch(BASE_URL + path, opts);
        const json = await res.json();
        if (!res.ok || json.status === 'error') {
            throw new Error(json?.message || 'Request failed');
        }
        return json;
    }

    function esc(s) {
        if (s === null || s === undefined) return '';
        const d = document.createElement('div');
        d.textContent = String(s);
        return d.innerHTML;
    }

    function parseChatDate(dtStr) {
        if (!dtStr) return null;
        let s = String(dtStr).trim();
        if (!s) return null;
        if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/.test(s)) {
            s = s.replace(' ', 'T') + 'Z';
        } else {
            s = s.replace(' ', 'T');
        }
        const d = new Date(s);
        return isNaN(d.getTime()) ? null : d;
    }

    function fmtTime(dtStr) {
        const d = parseChatDate(dtStr);
        if (!d) return '';
        return d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
    }

    function fmtDateLabel(dtStr) {
        const d = parseChatDate(dtStr);
        if (!d) return '';
        const today = new Date();
        const yest = new Date(Date.now() - 86400000);
        const sameDay = (a, b) => a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
        if (sameDay(d, today)) return 'Today';
        if (sameDay(d, yest)) return 'Yesterday';
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function fmtBytes(bytes) {
        if (!bytes) return '';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(1) + ' MB';
    }

    function convIconForType(type) {
        if (type === 'department_group') return 'mdi-briefcase-outline';
        if (type === 'branch_group') return 'mdi-office-building-outline';
        if (type === 'department_to_department') return 'mdi-swap-horizontal';
        if (type === 'branch_to_branch') return 'mdi-source-branch';
        if (type === 'managers_group') return 'mdi-account-tie';
        return 'mdi-account';
    }

    function showModalById(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (el.parentElement !== document.body) document.body.appendChild(el);
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
        } else if (window.jQuery && window.jQuery(el).modal) {
            window.jQuery(el).modal('show');
        }
    }

    function hideModalById(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).hide();
        } else if (window.jQuery && window.jQuery(el).modal) {
            window.jQuery(el).modal('hide');
        }
    }

    // ---- WebSocket + Presence + Notification Helpers ----

    function connectWebSocket() {
        const dot = document.getElementById('chatWsDot');
        const label = document.getElementById('chatWsStatus');
        const proto = (window.location.protocol === 'https:') ? 'wss://' : 'ws://';
        const url = (WS_CUSTOM_URL || `${proto}${window.location.hostname}:${WS_PORT}`) + `?token=${encodeURIComponent(WS_TOKEN)}`;

        try {
            const ws = new WebSocket(url);
            state.ws = ws;

            ws.onopen = () => {
                state.wsConnected = true;
                if (dot) dot.classList.add('online');
                if (label) label.textContent = 'Live';
            };

            ws.onmessage = (ev) => {
                let evt;
                try { evt = JSON.parse(ev.data); } catch (_) { return; }
                handleWsEvent(evt);
            };

            ws.onclose = () => {
                state.wsConnected = false;
                if (dot) dot.classList.remove('online');
                if (label) label.textContent = 'Sync Mode';
                setTimeout(connectWebSocket, 5000);
            };

            ws.onerror = () => {
                state.wsConnected = false;
                if (dot) dot.classList.remove('online');
                if (label) label.textContent = 'Sync Mode';
            };
        } catch (_) {
            if (label) label.textContent = 'Sync Mode';
        }
    }

    function handleWsEvent(evt) {
        if (!evt || !evt.type) return;
        const p = evt.payload || {};

        if (evt.type === 'connected') {
            state.onlineUsers = new Set((evt.online_user_ids || []).map(Number));
            renderConversations();
            updateActiveHeader();
            return;
        }

        if (evt.type === 'presence') {
            const uid = Number(p.user_id || 0);
            if (uid) {
                if (p.is_online) state.onlineUsers.add(uid);
                else state.onlineUsers.delete(uid);
                renderConversations();
                updateActiveHeader();
            }
            return;
        }

        if (evt.type === 'typing') {
            if (Number(evt.conversation_id) === Number(state.activeConvId) && Number(p.user_id) !== Number(CURRENT_USER.id)) {
                const bar = document.getElementById('chatTypingBar');
                if (bar) {
                    bar.textContent = p.is_typing ? `${p.user_name || 'Someone'} is typing...` : '';
                    clearTimeout(state.remoteTypingTimer);
                    if (p.is_typing) {
                        state.remoteTypingTimer = setTimeout(() => { bar.textContent = ''; }, 3500);
                    }
                }
            }
            return;
        }

        if (evt.type === 'message.new' && p.message) {
            const msg = p.message;
            msg.is_own = (Number(msg.sender_id) === Number(CURRENT_USER.id));
            if (msg.id > state.lastMsgId) state.lastMsgId = msg.id;

            if (Number(msg.conversation_id) === Number(state.activeConvId)) {
                appendOrUpdateMessage(msg);
                scrollMessagesToBottom();
                if (!msg.is_own) {
                    markActiveConversationRead(msg.id);
                    const tBar = document.getElementById('chatTypingBar');
                    if (tBar) tBar.textContent = '';
                }
            }

            if (!msg.is_own && msg.message_type !== 'system') {
                const conv = state.conversations.find(c => Number(c.id) === Number(msg.conversation_id));
                const isMuted = conv ? Boolean(conv.is_muted) : false;
                const isBackgroundOrOtherConv = document.hidden
                    || (typeof document.hasFocus === 'function' && !document.hasFocus())
                    || Number(msg.conversation_id) !== Number(state.activeConvId);
                if (!isMuted && isBackgroundOrOtherConv) {
                    notifyIncomingChatMessage({
                        id: msg.id,
                        conversation_id: msg.conversation_id,
                        conversation_name: p.conversation_name || (conv ? conv.name : '') || '',
                        conversation_type: p.conversation_type || (conv ? conv.type : 'direct'),
                        sender_name: msg.sender_name || 'Employee',
                        preview: msg.body || (msg.message_type === 'image' ? 'Sent a photo' : ('Sent ' + (msg.file_name || 'a file'))),
                        created_at: msg.created_at
                    });
                }
            }

            loadConversations();
            return;
        }

        if ((evt.type === 'message.updated' || evt.type === 'message.deleted') && p.message) {
            const msg = p.message;
            msg.is_own = (Number(msg.sender_id) === Number(CURRENT_USER.id));
            if (Number(msg.conversation_id) === Number(state.activeConvId)) {
                appendOrUpdateMessage(msg);
            }
            loadConversations();
            return;
        }

        if (evt.type === 'message.deleted_for_me') {
            if (Number(evt.conversation_id) === Number(state.activeConvId)) {
                state.messages = state.messages.filter(m => Number(m.id) !== Number(p.message_id));
                renderMessages();
            }
            loadConversations();
            return;
        }

        if (evt.type === 'conversation.read') {
            if (Number(evt.conversation_id) === Number(state.activeConvId) && Number(p.reader_id) !== Number(CURRENT_USER.id)) {
                const ids = new Set((p.message_ids || []).map(Number));
                state.messages.forEach(m => {
                    if (ids.has(Number(m.id)) && m.is_own) {
                        m.read_count = (m.read_count || 0) + 1;
                        if (state.activeConv && state.activeConv.type === 'direct') {
                            m.tick_status = 'read';
                        } else if (m.read_count >= Math.max(1, state.activeMemberIds.length - 1)) {
                            m.tick_status = 'read';
                        } else {
                            m.tick_status = 'delivered';
                        }
                    }
                });
                renderMessages();
            }
            return;
        }

        if (evt.type === 'conversation.updated') {
            if (Number(evt.conversation_id) === Number(state.activeConvId)) {
                openConversation(state.activeConvId, false);
            }
            loadConversations();
        }
    }

    function sendWsTyping(isTyping) {
        if (!state.wsConnected || !state.ws || !state.activeConvId) return;
        try {
            state.ws.send(JSON.stringify({
                type: isTyping ? 'typing.start' : 'typing.stop',
                conversation_id: state.activeConvId,
                user_name: CURRENT_USER.name,
                target_user_ids: state.activeMemberIds.filter(id => Number(id) !== Number(CURRENT_USER.id)),
            }));
        } catch (_) {}
    }

    // ---- Conversations List ----

    function syncActiveHeaderFromList(convs) {
        if (!state.activeConvId || !state.activeConv || !Array.isArray(convs)) return;
        const fresh = convs.find(c => Number(c.id) === Number(state.activeConvId));
        if (!fresh) return;
        let changed = false;
        if (Boolean(state.activeConv.is_online) !== Boolean(fresh.is_online)) {
            state.activeConv.is_online = fresh.is_online;
            changed = true;
        }
        if ((state.activeConv.last_seen || '') !== (fresh.last_seen || '')) {
            state.activeConv.last_seen = fresh.last_seen;
            changed = true;
        }
        if (Number(state.activeConv.member_count || 0) !== Number(fresh.member_count || 0)) {
            state.activeConv.member_count = fresh.member_count;
            state.activeConv.subtitle = fresh.subtitle;
            changed = true;
        }
        if (changed) updateActiveHeader();
    }

    async function loadConversations() {
        const deptWrap = document.getElementById('chatEmpDeptFilterWrap');
        if (deptWrap) deptWrap.classList.toggle('d-none', state.tab !== 'employees');

        if (state.tab === 'employees') {
            await loadSidebarEmployees();
            return;
        }

        try {
            const params = new URLSearchParams({ tab: state.tab, search: state.globalSearch });
            const json = await apiFetch('/api/chat/conversations?' + params.toString());
            state.conversations = json.data || [];
            renderConversations();
            syncActiveHeaderFromList(state.conversations);

            const unread = parseInt(json.total_unread || 0, 10) || 0;
            window.dispatchEvent(new CustomEvent('korvia:chat-unread', { detail: { count: unread } }));
        } catch (err) {
            document.getElementById('chatConvList').innerHTML = `<div class="p-3 text-danger small">${esc(err.message)}</div>`;
        }
    }

    function roleBadgeText(role) {
        const map = { admin: 'Admin', hr: 'HR', branch_admin: 'Branch Mgr', department_manager: 'Dept Mgr', employee: 'Employee' };
        return map[String(role || '').toLowerCase()] || 'Staff';
    }

    async function loadSidebarEmployees() {
        const listEl = document.getElementById('chatConvList');
        if (!listEl) return;
        const deptId = document.getElementById('chatSidebarDeptFilter')?.value || '0';
        try {
            const [contactsJson, convsJson] = await Promise.all([
                apiFetch('/api/chat/contacts?' + new URLSearchParams({ department_id: deptId, search: state.globalSearch }).toString()),
                apiFetch('/api/chat/conversations?tab=direct')
            ]);
            const contacts = contactsJson.contacts || [];
            const directConvs = convsJson.data || [];
            syncActiveHeaderFromList(directConvs);
            const byPeerId = new Map();
            directConvs.forEach(c => { if (c.peer_id) byPeerId.set(Number(c.peer_id), c); });
            window.dispatchEvent(new CustomEvent('korvia:chat-unread', {
                detail: { count: parseInt(convsJson.total_unread || 0, 10) || 0 }
            }));

            if (!contacts.length) {
                listEl.innerHTML = `<div class="text-center py-5 px-3 text-muted small">No active employees match your search or branch filter.</div>`;
                return;
            }

            listEl.innerHTML = contacts.map(u => {
                const existing = byPeerId.get(Number(u.id));
                const isActive = existing && Number(existing.id) === Number(state.activeConvId);
                if (u.is_online) state.onlineUsers.add(Number(u.id));
                const isOnline = state.onlineUsers.has(Number(u.id)) || u.is_online;
                const sub = existing && existing.last_message_id
                    ? existing.last_message_preview
                    : ([u.emp_code, roleBadgeText(u.role), u.department_name, u.branch_name].filter(Boolean).join(' • ') || 'Click to start 1-to-1 chat');
                const unread = existing ? parseInt(existing.unread_count || 0, 10) : 0;

                return `
                    <div class="chat-conv-item ${isActive ? 'active' : ''} js-sidebar-emp" data-emp-id="${u.id}" data-conv-id="${existing ? existing.id : ''}">
                        <div class="chat-avatar-wrap">
                            <img src="${esc(u.avatar_url)}" class="chat-avatar-img js-round-avatar" data-logo-pad="3" onload="window.applyRoundAvatarFit && window.applyRoundAvatarFit(this)">
                            ${isOnline ? '<span class="chat-online-dot"></span>' : ''}
                        </div>
                        <div class="chat-conv-mid">
                            <div class="chat-conv-top">
                                <span class="chat-conv-name">${esc(u.name)}</span>
                                <span class="badge bg-light text-dark border" style="font-size:10px;">${esc(roleBadgeText(u.role))}</span>
                            </div>
                            <div class="chat-conv-bottom">
                                <span class="chat-conv-preview">${esc(sub)}</span>
                                ${unread > 0 ? `<span class="chat-unread-pill">${unread}</span>` : ''}
                            </div>
                        </div>
                    </div>`;
            }).join('');

            listEl.querySelectorAll('.js-sidebar-emp').forEach(el => {
                el.addEventListener('click', async () => {
                    try {
                        const res = await apiFetch('/api/chat/conversations/direct', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ employee_id: Number(el.dataset.empId) })
                        });
                        if (res.data && res.data.id) {
                            el.dataset.convId = String(res.data.id);
                            await openConversation(Number(res.data.id), true);
                        }
                    } catch (err) {
                        Swal.fire('Error', err.message, 'error');
                    }
                });
            });
        } catch (err) {
            listEl.innerHTML = `<div class="p-3 text-danger small">${esc(err.message)}</div>`;
        }
    }

    function renderConversations() {
        const listEl = document.getElementById('chatConvList');
        if (!listEl) return;

        if (state.tab === 'employees') {
            listEl.querySelectorAll('.js-sidebar-emp').forEach(el => {
                const cid = parseInt(el.dataset.convId || '0', 10);
                el.classList.toggle('active', cid > 0 && cid === Number(state.activeConvId));
            });
            return;
        }

        if (!state.conversations.length) {
            listEl.innerHTML = `<div class="text-center py-5 px-3 text-muted small">No conversations found. Click the <strong>+</strong> button above to start chatting.</div>`;
            return;
        }

        listEl.innerHTML = state.conversations.map(c => {
            const isActive = Number(c.id) === Number(state.activeConvId);
            const isOnline = (c.type === 'direct') && (state.onlineUsers.has(Number(c.peer_id)) || c.is_online);
            const avatarHtml = (c.type === 'direct' && c.avatar_url)
                ? `<img src="${esc(c.avatar_url)}" class="chat-avatar-img js-round-avatar" data-logo-pad="3" onload="window.applyRoundAvatarFit && window.applyRoundAvatarFit(this)">`
                : `<div class="chat-group-avatar"><i class="mdi ${convIconForType(c.type)}"></i></div>`;

            return `
                <div class="chat-conv-item ${isActive ? 'active' : ''}" data-conv-id="${c.id}">
                    <div class="chat-avatar-wrap">
                        ${avatarHtml}
                        ${isOnline ? '<span class="chat-online-dot"></span>' : ''}
                    </div>
                    <div class="chat-conv-mid">
                        <div class="chat-conv-top">
                            <span class="chat-conv-name">${esc(c.name)}</span>
                            <span class="chat-conv-time">${esc(fmtTime(c.last_message_time) || '')}</span>
                        </div>
                        <div class="chat-conv-bottom">
                            <span class="chat-conv-preview">
                                ${c.is_announcement_only ? '<i class="mdi mdi-bullhorn-outline text-warning me-1"></i>' : ''}
                                ${esc(c.last_message_preview || 'No messages yet')}
                            </span>
                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                ${c.is_pinned ? '<i class="mdi mdi-pin text-muted" style="font-size:12px;"></i>' : ''}
                                ${c.is_muted ? '<i class="mdi mdi-volume-off text-muted" style="font-size:12px;"></i>' : ''}
                                ${(c.unread_count > 0) ? `<span class="chat-unread-pill">${c.unread_count}</span>` : ''}
                            </div>
                        </div>
                    </div>
                </div>`;
        }).join('');

        listEl.querySelectorAll('.chat-conv-item').forEach(el => {
            el.addEventListener('click', () => {
                openConversation(Number(el.dataset.convId), true);
            });
        });
    }

    // ---- Active Conversation + Messages ----

    async function openConversation(convId, scrollBottom = true) {
        if (!convId) return;
        state.activeConvId = convId;
        window.__korviaActiveChatConvId = Number(convId);
        state.inChatSearch = '';
        state.replyTo = null;
        state.editingMsg = null;
        updateComposerBanners();
        document.getElementById('chatInSearchBar').classList.remove('open');
        document.getElementById('chatInSearchInput').value = '';
        document.getElementById('chatShell').classList.add('mobile-chat-open');
        document.getElementById('chatEmptyState').style.display = 'none';
        document.getElementById('chatActivePane').classList.add('visible');

        renderConversations();

        try {
            const json = await apiFetch(`/api/chat/conversations/${convId}/messages?limit=30`);
            const d = json.data || {};
            state.activeConv = d.conversation || {};
            state.activeMemberIds = (d.member_ids || []).map(Number);
            state.messages = d.messages || [];
            state.hasMore = Boolean(d.has_more);

            if (state.messages.length) {
                const maxId = state.messages[state.messages.length - 1].id;
                if (maxId > state.lastMsgId) state.lastMsgId = maxId;
                markActiveConversationRead(maxId);
            }

            updateActiveHeader(d.pinned_message || null);
            renderMessages();
            if (scrollBottom) scrollMessagesToBottom();
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    }

    function updateActiveHeader(pinnedMsg = undefined) {
        const c = state.activeConv;
        if (!c) return;

        const avatarWrap = document.getElementById('activeChatAvatarWrap');
        const isOnline = (c.type === 'direct') && (state.onlineUsers.has(Number(c.peer_id)) || c.is_online);
        if (avatarWrap) {
            avatarWrap.innerHTML = `<div class="chat-avatar-wrap" style="width:38px;height:38px;">
                ${(c.type === 'direct' && c.avatar_url)
                    ? `<img src="${esc(c.avatar_url)}" class="chat-avatar-img js-round-avatar" data-logo-pad="3" style="width:38px;height:38px;" onload="window.applyRoundAvatarFit && window.applyRoundAvatarFit(this)">`
                    : `<div class="chat-group-avatar" style="width:38px;height:38px;font-size:17px;"><i class="mdi ${convIconForType(c.type)}"></i></div>`}
                ${isOnline ? '<span class="chat-online-dot"></span>' : ''}
            </div>`;
        }

        document.getElementById('activeChatName').textContent = c.name || 'Conversation';
        let sub = c.subtitle || '';
        if (c.type === 'direct') {
            if (isOnline) sub = 'Online' + (c.subtitle ? ' • ' + c.subtitle : '');
            else if (c.last_seen) sub = `Last seen ${fmtDateLabel(c.last_seen)} ${fmtTime(c.last_seen)}` + (c.subtitle ? ' • ' + c.subtitle : '');
        }
        document.getElementById('activeChatSubtitle').textContent = sub;

        const isGroup = (c.type !== 'direct');
        const isGroupAdmin = (c.my_role === 'admin' || ['admin', 'hr'].includes(CURRENT_USER.role));

        document.getElementById('activeChatAnnBadge').classList.toggle('d-none', !c.is_announcement_only);
        document.getElementById('btnToggleMute').classList.toggle('active', Boolean(c.is_muted));
        document.getElementById('btnTogglePin').classList.toggle('active', Boolean(c.is_pinned));
        document.getElementById('btnGroupMembers').classList.toggle('d-none', !isGroup);
        document.getElementById('btnToggleAnnOnly').classList.toggle('d-none', !(isGroup && isGroupAdmin));
        document.getElementById('btnToggleAnnOnly').classList.toggle('active', Boolean(c.is_announcement_only));

        const locked = Boolean(isGroup && c.is_announcement_only && !isGroupAdmin);
        document.getElementById('chatAnnounceLock').style.display = locked ? 'block' : 'none';
        document.getElementById('chatComposerRow').style.display = locked ? 'none' : 'flex';

        if (pinnedMsg !== undefined) {
            const pBar = document.getElementById('chatPinnedBar');
            const pText = document.getElementById('chatPinnedText');
            const unpinBtn = document.getElementById('btnUnpinMessage');
            if (pinnedMsg && !pinnedMsg.is_deleted) {
                pText.textContent = (pinnedMsg.sender_name ? pinnedMsg.sender_name + ': ' : '') + (pinnedMsg.body || pinnedMsg.file_name || 'Attachment');
                pBar.dataset.msgId = pinnedMsg.id;
                pBar.classList.add('open');
                unpinBtn.classList.toggle('d-none', isGroup && !isGroupAdmin);
            } else {
                pBar.classList.remove('open');
            }
        }
    }

    async function markActiveConversationRead(upToId) {
        if (!state.activeConvId || !upToId) return;
        try {
            await apiFetch(`/api/chat/conversations/${state.activeConvId}/read`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ last_message_id: upToId })
            });
            const c = state.conversations.find(x => Number(x.id) === Number(state.activeConvId));
            if (c) c.unread_count = 0;
            renderConversations();
            const totalUnread = state.conversations.reduce((acc, item) => acc + (parseInt(item.unread_count || 0, 10) || 0), 0);
            window.dispatchEvent(new CustomEvent('korvia:chat-unread', { detail: { count: totalUnread } }));
        } catch (_) {}
    }

    function appendOrUpdateMessage(msg) {
        const idx = state.messages.findIndex(m => Number(m.id) === Number(msg.id));
        if (idx >= 0) state.messages[idx] = msg;
        else state.messages.push(msg);
        renderMessages();
    }

    function renderMessages() {
        const container = document.getElementById('chatMessagesList');
        if (!container) return;

        if (!state.messages.length) {
            container.innerHTML = '<div class="text-center text-muted small py-5">No messages yet. Say hello!</div>';
            return;
        }

        let html = '';
        let lastDate = '';
        const isGroup = state.activeConv && state.activeConv.type !== 'direct';
        const isGroupAdmin = state.activeConv && (state.activeConv.my_role === 'admin' || ['admin', 'hr'].includes(CURRENT_USER.role));

        state.messages.forEach(m => {
            const dLabel = fmtDateLabel(m.created_at);
            if (dLabel && dLabel !== lastDate) {
                lastDate = dLabel;
                html += `<div class="chat-date-divider">${esc(dLabel)}</div>`;
            }

            if (m.message_type === 'system') {
                html += `<div class="chat-system-pill" id="msg-${m.id}">${esc(m.body)}</div>`;
                return;
            }

            let replyHtml = '';
            if (m.reply_to) {
                replyHtml = `<div class="chat-reply-quote js-jump-msg" data-jump-id="${m.reply_to.id}">
                    <div class="fw-bold text-success" style="font-size:11px;">${esc(m.reply_to.sender_name)}</div>
                    <div class="text-muted text-truncate">${esc(m.reply_to.body)}</div>
                </div>`;
            }

            let mediaHtml = '';
            if (!m.is_deleted && m.file_url) {
                if (m.message_type === 'image') {
                    mediaHtml = `<img src="${esc(m.file_url)}" alt="${esc(m.file_name || 'Photo')}" class="chat-msg-img-thumb js-img-preview" data-url="${esc(m.file_url)}" data-name="${esc(m.file_name || 'image.png')}">`;
                } else {
                    mediaHtml = `<div class="chat-file-card">
                        <i class="mdi mdi-file-document-outline fs-4 text-primary"></i>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate" style="font-size:12.5px;">${esc(m.file_name || 'Attachment')}</div>
                            <div class="text-muted" style="font-size:11px;">${esc(fmtBytes(m.file_size))}</div>
                        </div>
                        <a href="${esc(m.file_url)}?download=1" class="btn btn-sm btn-light border py-1 px-2" download title="Download">
                            <i class="mdi mdi-download"></i>
                        </a>
                    </div>`;
                }
            }

            let tickHtml = '';
            if (m.is_own && !m.is_deleted) {
                const tickCls = (m.tick_status === 'read') ? 'chat-tick-read' : '';
                const tickIcon = (m.tick_status === 'sent') ? 'mdi-check' : 'mdi-check-all';
                const tickTitle = isGroup
                    ? 'Click to view Read By'
                    : (m.tick_status === 'read' ? 'Seen' : (m.tick_status === 'delivered' ? 'Delivered' : 'Sent'));
                const clickable = isGroup
                    ? `style="cursor:pointer;" title="${tickTitle}" data-read-msg-id="${m.id}" class="js-msg-reads ${tickCls}"`
                    : `title="${tickTitle}" class="${tickCls}"`;
                tickHtml = `<span ${clickable}><i class="mdi ${tickIcon}" style="font-size:15px;line-height:1;"></i></span>`;
            }

            const bodyText = m.is_deleted
                ? `<span class="fst-italic text-muted"><i class="mdi mdi-cancel me-1"></i>${esc(m.body)}</span>`
                : (m.body ? `<div style="white-space:pre-wrap;">${esc(m.body)}</div>` : '');

            const canPin = (!m.is_deleted && (!isGroup || isGroupAdmin));

            html += `
                <div class="chat-msg-row ${m.is_own ? 'own' : 'peer'}" id="msg-${m.id}">
                    <div class="chat-bubble">
                        ${!m.is_deleted ? `
                        <div class="dropdown position-static">
                            <button type="button" class="chat-msg-actions-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="mdi mdi-chevron-down"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:12.5px;">
                                <li><button class="dropdown-item js-msg-reply" data-msg-id="${m.id}"><i class="mdi mdi-reply me-2"></i>Reply</button></li>
                                ${m.can_edit ? `<li><button class="dropdown-item js-msg-edit" data-msg-id="${m.id}"><i class="mdi mdi-pencil-outline me-2"></i>Edit</button></li>` : ''}
                                ${canPin ? `<li><button class="dropdown-item js-msg-pin" data-msg-id="${m.id}"><i class="mdi mdi-pin-outline me-2"></i>Pin message</button></li>` : ''}
                                <li><button class="dropdown-item js-msg-del-me" data-msg-id="${m.id}"><i class="mdi mdi-eye-off-outline me-2"></i>Delete for me</button></li>
                                ${m.can_delete_everyone ? `<li><button class="dropdown-item text-danger js-msg-del-all" data-msg-id="${m.id}"><i class="mdi mdi-delete-outline me-2"></i>Delete for everyone</button></li>` : ''}
                            </ul>
                        </div>` : ''}
                        ${(isGroup && !m.is_own) ? `<div class="chat-bubble-sender">${esc(m.sender_name)}</div>` : ''}
                        ${replyHtml}
                        ${mediaHtml}
                        ${bodyText}
                        <div class="chat-bubble-meta">
                            ${(m.is_edited && !m.is_deleted) ? '<span>(edited)</span>' : ''}
                            <span>${esc(fmtTime(m.created_at))}</span>
                            ${tickHtml}
                        </div>
                    </div>
                </div>`;
        });

        container.innerHTML = html;

        // Wire bubble interactions
        container.querySelectorAll('.js-jump-msg').forEach(el => {
            el.addEventListener('click', () => jumpToMessage(Number(el.dataset.jumpId)));
        });
        container.querySelectorAll('.js-img-preview').forEach(el => {
            el.addEventListener('click', () => {
                document.getElementById('lightboxImg').src = el.dataset.url;
                document.getElementById('lightboxCaption').textContent = el.dataset.name || 'Image';
                document.getElementById('lightboxDownload').href = el.dataset.url + '?download=1';
                showModalById('chatImageLightbox');
            });
        });
        container.querySelectorAll('.js-msg-reads').forEach(el => {
            el.addEventListener('click', () => showMessageReadsModal(Number(el.dataset.readMsgId)));
        });
        container.querySelectorAll('.js-msg-reply').forEach(btn => {
            btn.addEventListener('click', () => {
                const msg = state.messages.find(x => Number(x.id) === Number(btn.dataset.msgId));
                if (!msg) return;
                state.editingMsg = null;
                state.replyTo = msg;
                updateComposerBanners();
                document.getElementById('chatMessageInput').focus();
            });
        });
        container.querySelectorAll('.js-msg-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                const msg = state.messages.find(x => Number(x.id) === Number(btn.dataset.msgId));
                if (!msg) return;
                state.replyTo = null;
                state.editingMsg = msg;
                updateComposerBanners();
                const input = document.getElementById('chatMessageInput');
                input.value = msg.body || '';
                input.focus();
            });
        });
        container.querySelectorAll('.js-msg-pin').forEach(btn => {
            btn.addEventListener('click', () => updateConvSetting({ pinned_message_id: Number(btn.dataset.msgId) }));
        });
        container.querySelectorAll('.js-msg-del-me').forEach(btn => {
            btn.addEventListener('click', () => deleteChatMessage(Number(btn.dataset.msgId), 'me'));
        });
        container.querySelectorAll('.js-msg-del-all').forEach(btn => {
            btn.addEventListener('click', () => deleteChatMessage(Number(btn.dataset.msgId), 'everyone'));
        });
    }

    function scrollMessagesToBottom() {
        const wrap = document.getElementById('chatMessagesWrap');
        if (wrap) wrap.scrollTop = wrap.scrollHeight;
    }

    function jumpToMessage(msgId) {
        const el = document.getElementById('msg-' + msgId);
        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('flash');
        setTimeout(() => el.classList.remove('flash'), 1200);
    }

    // Load older messages on scroll up
    document.getElementById('chatMessagesWrap')?.addEventListener('scroll', async function() {
        if (this.scrollTop > 40 || !state.hasMore || state.loadingMessages || !state.activeConvId || !state.messages.length) return;
        state.loadingMessages = true;
        document.getElementById('chatLoadMoreHolder').classList.remove('d-none');
        const oldHeight = this.scrollHeight;
        const firstId = state.messages[0].id;
        try {
            const json = await apiFetch(`/api/chat/conversations/${state.activeConvId}/messages?before_id=${firstId}&limit=30&q=${encodeURIComponent(state.inChatSearch)}`);
            const older = (json.data && json.data.messages) ? json.data.messages : [];
            state.hasMore = Boolean(json.data && json.data.has_more);
            if (older.length) {
                state.messages = older.concat(state.messages);
                renderMessages();
                this.scrollTop = this.scrollHeight - oldHeight;
            }
        } catch (_) {}
        document.getElementById('chatLoadMoreHolder').classList.add('d-none');
        state.loadingMessages = false;
    });

    // ---- Sending / Editing / Deleting / Settings ----

    function updateComposerBanners() {
        const banner = document.getElementById('chatReplyBanner');
        const fBanner = document.getElementById('chatFileBanner');

        if (state.editingMsg) {
            document.getElementById('chatBannerTitle').textContent = 'Editing message';
            document.getElementById('chatBannerText').textContent = state.editingMsg.body || '';
            banner.classList.add('open');
        } else if (state.replyTo) {
            document.getElementById('chatBannerTitle').textContent = 'Replying to ' + (state.replyTo.sender_name || 'User');
            document.getElementById('chatBannerText').textContent = state.replyTo.body || state.replyTo.file_name || 'Attachment';
            banner.classList.add('open');
        } else {
            banner.classList.remove('open');
        }

        if (state.pendingFile) {
            document.getElementById('chatFileBannerName').textContent = state.pendingFile.name;
            document.getElementById('chatFileBannerSize').textContent = fmtBytes(state.pendingFile.size);
            fBanner.classList.add('open');
        } else {
            fBanner.classList.remove('open');
        }
    }

    async function submitMessage() {
        if (!state.activeConvId) return;
        const inputEl = document.getElementById('chatMessageInput');
        const body = inputEl.value.trim();

        if (state.editingMsg) {
            if (!body) return;
            try {
                const json = await apiFetch(`/api/chat/messages/${state.editingMsg.id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ body })
                });
                appendOrUpdateMessage(json.data);
                state.editingMsg = null;
                inputEl.value = '';
                inputEl.style.height = 'auto';
                updateComposerBanners();
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
            return;
        }

        if (!body && !state.pendingFile) return;

        const btn = document.getElementById('btnSendMessage');
        btn.disabled = true;

        try {
            const fd = new FormData();
            fd.append('body', body);
            if (state.replyTo) fd.append('reply_to_message_id', state.replyTo.id);
            if (state.pendingFile) fd.append('file', state.pendingFile);

            const json = await apiFetch(`/api/chat/conversations/${state.activeConvId}/messages`, {
                method: 'POST',
                body: fd
            });

            if (json.data) {
                if (json.data.id > state.lastMsgId) state.lastMsgId = json.data.id;
                appendOrUpdateMessage(json.data);
                scrollMessagesToBottom();
            }
            inputEl.value = '';
            inputEl.style.height = 'auto';
            state.replyTo = null;
            state.pendingFile = null;
            document.getElementById('chatFileInput').value = '';
            updateComposerBanners();
            sendWsTyping(false);
            loadConversations();
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    }

    async function deleteChatMessage(msgId, scope) {
        try {
            const json = await apiFetch(`/api/chat/messages/${msgId}?scope=${scope}`, { method: 'DELETE' });
            if (scope === 'me') {
                state.messages = state.messages.filter(m => Number(m.id) !== Number(msgId));
                renderMessages();
            } else if (json.data) {
                appendOrUpdateMessage(json.data);
            }
            loadConversations();
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    }

    async function updateConvSetting(payload) {
        if (!state.activeConvId) return;
        try {
            await apiFetch(`/api/chat/conversations/${state.activeConvId}/settings`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            openConversation(state.activeConvId, false);
            loadConversations();
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    }

    async function showMessageReadsModal(msgId) {
        showModalById('chatReadsModal');
        const body = document.getElementById('chatReadsBody');
        body.innerHTML = '<div class="text-center py-3 text-muted small">Loading read receipts...</div>';
        try {
            const json = await apiFetch(`/api/chat/messages/${msgId}/reads`);
            const users = json.data || [];
            if (!users.length) {
                body.innerHTML = '<div class="text-center py-3 text-muted small">Not read by other members yet.</div>';
                return;
            }
            body.innerHTML = users.map(u => `
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <img src="${esc(u.avatar_url)}" class="rounded-circle js-round-avatar" data-logo-pad="3" style="width:32px;height:32px;object-fit:cover;">
                        <div class="fw-semibold small">${esc(u.full_name)}</div>
                    </div>
                    <span class="text-muted" style="font-size:11px;">${esc(fmtDateLabel(u.read_at))} ${esc(fmtTime(u.read_at))}</span>
                </div>`).join('');
        } catch (err) {
            body.innerHTML = `<div class="text-danger small">${esc(err.message)}</div>`;
        }
    }

    // ---- Contacts & Manager Chat Modals ----

    async function loadContacts() {
        const listEl = document.getElementById('contactPickerList');
        const search = document.getElementById('contactSearchInput').value.trim();
        const deptId = document.getElementById('contactDeptFilter').value;
        listEl.innerHTML = '<div class="text-center py-3 text-muted small">Loading contacts...</div>';
        try {
            const params = new URLSearchParams({ department_id: deptId, search });
            const json = await apiFetch('/api/chat/contacts?' + params.toString());
            const contacts = json.contacts || [];
            if (!contacts.length) {
                listEl.innerHTML = '<div class="text-center py-4 text-muted small">No active employees found matching your filter.</div>';
                return;
            }
            listEl.innerHTML = contacts.map(u => `
                <div class="d-flex align-items-center justify-content-between py-2 px-2 border-bottom js-pick-contact" data-emp-id="${u.id}" style="cursor:pointer;">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <div class="chat-avatar-wrap" style="width:38px;height:38px;">
                            <img src="${esc(u.avatar_url)}" class="chat-avatar-img js-round-avatar" data-logo-pad="3" style="width:38px;height:38px;">
                            ${u.is_online ? '<span class="chat-online-dot"></span>' : ''}
                        </div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark text-truncate" style="font-size:13.5px;">${esc(u.name)} <span class="text-muted fw-normal" style="font-size:11px;">(${esc(u.emp_code)})</span></div>
                            <div class="text-muted text-truncate" style="font-size:11.5px;">${esc([u.department_name, u.branch_name, u.designation_name].filter(Boolean).join(' • '))}</div>
                        </div>
                    </div>
                    <span class="btn btn-sm btn-light border py-1 px-2" style="font-size:11.5px;">Message</span>
                </div>`).join('');

            listEl.querySelectorAll('.js-pick-contact').forEach(el => {
                el.addEventListener('click', async () => {
                    try {
                        const res = await apiFetch('/api/chat/conversations/direct', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ employee_id: Number(el.dataset.empId) })
                        });
                        hideModalById('newChatModal');
                        await loadConversations();
                        openConversation(Number(res.data.id), true);
                    } catch (err) {
                        Swal.fire('Error', err.message, 'error');
                    }
                });
            });
        } catch (err) {
            listEl.innerHTML = `<div class="text-danger small">${esc(err.message)}</div>`;
        }
    }

    // ---- Emoji Picker ----
    const EMOJIS = ['😀','😃','😄','😁','😅','😂','🤣','😊','😇','🙂','😉','😍','🥰','😘','😋','😎','🤩','🥳','😏','🤔','🫡','🤗','🤝','👍','👎','👏','🙌','🙏','💪','✌️','👌','❤️','🧡','💚','🔥','⭐','🎉','✅','❌','⚠️','📌','📎','📄','📊','💼','🏢','🕒','📅','🚀','💡'];
    function initEmojis() {
        const grid = document.getElementById('chatEmojiGrid');
        const popover = document.getElementById('chatEmojiPopover');
        const input = document.getElementById('chatMessageInput');
        if (!grid) return;
        grid.innerHTML = EMOJIS.map(e => `<button type="button" class="chat-emoji-btn">${e}</button>`).join('');
        grid.querySelectorAll('.chat-emoji-btn').forEach(b => {
            b.addEventListener('click', () => {
                input.value += b.textContent;
                popover.classList.remove('open');
                input.focus();
            });
        });
    }

    function notifyIncomingChatMessage(msgObj) {
        if (!msgObj || !window.showKorviaChatBrowserNotification || !window.formatKorviaChatNotif) return;
        const formatted = window.formatKorviaChatNotif(msgObj);
        if (formatted) {
            window.showKorviaChatBrowserNotification(formatted);
        }
    }

    function syncChatNotifButton() {
        const btn = document.getElementById('btnChatNotifToggle');
        const icon = document.getElementById('chatNotifIcon');
        if (!btn || !icon || !('Notification' in window)) return;
        const perm = Notification.permission;
        if (perm === 'granted') {
            icon.className = 'mdi mdi-bell-check-outline';
            btn.style.background = 'rgba(255,255,255,0.14)';
            btn.style.color = '#fff';
            btn.title = 'Browser Notifications Active (Click to send test alert)';
        } else if (perm === 'denied') {
            icon.className = 'mdi mdi-bell-off-outline';
            btn.style.background = 'rgba(220,38,38,0.35)';
            btn.style.color = '#fecaca';
            btn.title = 'Notifications Blocked in Browser (Click for help)';
        } else {
            icon.className = 'mdi mdi-bell-ring-outline';
            btn.style.background = 'rgba(230,97,54,0.85)';
            btn.style.color = '#fff';
            btn.title = 'Enable Browser Chat Notifications';
        }
    }

    // ---- Bind Controls ----
    document.addEventListener('DOMContentLoaded', function() {
        initEmojis();
        syncChatNotifButton();

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.addEventListener('message', function(event) {
                if (event.data && event.data.type === 'OPEN_CHAT_CONVERSATION' && Number(event.data.conversationId) > 0) {
                    openConversation(Number(event.data.conversationId), true);
                }
            });
        }

        document.getElementById('btnChatNotifToggle')?.addEventListener('click', async function() {
            if (!('Notification' in window)) {
                Swal.fire('Not Supported', 'Your browser does not support desktop notifications.', 'info');
                return;
            }
            if (Notification.permission === 'granted') {
                const ok = await window.testChatDesktopNotification();
                if (!ok) {
                    Swal.fire('Notifications Ready', 'Browser alerts are enabled.', 'success');
                }
            } else if (Notification.permission === 'denied') {
                Swal.fire(
                    'Notifications Blocked',
                    'Please click the site settings icon beside the browser address bar, set Notifications to "Allow", and reload this page.',
                    'warning'
                );
            } else if (typeof window.requestNotificationPermission === 'function') {
                await window.requestNotificationPermission();
                syncChatNotifButton();
            }
        });

        window.addEventListener('beforeunload', function() {
            window.__korviaActiveChatConvId = 0;
        });

        document.querySelectorAll('.chat-filter-tab').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.chat-filter-tab').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                state.tab = btn.dataset.chatTab || 'all';
                loadConversations();
            });
        });

        let gTimer;
        document.getElementById('chatGlobalSearch')?.addEventListener('input', function() {
            clearTimeout(gTimer);
            gTimer = setTimeout(() => {
                state.globalSearch = this.value.trim();
                loadConversations();
            }, 250);
        });

        document.getElementById('chatSidebarDeptFilter')?.addEventListener('change', loadConversations);
        document.getElementById('btnOpenNewChat')?.addEventListener('click', () => { showModalById('newChatModal'); loadContacts(); });
        document.getElementById('btnEmptyStartChat')?.addEventListener('click', () => { showModalById('newChatModal'); loadContacts(); });
        document.getElementById('contactSearchInput')?.addEventListener('input', loadContacts);
        document.getElementById('contactDeptFilter')?.addEventListener('change', loadContacts);

        document.getElementById('btnOpenManagerChat')?.addEventListener('click', () => showModalById('managerChatModal'));

        document.getElementById('btnOpenManagersGroup')?.addEventListener('click', async () => {
            try {
                const res = await apiFetch('/api/chat/conversations/manager', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ mode: 'managers_group' })
                });
                hideModalById('managerChatModal');
                await loadConversations();
                openConversation(Number(res.data.id), true);
            } catch (err) { Swal.fire('Error', err.message, 'error'); }
        });

        document.getElementById('btnStartB2B')?.addEventListener('click', async () => {
            const source_branch_id = document.getElementById('b2bSource')?.value || 0;
            const target_branch_id = document.getElementById('b2bTarget')?.value || 0;
            try {
                const res = await apiFetch('/api/chat/conversations/manager', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ mode: 'branch_to_branch', source_branch_id, target_branch_id })
                });
                hideModalById('managerChatModal');
                await loadConversations();
                openConversation(Number(res.data.id), true);
            } catch (err) { Swal.fire('Error', err.message, 'error'); }
        });

        document.getElementById('btnStartD2D')?.addEventListener('click', async () => {
            const source_department_id = document.getElementById('d2dSource')?.value || 0;
            const target_department_id = document.getElementById('d2dTarget')?.value || 0;
            try {
                const res = await apiFetch('/api/chat/conversations/manager', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ mode: 'department_to_department', source_department_id, target_department_id })
                });
                hideModalById('managerChatModal');
                await loadConversations();
                openConversation(Number(res.data.id), true);
            } catch (err) { Swal.fire('Error', err.message, 'error'); }
        });

        document.getElementById('btnMobileBack')?.addEventListener('click', () => {
            document.getElementById('chatShell').classList.remove('mobile-chat-open');
            state.activeConvId = null;
        });

        document.getElementById('btnToggleInSearch')?.addEventListener('click', () => {
            const bar = document.getElementById('chatInSearchBar');
            bar.classList.toggle('open');
            if (bar.classList.contains('open')) document.getElementById('chatInSearchInput').focus();
        });

        let inTimer;
        document.getElementById('chatInSearchInput')?.addEventListener('input', function() {
            clearTimeout(inTimer);
            inTimer = setTimeout(async () => {
                if (!state.activeConvId) return;
                state.inChatSearch = this.value.trim();
                const json = await apiFetch(`/api/chat/conversations/${state.activeConvId}/messages?limit=30&q=${encodeURIComponent(state.inChatSearch)}`);
                state.messages = (json.data && json.data.messages) ? json.data.messages : [];
                renderMessages();
            }, 300);
        });

        document.getElementById('btnClearInSearch')?.addEventListener('click', () => {
            document.getElementById('chatInSearchInput').value = '';
            state.inChatSearch = '';
            document.getElementById('chatInSearchBar').classList.remove('open');
            openConversation(state.activeConvId, true);
        });

        document.getElementById('btnToggleMute')?.addEventListener('click', () => {
            if (!state.activeConv) return;
            updateConvSetting({ is_muted: !state.activeConv.is_muted });
        });
        document.getElementById('btnTogglePin')?.addEventListener('click', () => {
            if (!state.activeConv) return;
            updateConvSetting({ is_pinned: !state.activeConv.is_pinned });
        });
        document.getElementById('btnToggleAnnOnly')?.addEventListener('click', () => {
            if (!state.activeConv) return;
            updateConvSetting({ is_announcement_only: !state.activeConv.is_announcement_only });
        });
        document.getElementById('chatPinnedBar')?.addEventListener('click', (e) => {
            if (e.target.closest('#btnUnpinMessage')) return;
            const id = Number(document.getElementById('chatPinnedBar').dataset.msgId || 0);
            if (id) jumpToMessage(id);
        });
        document.getElementById('btnUnpinMessage')?.addEventListener('click', (e) => {
            e.stopPropagation();
            updateConvSetting({ pinned_message_id: 0 });
        });

        document.getElementById('btnGroupMembers')?.addEventListener('click', async () => {
            if (!state.activeConvId) return;
            showModalById('chatMembersModal');
            const body = document.getElementById('chatMembersBody');
            body.innerHTML = '<div class="text-center py-3 text-muted small">Loading members...</div>';
            try {
                const json = await apiFetch(`/api/chat/conversations/${state.activeConvId}/members`);
                const members = json.data || [];
                body.innerHTML = members.map(m => `
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <img src="${esc(m.avatar_url)}" class="rounded-circle js-round-avatar" data-logo-pad="3" style="width:34px;height:34px;object-fit:cover;">
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate small">${esc(m.full_name)} <span class="text-muted">(${esc(m.emp_code)})</span></div>
                                <div class="text-muted text-truncate" style="font-size:11px;">${esc([m.department_name, m.branch_name].filter(Boolean).join(' • '))}</div>
                            </div>
                        </div>
                        ${m.group_role === 'admin' ? '<span class="badge bg-success-subtle text-success">Admin</span>' : ''}
                    </div>`).join('');
            } catch (err) { body.innerHTML = `<div class="text-danger small">${esc(err.message)}</div>`; }
        });

        document.getElementById('btnEmojiToggle')?.addEventListener('click', (e) => {
            e.stopPropagation();
            document.getElementById('chatEmojiPopover').classList.toggle('open');
        });
        document.addEventListener('click', (e) => {
            const pop = document.getElementById('chatEmojiPopover');
            if (pop && !pop.contains(e.target) && e.target.id !== 'btnEmojiToggle') pop.classList.remove('open');
        });

        document.getElementById('chatFileInput')?.addEventListener('change', function() {
            const f = this.files[0];
            if (!f) return;
            const ext = (f.name.split('.').pop() || '').toLowerCase();
            if (!ALLOWED_EXTS.has(ext)) {
                Swal.fire('Invalid File', 'Allowed types: ' + Array.from(ALLOWED_EXTS).join(', '), 'warning');
                this.value = '';
                return;
            }
            if (f.size > MAX_BYTES) {
                Swal.fire('File Too Large', `Max allowed file size is ${CHAT_SETTINGS.max_file_size_mb || 10} MB.`, 'warning');
                this.value = '';
                return;
            }
            state.pendingFile = f;
            updateComposerBanners();
        });

        document.getElementById('btnRemoveAttachment')?.addEventListener('click', () => {
            state.pendingFile = null;
            document.getElementById('chatFileInput').value = '';
            updateComposerBanners();
        });
        document.getElementById('btnCancelBanner')?.addEventListener('click', () => {
            state.replyTo = null;
            state.editingMsg = null;
            document.getElementById('chatMessageInput').value = '';
            updateComposerBanners();
        });

        const msgInput = document.getElementById('chatMessageInput');
        msgInput?.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(110, this.scrollHeight) + 'px';
            sendWsTyping(true);
            clearTimeout(state.typingTimer);
            state.typingTimer = setTimeout(() => sendWsTyping(false), 1800);
        });
        msgInput?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                submitMessage();
            }
        });
        document.getElementById('btnSendMessage')?.addEventListener('click', submitMessage);

        loadConversations().then(() => {
            if (INITIAL_CONV_ID > 0) openConversation(INITIAL_CONV_ID, true);
        });
        connectWebSocket();

        async function runSyncPoll() {
            try {
                const params = new URLSearchParams({
                    since_msg_id: state.lastMsgId,
                    active_conversation_id: state.activeConvId || 0
                });
                const json = await apiFetch('/api/chat/sync?' + params.toString());
                if (json.messages && json.messages.length) {
                    const conv = state.conversations.find(c => Number(c.id) === Number(state.activeConvId));
                    const isMuted = conv ? Boolean(conv.is_muted) : false;
                    const isBg = document.hidden || (typeof document.hasFocus === 'function' && !document.hasFocus());
                    json.messages.forEach(m => {
                        if (m.id > state.lastMsgId) state.lastMsgId = m.id;
                        appendOrUpdateMessage(m);
                        if (!m.is_own && m.message_type !== 'system' && !isMuted && isBg) {
                            notifyIncomingChatMessage({
                                id: m.id,
                                conversation_id: m.conversation_id,
                                conversation_name: conv ? conv.name : '',
                                conversation_type: conv ? conv.type : 'direct',
                                sender_name: m.sender_name || 'Employee',
                                preview: m.body || (m.message_type === 'image' ? 'Sent a photo' : ('Sent ' + (m.file_name || 'a file'))),
                                created_at: m.created_at
                            });
                        }
                    });
                    scrollMessagesToBottom();
                    if (state.activeConvId && !document.hidden) {
                        markActiveConversationRead(state.lastMsgId);
                    }
                }
                if (json.updated_messages && json.updated_messages.length && state.activeConvId) {
                    let updatedAny = false;
                    const updMap = new Map(json.updated_messages.map(u => [Number(u.id), u]));
                    state.messages.forEach((m, idx) => {
                        const u = updMap.get(Number(m.id));
                        if (!u) return;
                        if (m.tick_status !== u.tick_status
                            || Number(m.read_count || 0) !== Number(u.read_count || 0)
                            || Boolean(m.is_edited) !== Boolean(u.is_edited)
                            || Boolean(m.is_deleted) !== Boolean(u.is_deleted)
                            || String(m.body || '') !== String(u.body || '')) {
                            state.messages[idx] = Object.assign({}, m, u);
                            updatedAny = true;
                        }
                    });
                    if (updatedAny) renderMessages();
                }
                if (json.latest_unread && Number(json.latest_unread.id) > 0) {
                    const u = json.latest_unread;
                    const isFocusedSameConv = Number(u.conversation_id) === Number(state.activeConvId)
                        && !document.hidden
                        && (typeof document.hasFocus !== 'function' || document.hasFocus());
                    if (!isFocusedSameConv) {
                        notifyIncomingChatMessage(u);
                    }
                }
                loadConversations();
            } catch (_) {}
        }

        function handleTabReturn() {
            if (document.hidden) return;
            if (state.activeConvId && state.messages.length) {
                const last = state.messages[state.messages.length - 1];
                if (last && !last.is_own) {
                    markActiveConversationRead(last.id);
                }
            }
            if (!state.wsConnected) {
                runSyncPoll();
            }
        }

        document.addEventListener('visibilitychange', handleTabReturn);
        window.addEventListener('focus', handleTabReturn);

        // Fallback sync every 2.5s when WS isn't connected
        setInterval(() => {
            if (!state.wsConnected) runSyncPoll();
        }, 2500);
    });
})();
</script>

<?= $this->endSection() ?>
