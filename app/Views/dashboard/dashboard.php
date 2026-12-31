<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>

<style>
    .dash-status-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 7px;
        border-radius: 4px;
    }
    .dash-status-absent {
        background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.14) !important;
        color: var(--hr-primary-text, #e66136) !important;
    }
    .dash-status-leave {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid rgba(var(--hr-primary-rgb, 230, 97, 54), 0.25);
    }
    .dash-status-icon,
    .dash-status-text {
        color: var(--hr-primary-text, #e66136) !important;
    }

    /* Executive Overview & Compact Queue Styles */
    .exec-header-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 14px 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
        border: 1px solid #e6ecf2;
        margin-bottom: 14px;
    }
    .exec-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .exec-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .exec-live-badge {
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .exec-live-dot {
        width: 7px;
        height: 7px;
        background: #16a34a;
        border-radius: 50%;
        display: inline-block;
    }
    .exec-subtitle {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .exec-tabs-bar {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 999px;
        margin-top: 0;
    }
    .exec-tab-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .exec-tab-btn:hover {
        color: #1e293b;
    }
    .exec-tab-btn.active {
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e) !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    @media (max-width: 767.98px) {
        .exec-header-card {
            padding: 10px 12px;
            border-radius: 12px;
            gap: 10px !important;
        }
        .exec-tabs-bar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
            border-radius: 12px;
            gap: 4px;
            padding: 4px;
        }
        .exec-tab-btn {
            padding: 8px 6px;
            font-size: 11.5px;
            border-radius: 9px;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }
    .exec-queue-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .exec-queue-title {
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #475569;
        text-transform: uppercase;
        margin: 0;
    }
    .exec-queue-refresh {
        font-size: 11.5px;
        color: #94a3b8;
    }
    .exec-mini-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        padding: 12px 14px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        cursor: pointer;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .exec-mini-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
    }
    .exec-mini-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .exec-mini-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .exec-mini-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        background-color: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12) !important;
        color: var(--hr-primary-text, #0b3d2e) !important;
    }
    .exec-mini-count {
        font-size: 20px;
        font-weight: 700;
        line-height: 1;
        color: #0f172a !important;
    }
    .exec-mini-pill {
        font-size: 10px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
        background-color: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12) !important;
        color: var(--hr-primary-text, #0b3d2e) !important;
    }
    .exec-mini-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }
    .exec-mini-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .exec-mini-pct {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 6px;
        background-color: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12) !important;
        color: var(--hr-primary-text, #0b3d2e) !important;
    }
    #shiftWiseEmployeesModal .modal-dialog {
        --bs-modal-width: 580px;
        max-width: 580px !important;
        width: calc(100% - 24px);
        margin: 1rem auto;
    }
    #shiftWiseEmployeesModal .modal-content {
        max-height: 76vh;
        border-radius: 14px !important;
    }
    #shiftWiseEmployeesModal .modal-header {
        padding: 12px 16px !important;
    }
    #shiftWiseEmployeesModal .modal-body {
        padding: 12px 16px !important;
    }
    #shiftWiseEmployeesModal .modal-footer {
        padding: 10px 16px !important;
    }
    .shift-modal-group {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
        margin-bottom: 10px;
    }
    .shift-modal-group-head {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 8px 12px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
    }
    .shift-modal-emp-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
        gap: 6px;
        padding: 9px 10px;
    }
    .shift-modal-emp-item {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 5px 8px;
        border: 1px solid #edf2f7;
        border-radius: 8px;
        background: #ffffff;
        text-decoration: none !important;
        transition: border-color 0.15s ease, background 0.15s ease;
    }
    .shift-modal-emp-item:hover {
        border-color: var(--hr-primary, #0b3d2e);
        background: #f0fdf4;
    }
    .shift-modal-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.14);
        color: var(--hr-primary-text, #0b3d2e);
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .shift-filter-pill {
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #1e293b;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 10px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .shift-filter-pill.active,
    .shift-filter-pill:hover {
        background: var(--hr-primary, #0b3d2e);
        border-color: var(--hr-primary, #0b3d2e);
        color: #ffffff;
    }

    /* Staff Today's Hours Top Card */
    .staff-hours-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        border: 1px solid #eef2f6;
        margin-bottom: 16px;
    }
    .staff-hours-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }
    .staff-hours-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .staff-status-pill {
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
        color: var(--hr-primary-text, #0b3d2e);
    }
    .staff-status-pill.is-idle {
        background: #f1f5f9;
        color: #475569;
    }
    .staff-status-pill.is-lunch {
        background: #fef3c7;
        color: #b45309;
    }
    .staff-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }
    .staff-ring-wrap {
        position: relative;
        width: 136px;
        height: 136px;
        margin: 0 auto;
    }
    .staff-ring-svg {
        transform: rotate(-90deg);
        width: 136px;
        height: 136px;
    }
    .staff-ring-bg {
        fill: none;
        stroke: #f1f5f9;
        stroke-width: 10;
    }
    .staff-ring-fg {
        fill: none;
        stroke: var(--hr-primary-text, #e66136);
        stroke-width: 10;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.4s ease;
    }
    .staff-ring-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .staff-ring-sub {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #64748b;
        text-transform: uppercase;
    }
    .staff-ring-time {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .staff-ring-pct {
        font-size: 11px;
        color: #64748b;
    }
    .staff-action-btn {
        width: 100%;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px solid transparent;
    }
    .staff-action-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .staff-btn-checkin {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
    }
    .staff-btn-checkin:not(:disabled):hover {
        opacity: 0.9;
    }
    .staff-btn-checkout {
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e);
        border-color: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.35);
    }
    .staff-btn-checkout:not(:disabled):hover {
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.06);
    }
    .staff-btn-lunch {
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
        color: var(--hr-primary-text, #0b3d2e);
        border-color: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.25);
    }
    .staff-btn-lunch:not(:disabled):hover {
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.2);
    }
    .staff-hours-metrics {
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-align: center;
        padding: 12px 0 10px;
        margin-top: 12px;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }
    .staff-metric-label {
        font-size: 11px;
        color: #64748b;
        display: block;
    }
    .staff-metric-val {
        font-size: 14px;
        font-weight: 700;
    }
    .staff-hours-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        font-size: 11.5px;
        color: #64748b;
    }
    /* Compact override for the 4 main summary cards to match .exec-mini-card */
    .smheghit {
        border-radius: 12px !important;
        border: 1px solid #eef2f6 !important;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03) !important;
    }
    .smheghit .smbox {
        padding: 12px 14px !important;
        display: flex !important;
        flex-direction: column-reverse !important;
        justify-content: space-between !important;
    }
    .smheghit .cart-res {
        font-size: 12px !important;
        font-weight: 600 !important;
        margin-bottom: 0 !important;
        margin-top: 8px !important;
        color: #475569 !important;
    }
    .smheghit .rate-percentage {
        font-size: 20px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        color: #0f172a !important;
    }
    .smheghit .iconsize {
        width: 28px !important;
        height: 28px !important;
        border-radius: 8px !important;
        background-color: #f4f5f7 !important;
        color: var(--hr-primary, #0b3d2e) !important;
    }
    .smheghit .iconsize i {
        font-size: 15px !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/progressbar.js"></script>


<style>
    .capitalize-text {
        text-transform: capitalize;
    }

    .home-tab .tab-content {
        padding: 0 !important;
    }

    .card .card-body {
        padding: 1rem 1rem;
    }

    .dropdown-button-wrapper {
        position: relative;
        display: inline-block;
    }

    .filter-icon-inside {
        position: absolute;
        left: 13px;
        top: 43%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #E66136;
    }

    .dropdown-button-wrapper button {
        padding-left: 36px;
    }

    #departmentChartWrapper canvas {
        max-width: 220px;
        height: auto;
    }

    .legend-value {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }

    .legend-label {
        font-size: 14px;
    }

    .bg-wrks {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
    }

    /* Optional: Ensure chart and legend have spacing on small screens */
    .thismonth {
        justify-content: end;
        display: flex;
    }

    .card .card-title.card-title-dash {
        font-size: 14px !important;
        font-weight: 600 !important;
    }

    #marketingOverview-legend ul li,
    #marketingOverviewPurple-legend ul li,
    #marketingOverviewPurple-dark-legend ul li {
        font-size: 9px;
    }

    .no-data-message {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 14px;
        color: rgb(107, 119, 140);
        font-weight: bold;
        text-align: center;
    }

    .todayleave {
        padding-right: 30px !important;
    }

    #workingFormats {
        width: 150px;
        height: 150px;
        margin: auto;
    }

    .home-tab .dropdown .btn {
        border: none;
        font-weight: bold;
        font-size: 13px;
        line-height: 18px;
        margin-top: -6px;
        margin-bottom: 0px;
        width: 150px;
        padding: 12px 36px;
    }

    .chartjs-bar-wrapper.mt-3 {
        height: 265px;
    }

    @media (min-width: 375px) and (max-width: 667px) {
        /* .doughnutChart{
            max-width: 250px !important;
            max-height: 250px !important;
        } */
    }

    @media (max-width: 767px) {

        #marketingOverview-legend ul li,
        #marketingOverviewPurple-legend ul li,
        #marketingOverviewPurple-dark-legend ul li {


            font-size: 9px !important;
        }

        #marketingOverview-legend ul li span,
        #marketingOverviewPurple-legend ul li span,
        #marketingOverviewPurple-dark-legend ul li span {
            width: 10px !important;
            height: 10px !important;

        }

        #departmentChartWrapper .col-12 {
            margin-bottom: 1rem;
        }

        .thismonth {
            justify-content: unset !important;
            display: block !important;
            margin-top: 0.25rem !important;
            margin-bottom: 0.5rem !important;
        }

        .home-tab .dropdown .btn {
            margin-top: 0 !important;
        }

        .filter-icon-inside {
            position: absolute;
            left: 18px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            pointer-events: none;
            /* Prevent icon from blocking button clicks */
            font-size: 16px !important;
            color: #E66136;
            /* Muted color */
        }

        .butwidth {
            width: 100% !important;
        }

        .thismonthres {
            width: 100% !important;
        }

        .card-title {
            font-size: 0.85rem;
        }

        .rate-percentage {
            font-size: 22px !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            line-height: 1 !important;
            margin-bottom: 0 !important;
        }

        .icon i {
            font-size: 18px !important;
            line-height: 1 !important;
        }

        .smbox {
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            height: 100% !important;
            min-height: auto !important;
            padding: 12px 14px !important;
        }

        .smbox > .d-flex {
            display: flex !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            align-items: center !important;
            width: 100% !important;
        }

        .smheghit {
            height: 100% !important;
            min-height: 90px !important;
        }

        .cart-res {
            margin-bottom: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            line-height: 1.2 !important;
        }

        .grid-margin {
            margin-bottom: 12px !important;
        }

        .iconsize {
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            max-width: 38px !important;
            min-height: 38px !important;
            max-height: 38px !important;
            border-radius: 50% !important;
            flex-shrink: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }        

        .margindes {
            margin-top: -26px !important;
            padding-top: 0px !important;
        }

        .margincon {
            padding-top: 4px !important;
        }

        .piechartsm {
            font-size: 17px !important;

        }

        .font-size-label {
            font-size: 11px !important;
        }

        .sm-grid-margin {
            margin-bottom: 1.5rem !important;
        }

        .sm-bar-chart-size {
            font-size: 13px !important;


        }

        .dataTables_length {
            margin-left: .1rem !important;
            margin-bottom: .5rem !important;
            font-size: 12px !important;
            float: left !important;
        }

        .dataTables_filter {
            font-size: 12px !important;
            /* margin-left: -3rem !important;  */
            float: left !important;
        }

        .col-sm-12.col-md-6 {
            flex: 0 0 25%;
            max-width: 26%;
        }

        .dataTables_filter label:before {
            content: "" !important;
        }

        .btn-res-sm-isze {
            width: 100% !important;
        }


        #order-listing_length label {
            display: flex;
            align-items: center;
        }

        #orders_length label {
            display: flex;
            align-items: center;
        }

        .custom-select {
            height: 26px !important;
            width: 57px !important;
        }

        /* Hide the text inside the label */
        #order-listing_length::first-text,
        #order-listing_length label::before {
            display: none !important;
        }

        #orders_length::first-text,
        #orders_length label::before {
            display: none !important;
        }

        /* Or a simpler and reliable trick */
        #order-listing_length label {
            font-size: 0;
            /* hide text */
        }

        #orders_length label {
            font-size: 0;
            /* hide text */
        }

        #order-listing_length label input {
            font-size: 10px;
            width: 160px !important;
            height: 20px !important;
            /* reset font size for input */
        }

        #orders_length label input {
            font-size: 10px;
            width: 160px !important;
            height: 20px !important;
            /* reset font size for input */
        }

        #order-listing_length label {
            font-size: 0;
            /* hide all text inside the label */
        }

        #orders_length label {
            font-size: 0;
            /* hide all text inside the label */
        }

        #order-listing_length label select {
            font-size: 14px;
            /* restore font size for the dropdown */
        }

        #orders_length label select {
            font-size: 14px;
            /* restore font size for the dropdown */
        }

        div.dataTables_wrapper div.dataTables_filter input {
            margin-left: 0.5em;
            display: inline-block;
            width: 212px !important;
            height: 26px !important
        }

        .home-tab .dropdown .btn {
            font-size: 12px !important;
        }
    }

    @media (min-width: 768px) and (max-width: 1023px) {

        .card.card-rounded.dotChart {
            height: 288px;
        }

        .chartjs-bar-wrapper.mt-3 {
            height: 241px;
        }

        .legend-label {
            font-size: 11px !important;
        }

        .card .card-title.card-title-dash {
            font-style: normal;
            /* font-weight: 800; */
            font-size: 11px !important;
            line-height: 22px;
            color: #1F1F1F;
        }

        a.btn.btn-sm.rounded.border-0 {
            padding: 5.2px !important;
            font-size: 9px;
        }

        img.bday {
            width: 10px !important;
        }

        .tab-content {
            text-align: left !important;
        }

        #marketingOverview-legend ul li,
        #marketingOverviewPurple-legend ul li,
        #marketingOverviewPurple-dark-legend ul li {
            list-style: none;
            color: #737F8B;
            font-size: 11px;
            display: inline-block;
            margin-left: 0.3rem;
        }

        div.dataTables_wrapper div.dataTables_filter input {
            margin-left: 0.5em;
            display: inline-block;
            width: 187px !important;
            height: 26px !important
        }

    }

    /* ==========================================
       Latest Announcements Ã¢â‚¬â€ Premium Design
    ========================================== */
    .ann-section-wrapper {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.06);
        padding: 24px;
        margin-bottom: 24px;
    }
    .ann-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .ann-section-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ann-section-title .ann-icon-wrap {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #E66136, #f59e0b);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ann-section-title .ann-icon-wrap i {
        color: #fff;
        font-size: 1.1rem;
    }
    .ann-view-all {
        color: #E66136;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 6px 14px;
        border: 1.5px solid rgba(230, 97, 54, 0.3);
        border-radius: 20px;
        transition: all 0.2s;
    }
    .ann-view-all:hover {
        background: #E66136;
        color: #fff;
        border-color: #E66136;
    }

    /* Horizontal scroll container */
    .ann-scroll-track {
        display: flex;
        gap: 16px;
        overflow-x: auto;
        padding-bottom: 8px;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }
    .ann-scroll-track::-webkit-scrollbar { height: 5px; }
    .ann-scroll-track::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .ann-scroll-track::-webkit-scrollbar-thumb { background: #E66136; border-radius: 10px; }

    /* Individual announcement card */
    .ann-card {
        flex: 0 0 calc((100% - 28px) / 3); /* Display 3 cards exactly (2 gaps of 14px) */
        border-radius: 12px;
        padding: 14px 16px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.28s ease, box-shadow 0.28s ease;
        border: 1.5px solid transparent;
    }
    .ann-card::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        opacity: 0.15;
        transition: opacity 0.3s;
    }
    .ann-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.10);
    }
    .ann-card:hover::before { opacity: 0.25; }

    /* Color variants */
    .ann-info  { background: linear-gradient(135deg, #e0f2fe, #bae6fd); border-color: #7dd3fc; }
    .ann-info::before  { background: #0ea5e9; }
    .ann-info .ann-card-icon  { color: #0284c7; background: rgba(2,132,199,0.12); }
    .ann-info .ann-card-title { color: #075985; }
    .ann-info .ann-card-meta  { color: #0369a1; }
    .ann-info .ann-card-desc  { color: #0c4a6e; }
    .ann-info .ann-card-badge { background: rgba(2,132,199,0.15); color: #0284c7; }

    .ann-warning { background: linear-gradient(135deg, #fef9c3, #fef08a); border-color: #fde047; }
    .ann-warning::before { background: #eab308; }
    .ann-warning .ann-card-icon  { color: #ca8a04; background: rgba(202,138,4,0.12); }
    .ann-warning .ann-card-title { color: #713f12; }
    .ann-warning .ann-card-meta  { color: #92400e; }
    .ann-warning .ann-card-desc  { color: #78350f; }
    .ann-warning .ann-card-badge { background: rgba(202,138,4,0.15); color: #ca8a04; }

    .ann-success { background: linear-gradient(135deg, #dcfce7, #bbf7d0); border-color: #86efac; }
    .ann-success::before { background: #16a34a; }
    .ann-success .ann-card-icon  { color: #15803d; background: rgba(21,128,61,0.12); }
    .ann-success .ann-card-title { color: #14532d; }
    .ann-success .ann-card-meta  { color: #166534; }
    .ann-success .ann-card-desc  { color: #052e16; }
    .ann-success .ann-card-badge { background: rgba(21,128,61,0.15); color: #15803d; }

    .ann-urgent  { background: linear-gradient(135deg, #ffe4e6, #fecdd3); border-color: #fda4af; }
    .ann-urgent::before  { background: #e11d48; }
    .ann-urgent .ann-card-icon  { color: #be123c; background: rgba(190,18,60,0.12); }
    .ann-urgent .ann-card-title { color: #881337; }
    .ann-urgent .ann-card-meta  { color: #9f1239; }
    .ann-urgent .ann-card-desc  { color: #4c0519; }
    .ann-urgent .ann-card-badge { background: rgba(190,18,60,0.15); color: #be123c; }

    .ann-event  { background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-color: #c4b5fd; }
    .ann-event::before  { background: #7c3aed; }
    .ann-event .ann-card-icon  { color: #6d28d9; background: rgba(109,40,217,0.12); }
    .ann-event .ann-card-title { color: #4c1d95; }
    .ann-event .ann-card-meta  { color: #5b21b6; }
    .ann-event .ann-card-desc  { color: #2e1065; }
    .ann-event .ann-card-badge { background: rgba(109,40,217,0.15); color: #6d28d9; }

    /* Card internals */
    .ann-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .ann-card-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .ann-card-badge {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 2px 7px;
        border-radius: 20px;
        text-transform: uppercase;
    }
    .ann-card-new {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 2px 7px;
        border-radius: 20px;
        background: #ef4444;
        color: #fff;
        animation: pulse-new 1.5s ease-in-out infinite;
    }
    @keyframes pulse-new {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.55; }
    }
    .ann-card-title {
        font-size: 0.83rem;
        font-weight: 700;
        line-height: 1.35;
        margin-bottom: 5px;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .ann-card-meta {
        font-size: 0.7rem;
        opacity: 0.75;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 8px;
    }
    .ann-card-desc {
        font-size: 0.76rem;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        opacity: 0.82;
        white-space: pre-line;
        word-break: break-word;
    }
    .ann-card-footer {
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px solid rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.72rem;
        font-weight: 600;
    }
    .ann-card-footer-read {
        display: flex;
        align-items: center;
        gap: 4px;
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    .ann-card:hover .ann-card-footer-read { opacity: 1; }

    /* - Marquee ticker - */
    .ann-marquee-outer {
        overflow: hidden;          /* clip cards outside viewport */
        position: relative;
        width: 100%;
    }
    /* Subtle fade on right edge */
    .ann-marquee-outer::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 100%;
        background: linear-gradient(to left, #fff 30%, transparent);
        pointer-events: none;
        z-index: 3;
    }

    /* - Announcement Cards Row - */
    .ann-marquee-outer {
        position: relative;
        width: 100%;
    }
    /* Fade right edge when scrollable */
    .ann-marquee-outer::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 100%;
        background: linear-gradient(to left, #fff 30%, transparent);
        pointer-events: none;
        z-index: 3;
    }
    /* Scrollable flex row - width:100% so overflow clips clones naturally */
    .ann-marquee-track {
        display: flex;
        gap: 14px;
        overflow-x: scroll;
        width: 100%;
        scroll-behavior: auto;   /* MUST be auto Ã¢â‚¬â€ smooth interferes with JS */
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .ann-marquee-track::-webkit-scrollbar { display: none; }

    @media (max-width: 991px) {
        .ann-card { flex: 0 0 calc((100% - 14px) / 2); } /* 2 cards on tablet */
    }
    @media (max-width: 575px) {
        .ann-card { flex: 0 0 100%; } /* 1 card on mobile */
    }
</style>

<div class="row">

    <div class="col-sm-12">

        <div class="home-tab">

            <!-- <div class="d-sm-flex align-items-center justify-content-between border-bottom">

            </div> -->

            <!-- Dropdown Filter for This Week / This Month -->
            <?php /*
            <div class="thismonth mb-3">

                <div class="dropdown dropdown-button-wrapper btn-res-sm-isze">
                    <!-- Icon positioned absolutely inside the button -->
                    <i class="mdi mdi-filter-variant mdi-24px filter-icon-inside"></i>

                    <button class="btn border dropdown-toggle text-muted butwidth px-0 mx-0 ps-5 ps-lg-3"
                        type="button"
                        id="filterDropdownBtn"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="background-color: white;">
                        <span>This Month</span>
                    </button>

                    <ul class="dropdown-menu thismonthres" aria-labelledby="filterDropdownBtn">
                        <li><a class="dropdown-item" href="#" onclick="selectFilter('This Week', 'week')">This Week</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectFilter('This Month', 'month')">This Month</a></li>
                        <li><a class="dropdown-item" href="#" onclick="selectFilter('This Year', 'year')">This Year</a></li>
                    </ul>
                </div>

            </div>
            */ ?>

        </div>

    </div>

</div>



<div class="row">

    <div class="col-sm-12">

        <div class="home-tab">

            <div class="tab-content tab-content-basic">

                <!-- Latest Announcements Ã¢â‚¬â€ Premium Section -->
                <?php if (!empty($activeAnnouncements)): ?>
                <div class="ann-section-wrapper">
                    <div class="ann-section-header">
                        <h3 class="ann-section-title">
                            <span class="ann-icon-wrap">
                                <i class="mdi mdi-bullhorn-variant"></i>
                            </span>
                            Latest Announcements
                            <span class="badge ms-2" style="background: rgba(230,97,54,0.12); color: #E66136; font-size: 11px; font-weight: 700; border-radius: 20px;">
                                <?= count($activeAnnouncements) ?>
                            </span>
                        </h3>
                        <a href="/announcements" class="ann-view-all">
                            View All <i class="mdi mdi-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Infinite CSS marquee ticker -->
                    <div class="ann-marquee-outer">
                        <div class="ann-marquee-track" id="announcementContainer">
                            <?php foreach ($activeAnnouncements as $ann): ?>
                                <?php
                                    $t = strtolower($ann['type'] ?? 'info');
                                    if ($t === 'warning')     { $cls = 'ann-warning'; $ico = 'mdi-alert-circle-outline';  $label = 'Warning'; }
                                    elseif ($t === 'success') { $cls = 'ann-success'; $ico = 'mdi-check-circle-outline';  $label = 'Success'; }
                                    elseif ($t === 'urgent')  { $cls = 'ann-urgent';  $ico = 'mdi-alert-octagon-outline'; $label = 'Urgent'; }
                                    elseif ($t === 'event')   { $cls = 'ann-event';   $ico = 'mdi-calendar-star-outline'; $label = 'Event'; }
                                    else                      { $cls = 'ann-info';    $ico = 'mdi-information-outline';   $label = 'Info'; }
                                    $isNew = !in_array($ann['id'], $readIds ?? []);
                                ?>
                                <div class="ann-card <?= $cls ?>" onclick="showAnnouncement(<?= esc(json_encode($ann)) ?>)">
                                    <div class="ann-card-top">
                                        <div class="ann-card-icon"><i class="mdi <?= $ico ?> fs-20"></i></div>
                                        <div class="d-flex flex-column align-items-end gap-1">
                                            <span class="ann-card-badge"><?= $label ?></span>
                                            <?php if ($isNew): ?><span class="ann-card-new">NEW</span><?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ann-card-title"><?= esc($ann['title']) ?></div>
                                    <div class="ann-card-meta">
                                        <i class="mdi mdi-calendar-clock-outline"></i>
                                        <?= date('d M Y', strtotime($ann['start_date'])) ?> &mdash; <?= date('d M Y', strtotime($ann['end_date'])) ?>
                                    </div>
                                    <p class="ann-card-desc"><?= esc(strip_tags($ann['description'])) ?></p>
                                    <div class="ann-card-footer">
                                        <span class="ann-card-footer-read"><i class="mdi mdi-eye-outline"></i> Click to read</span>
                                        <i class="mdi mdi-arrow-right"></i>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (in_array($role, ['employee', 'hr', 'global_hr', 'branch_admin', 'department_manager'])) : ?>
                <?php
                    $isCheckedIn = !empty($todayHoursData['is_checked_in']);
                    $isOnLunch   = !empty($todayHoursData['is_on_lunch']);
                    $workedStr   = $todayHoursData['hours_worked'] ?? '00:00:00';
                    $remainStr   = $todayHoursData['remaining_hours'] ?? ($todayHoursData['standard_hours'] ?? '08:30:00');
                    $stdStr      = $todayHoursData['standard_hours'] ?? '08:30:00';
                    $lunchStr    = !empty($todayHoursData['lunch_duration']) ? $todayHoursData['lunch_duration'] : '00:00:00';
                    $workedSec   = (int)($todayHoursData['hours_worked_seconds'] ?? 0);
                    $stdSec      = (int)($todayHoursData['standard_hours_seconds'] ?? 30600);
                    $pctDay      = $stdSec > 0 ? min(100, round(($workedSec / $stdSec) * 100)) : 0;
                    $circumference = 364.42;
                    $dashOffset  = $circumference - ($circumference * $pctDay / 100);
                    $checkInAt   = !empty($todayHoursData['check_in_time']) ? date('h:i A', strtotime($todayHoursData['check_in_time'])) : 'Not checked in';
                ?>
                <div class="staff-hours-card d-block d-md-none">
                    <div class="staff-hours-header">
                        <h5 class="staff-hours-title">Today's Hours</h5>
                        <?php if ($isOnLunch) : ?>
                            <span class="staff-status-pill is-lunch"><span class="staff-status-dot"></span> On Lunch Break</span>
                        <?php elseif ($isCheckedIn) : ?>
                            <span class="staff-status-pill"><span class="staff-status-dot"></span> Currently Working</span>
                        <?php else : ?>
                            <span class="staff-status-pill is-idle"><span class="staff-status-dot"></span> Not Checked In</span>
                        <?php endif; ?>
                    </div>
                    <div class="row align-items-center g-2">
                        <div class="col-5 text-center">
                            <div class="staff-ring-wrap">
                                <svg class="staff-ring-svg" viewBox="0 0 136 136">
                                    <circle class="staff-ring-bg" cx="68" cy="68" r="58"></circle>
                                    <circle class="staff-ring-fg" id="staff-ring-fg" cx="68" cy="68" r="58"
                                        stroke-dasharray="<?= $circumference ?>"
                                        stroke-dashoffset="<?= $dashOffset ?>"></circle>
                                </svg>
                                <div class="staff-ring-center">
                                    <span class="staff-ring-sub">WORKED</span>
                                    <span class="staff-ring-time" id="staff-worked-time"><?= esc($workedStr) ?></span>
                                    <span class="staff-ring-pct" id="staff-worked-pct"><?= $pctDay ?>% of day</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-7">
                            <div class="d-flex flex-column gap-2">
                                <button type="button" class="staff-action-btn staff-btn-checkin" id="staff-btn-checkin"
                                    <?= $isCheckedIn ? 'disabled' : '' ?>
                                    onclick="var b=document.getElementById('check-in-btn'); if(b) b.click();">
                                    <i class="mdi mdi-login"></i> Check In
                                </button>
                                <button type="button" class="staff-action-btn staff-btn-checkout" id="staff-btn-checkout"
                                    <?= !$isCheckedIn ? 'disabled' : '' ?>
                                    onclick="var b=document.getElementById('check-out-btn'); if(b) b.click();">
                                    <i class="mdi mdi-logout"></i> Check Out
                                </button>
                                <button type="button" class="staff-action-btn staff-btn-lunch" id="staff-btn-lunch"
                                    <?= !$isCheckedIn ? 'disabled' : '' ?>
                                    onclick="var b=document.getElementById('lunch-btn'); if(b) b.click();">
                                    <i class="mdi mdi-silverware-fork-knife"></i> <?= $isOnLunch ? 'End Lunch Break' : 'Lunch Break' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="staff-hours-metrics">
                        <div>
                            <span class="staff-metric-label">Remaining</span>
                            <span class="staff-metric-val text-danger" id="staff-remaining-time"><?= esc($remainStr) ?></span>
                        </div>
                        <div>
                            <span class="staff-metric-label">Lunch</span>
                            <span class="staff-metric-val" style="color:#b45309;" id="staff-lunch-time"><?= esc($lunchStr) ?></span>
                        </div>
                        <div>
                            <span class="staff-metric-label">Standard</span>
                            <span class="staff-metric-val text-dark"><?= esc($stdStr) ?></span>
                        </div>
                    </div>
                    <div class="staff-hours-footer">
                        <span>Checked in at <?= esc($checkInAt) ?></span>
                        <span class="d-inline-flex align-items-center gap-1" style="color:#0284c7;font-weight:600;">
                            <span style="width:7px;height:7px;border-radius:50%;background:#0284c7;display:inline-block;"></span> Live updates
                        </span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Executive Overview & Work Operations Header + Filter Tabs -->
                <div class="exec-header-card d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h4 class="mb-0 fw-bold" style="font-size:18px;color:#1e293b;">Main Overview</h4>
                            <span class="exec-live-badge"><span class="exec-live-dot"></span> Live System</span>
                        </div>
                        <div class="text-muted mt-1" style="font-size:12px;">
                            <i class="mdi mdi-calendar-blank-outline me-1"></i>
                            <span id="exec-month-label"><?= esc(date('F Y')) ?></span> &bull; Branch &amp; Dept Overview
                        </div>
                    </div>
                    <div class="exec-tabs-bar" role="tablist">
                        <button type="button" class="exec-tab-btn active" data-exec-tab="main-overview">Main Overview</button>
                        <?php
                            $execRole = strtolower((string) ($role ?? session()->get('role') ?? ''));
                            $execPermUser = ['id' => (int)(session()->get('user_id') ?? session()->get('id') ?? 0), 'role' => $execRole];
                        ?>
                        <?php if (in_array($execRole, ['admin', 'global_hr', 'hr', 'branch_admin'], true) && (in_array($execRole, ['admin', 'global_hr'], true) || can_view_salary()) && \App\Services\PermissionService::can($execPermUser, 'payroll', 'view')): ?>
                        <button type="button" class="exec-tab-btn" onclick="window.location.href='/financial-dashboard'">Financial Dashboard</button>
                        <?php endif; ?>
                        <?php if (\App\Services\PermissionService::can($execPermUser, 'attendance', 'view')): ?>
                        <button type="button" class="exec-tab-btn" onclick="window.location.href='/attendance-dashboard'">Attendance Dashboard</button>
                        <?php endif; ?>
                        <?php if (\App\Services\PermissionService::can($execPermUser, 'employees', 'view')): ?>
                        <button type="button" class="exec-tab-btn" onclick="window.location.href='/employee-dashboard'">Employee Dashboard</button>
                        <?php endif; ?>
                        <?php
                            if (!function_exists('b2b_has_any_access') && is_file(APPPATH . 'Helpers/b2b_permission_helper.php')) {
                                helper('b2b_permission');
                            }
                            $execRole = strtolower((string) ($role ?? session()->get('role') ?? ''));
                            if ((in_array($execRole, ['admin', 'global_hr'], true) || (function_exists('b2b_has_any_access') && b2b_has_any_access())) && \App\Services\PermissionService::can($execPermUser, 'b2b_employees', 'view')):
                        ?>
                        <button type="button" class="exec-tab-btn" onclick="window.location.href='<?= base_url('/b2b/dashboard') ?>'">B2B Employee Dashboard</button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Real-Time Attendance & Operations Queue (Visible on Main Overview & Attendance) -->
                <div id="exec-queue-section" class="mb-3">
                    <!-- <div class="exec-queue-header">
                        <h6 class="exec-queue-title">REAL-TIME ATTENDANCE &amp; OPERATIONS QUEUE</h6>
                        <span class="exec-queue-refresh" id="exec-last-refresh">Auto-refreshed just now</span>
                    </div> -->
                    <div class="row g-2">
                        <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) : ?>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>empview'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-account-group"></i></div>
                                        <span class="exec-mini-count" id="exec-all-employees">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Total</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">All Employees</span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#dcfce7;color:#16a34a;"><i class="mdi mdi-account-check-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-present" style="color:#16a34a;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#dcfce7;color:#15803d;">Active</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Present</span>
                                    <span class="exec-mini-pct" id="exec-present-pct" style="background:#dcfce7;color:#15803d;">0.0%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>late-attendance'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#ffedd5;color:#ea580c;"><i class="mdi mdi-clock-alert-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-late-in" style="color:#ea580c;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#ffedd5;color:#c2410c;">Today</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Late In</span>
                                    <span class="exec-mini-pct" id="exec-late-in-pct" style="background:#ffedd5;color:#c2410c;">0.0%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#dbeafe;color:#2563eb;"><i class="mdi mdi-account-off-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-absent" style="color:#2563eb;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#dbeafe;color:#1d4ed8;">Today</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Absent</span>
                                    <span class="exec-mini-pct" id="exec-absent-pct" style="background:#dbeafe;color:#1d4ed8;">0.0%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>taskview'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-format-list-checks"></i></div>
                                        <span class="exec-mini-count" id="exec-all-tasks">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Total</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">All Tasks</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#fee2e2;color:#dc2626;"><i class="mdi mdi-calendar-remove-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-week-off" style="color:#dc2626;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#f1f5f9;color:#64748b;">Scheduled</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Week Off</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>holidays'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#ccfbf1;color:#0d9488;"><i class="mdi mdi-star-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-holiday" style="color:#0d9488;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#f1f5f9;color:#64748b;">Scheduled</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Holiday</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#ffedd5;color:#ea580c;"><i class="mdi mdi-alert-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-full-day-leave" style="color:#ea580c;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#ffedd5;color:#c2410c;">Today</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Full Day Leave</span>
                                    <span class="exec-mini-pct" id="exec-full-day-leave-pct" style="background:#dbeafe;color:#1d4ed8;">0.0%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon" style="background:#f3e8ff;color:#9333ea;"><i class="mdi mdi-email-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-leave-requests" style="color:#9333ea;">0</span>
                                    </div>
                                    <span class="exec-mini-pill" style="background:#f3e8ff;color:#7e22ce;">Review</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">All Leave Requests</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>missing-punch-out'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-bell-alert-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-missing-punch">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Recent</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Missing Punch Out</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>expenses'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-receipt-text-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-pending-expenses">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Dec</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Expenses</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-map-marker-off-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-out-of-range">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Dec</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Out of Range</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>shift-change'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-swap-horizontal"></i></div>
                                        <span class="exec-mini-count" id="exec-shift-change">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Review</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Shift Change</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-clock-fast"></i></div>
                                        <span class="exec-mini-count" id="exec-short-leave">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Review</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Short Leave</span>
                                </div>
                            </div>
                        </div>
                        <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) : ?>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-calendar-edit"></i></div>
                                        <span class="exec-mini-count" id="exec-attendance-mod">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Dec</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Attendance Modification</span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>payroll'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-currency-usd"></i></div>
                                        <span class="exec-mini-count" id="exec-advance-salary">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Dec</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Advance Salary</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>expenses'">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-credit-card-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-advance-expenses">0</span>
                                    </div>
                                    <span class="exec-mini-pill">Dec</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Advance Expenses</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="exec-mini-card" id="exec-shift-wise-card" onclick="window.openShiftWiseEmployeesModal && window.openShiftWiseEmployeesModal()" role="button" tabindex="0" title="Click to view shift-wise employee names">
                                <div class="exec-mini-top">
                                    <div class="exec-mini-left">
                                        <div class="exec-mini-icon"><i class="mdi mdi-account-clock-outline"></i></div>
                                        <span class="exec-mini-count" id="exec-shift-assigned">0</span>
                                    </div>
                                    <span class="exec-mini-pill" id="exec-shift-count-pill">0 Shifts</span>
                                </div>
                                <div class="exec-mini-bottom">
                                    <span class="exec-mini-label">Shift Wise Staff</span>
                                    <span class="exec-mini-pct">View</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab-specific Dashboard Panels (Finance, Employee Dashboard, Task Center) -->
                <div id="exec-tab-finance" class="exec-sub-panel mb-3" style="display:none;">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">Finance &amp; Payroll Overview</h5>
                            <a href="/expenses" class="btn btn-sm btn-outline-primary rounded-pill">Manage Expenses</a>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>expenses'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon" style="background:#ffedd5;color:#ea580c;"><i class="mdi mdi-receipt-text-outline"></i></div>
                                            <span class="exec-mini-count" id="exec-fin-expenses" style="color:#ea580c;">0</span>
                                        </div>
                                        <span class="exec-mini-pill" style="background:#ffedd5;color:#c2410c;">Pending</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Pending Expenses</span></div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>payroll'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon" style="background:#dcfce7;color:#16a34a;"><i class="mdi mdi-cash-multiple"></i></div>
                                            <span class="exec-mini-count" id="exec-fin-employees" style="color:#16a34a;">0</span>
                                        </div>
                                        <span class="exec-mini-pill" style="background:#dcfce7;color:#15803d;">Payroll</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Active Payroll Staff</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="exec-tab-employee" class="exec-sub-panel mb-3" style="display:none;">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">Employee Dashboard</h5>
                            <a href="/empview" class="btn btn-sm btn-outline-primary rounded-pill">View All Employees</a>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>empview'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon" style="background:#dbeafe;color:#2563eb;"><i class="mdi mdi-account-group-outline"></i></div>
                                            <span class="exec-mini-count" id="exec-emp-total" style="color:#2563eb;">0</span>
                                        </div>
                                        <span class="exec-mini-pill" style="background:#dbeafe;color:#1d4ed8;">Total</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">All Employees</span></div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon" style="background:#f3e8ff;color:#9333ea;"><i class="mdi mdi-calendar-check-outline"></i></div>
                                            <span class="exec-mini-count" id="exec-emp-leaves" style="color:#9333ea;">0</span>
                                        </div>
                                        <span class="exec-mini-pill" style="background:#f3e8ff;color:#7e22ce;">Requests</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Pending Leaves</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="exec-tab-tasks" class="exec-sub-panel mb-3" style="display:none;">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">Task Center</h5>
                            <a href="/taskview" class="btn btn-sm btn-outline-primary rounded-pill">Open Task Board</a>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>taskview'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon" style="background:#dbeafe;color:#2563eb;"><i class="mdi mdi-format-list-checks"></i></div>
                                            <span class="exec-mini-count" id="exec-task-total" style="color:#2563eb;">0</span>
                                        </div>
                                        <span class="exec-mini-pill" style="background:#dbeafe;color:#1d4ed8;">All</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Total Tasks</span></div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>taskview'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon" style="background:#ffedd5;color:#ea580c;"><i class="mdi mdi-progress-clock"></i></div>
                                            <span class="exec-mini-count" id="exec-task-pending" style="color:#ea580c;">0</span>
                                        </div>
                                        <span class="exec-mini-pill" style="background:#ffedd5;color:#c2410c;">Active</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Pending Tasks</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="exec-tab-sales" class="exec-sub-panel mb-3" style="display:none;">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">Sales Overview</h5>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon"><i class="mdi mdi-chart-line"></i></div>
                                            <span class="exec-mini-count">0</span>
                                        </div>
                                        <span class="exec-mini-pill">Active</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Sales Leads</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="exec-tab-tracking" class="exec-sub-panel mb-3" style="display:none;">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">Tracking &amp; Visit</h5>
                            <a href="/view-calendar" class="btn btn-sm btn-outline-primary rounded-pill">View Attendance</a>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon"><i class="mdi mdi-map-marker-radius-outline"></i></div>
                                            <span class="exec-mini-count" id="exec-track-out">0</span>
                                        </div>
                                        <span class="exec-mini-pill">Today</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Out of Range</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="exec-tab-site" class="exec-sub-panel mb-3" style="display:none;">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 fw-bold">Site Operations</h5>
                            <a href="/branches" class="btn btn-sm btn-outline-primary rounded-pill">View Branches</a>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="exec-mini-card" onclick="window.location.href='<?= base_url() ?>branches'">
                                    <div class="exec-mini-top">
                                        <div class="exec-mini-left">
                                            <div class="exec-mini-icon"><i class="mdi mdi-office-building-outline"></i></div>
                                            <span class="exec-mini-count" id="exec-site-present">0</span>
                                        </div>
                                        <span class="exec-mini-pill">Active</span>
                                    </div>
                                    <div class="exec-mini-bottom"><span class="exec-mini-label">Present Today</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">

                    <!-- <div id="weekSection" style="display: none;">

                        <div class="row">

                            <div class="col-sm-12">

                                <div class="statistics-details mb-0">

                                    <div class="row g-3">

                                        <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) : ?>



                                            <div class="col-6 col-sm-4 col-md-3 col-lg-2 grid-margin smtopmring">
                                                <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>empview'">
                                                    <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                        <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Employees</p>

                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h4 class="rate-percentage fw-bold mb-0" id="this-week-employees" style="font-size: 26px;">0</h4>
                                                            <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                                style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                                <i class="mdi mdi-account-group mdi-24px"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        <?php endif; ?>



                                        <?php
                                        $columnClass = ($role == 'employee') ? 'col-6 col-md-4' : 'col-6 col-sm-4 col-md-3 col-lg-2';
                                        ?>
                                        <?php
                                        $columnClassNew = ($role == 'employee') ? 'col-12 col-md-4' : 'col-6 col-sm-4 col-md-3 col-lg-2';
                                        ?>

                                        <div class="<?= $columnClass ?> grid-margin smtopmring">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Leaves</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-week-leaves" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-calendar-check mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="<?= $columnClass ?> grid-margin smmargin">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Attendance</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-week-attendance" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-account-check mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="<?= $columnClassNew ?> grid-margin smmargin">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>taskview'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Tasks</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-week-task" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-format-list-checks mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div> -->

                    

                    <!-- <div id="monthSection" style="display: none;">


                        <div class="row">

                            <div class="col-sm-12">

                                <div class="statistics-details mb-0">

                                    <div class="row g-3">

                                        <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) : ?>



                                            <div class="col-6 col-sm-4 col-md-3 col-lg-2 grid-margin smtopmring">
                                                <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>empview'">
                                                    <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                        <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Employees</p>

                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h4 class="rate-percentage fw-bold mb-0" id="this-month-employees" style="font-size: 26px;">0</h4>
                                                            <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                                style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                                <i class="mdi mdi-account-group mdi-24px"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        <?php endif; ?>



                                        <?php
                                        $columnClass = ($role == 'employee') ? 'col-6 col-md-4' : 'col-6 col-sm-4 col-md-3 col-lg-2';
                                        ?>
                                        <?php
                                        $columnClassNew = ($role == 'employee') ? 'col-12 col-md-4' : 'col-6 col-sm-4 col-md-3 col-lg-2';
                                        ?>

                                        <div class="<?= $columnClass ?> grid-margin smtopmring">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Leaves</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-month-leaves" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-calendar-check mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="<?= $columnClass ?> grid-margin smmargin">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Attendance</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-month-attendance" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-account-check mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="<?= $columnClassNew ?> grid-margin smmargin">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>taskview'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Tasks</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-month-task" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-format-list-checks mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div> -->

                    <!-- <div id="yearSection" style="display: none;">



                        <div class="row">

                            <div class="col-sm-12">

                                <div class="statistics-details mb-0">

                                    <div class="row g-3">

                                        <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) : ?>



                                            <div class="col-6 col-sm-4 col-md-3 col-lg-2 grid-margin smtopmring">
                                                <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>empview'">
                                                    <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                        <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Employees</p>

                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h4 class="rate-percentage fw-bold mb-0" id="this-year-employees" style="font-size: 26px;">0</h4>
                                                            <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                                style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                                <i class="mdi mdi-account-group mdi-24px"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        <?php endif; ?>



                                        <?php
                                        $columnClass = ($role == 'employee') ? 'col-6 col-md-4' : 'col-6 col-sm-4 col-md-3 col-lg-2';
                                        ?>
                                        <?php
                                        $columnClassNew = ($role == 'employee') ? 'col-12 col-md-4' : 'col-6 col-sm-4 col-md-3 col-lg-2';
                                        ?>


                                        <div class="<?= $columnClass ?> grid-margin smtopmring">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>leaveview'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Leaves</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-year-leaves" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-calendar-check mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="<?= $columnClass ?> grid-margin smmargin">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>view-calendar'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Attendance</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-year-attendance" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-account-check mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="<?= $columnClassNew ?> grid-margin smmargin">

                                            <div class="card shadow-sm border-0 rounded-4 h-100 bg-white smheghit" style="cursor: pointer;" onclick="window.location.href='<?= base_url() ?>taskview'">
                                                <div class="card-body d-flex flex-column justify-content-between h-100 smbox">
                                                    <p class="card-title card-title-dash fw-medium mb-3 text-start cart-res" style="font-size: 16px;">All Tasks</p>

                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h4 class="rate-percentage fw-bold mb-0" id="this-year-task" style="font-size: 26px;">0</h4>
                                                        <div class="icon rounded-circle d-flex align-items-center justify-content-center iconsize"
                                                            style="width: 48px; height: 48px; background-color: #f4f5f7; color: #E66136;">
                                                            <i class="mdi mdi-format-list-checks mdi-24px"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div> -->

                    <div class="row">



                        <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) : ?>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">

                                <div class="card card-rounded todaybday">

                                    <div class="card-body">


                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Today's Present (<span id="attendanceCount">0</span>)</h4>
                                            <a href="\view-calendar" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>

                                        <div id="todayAttendanceList" class="mt-3" style="max-height: 250px; overflow-y: auto;">

                                            <div class="d-flex align-items-center justify-content-center text-center p-4">

                                                <h5 class="text-muted txtclr">Loading...</h5>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">

                                <div class="card card-rounded todaybday">

                                    <div class="card-body">


                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Today's Absent Or Leave (<span id="leaveCount">0</span>)</h4>
                                            <a href="\leaveview" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>

                                        <div id="todayLeaveList" class="mt-3" style="max-height: 250px; overflow-y: auto;">

                                            <div class="d-flex align-items-center justify-content-center text-center p-4">

                                                <h5 class="text-muted txtclr">Loading...</h5>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">

                                <div class="card card-rounded todaybday">

                                    <div class="card-body">


                                        <div class="d-flex justify-content-between align-items-start">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size"> This Week Birthday  (<span id="birthdayCount">0</span>)
                                                <img src="<?= base_url(env('ImagePath') . '/assets/images/dashboard/cakes.png') ?>" class="bday" alt="Birthday cake">
                                            </h4>
                                            <a href="\empview" class="btn btn-sm rounded border-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>

                                        <div id="birthdayList" class="mt-3" style="max-height: 250px; overflow-y: auto;">

                                            <div class="d-flex align-items-center justify-content-center text-center p-4">

                                                <h5 class="text-muted txtclr">Loading...</h5>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded todaybday">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Latest Complaints & Feedback</h4>
                                            <a href="/complaints/admin" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="latestComplaintsListAdmin" class="mt-3" style="max-height: 270px; overflow-y: auto;">
                                            <?php if (!empty($complaintsData)) : ?>
                                                <?php foreach ($complaintsData as $complaint) : ?>
                                                    <?php 
                                                        $profileImg = getUserProfileImage($complaint['profile_image'] ?? null);
                                                        $statusLower = strtolower($complaint['status'] ?? 'pending');
                                                        $statusClass = $statusLower === 'resolved' ? 'bg-success text-white' : ($statusLower === 'pending' ? 'bg-warning text-dark' : 'bg-secondary text-white');
                                                        $typeLower = strtolower($complaint['type'] ?? 'complaint');
                                                    ?>
                                                    <div class="d-flex align-items-start gap-2 py-2 border-bottom">
                                                        <img src="<?= $profileImg ?>" alt="Profile" onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                                        <div style="flex: 1; min-width: 0;">
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <div class="fw-semibold text-dark text-truncate" style="font-size: 13px; text-transform: capitalize;" title="<?= esc($complaint['subject']) ?>">
                                                                    <?= esc($complaint['subject']) ?>
                                                                </div>
                                                                <small class="text-muted text-nowrap ms-2" style="font-size: 11px;">
                                                                    <?= !empty($complaint['created_at']) ? date('n/j/Y', strtotime($complaint['created_at'])) : date('n/j/Y') ?>
                                                                </small>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <?php if ($typeLower === 'complaint') : ?>
                                                                    <span class="badge bg-danger text-white" style="font-size: 9px; padding: 2px 6px;">COMPLAINT</span>
                                                                <?php else : ?>
                                                                    <span class="badge bg-info text-white" style="font-size: 9px; padding: 2px 6px;">FEEDBACK</span>
                                                                <?php endif; ?>
                                                                <span class="badge <?= $statusClass ?>" style="font-size: 9px; padding: 2px 6px;"><?= strtoupper($complaint['status']) ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                    <h6 class="text-muted mb-0" style="font-size: 13px;">No complaints and feedback found</h6>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded todaybday">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Tasks and Projects</h4>
                                            <a href="/taskview" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="tasksAndProjects" class="mt-3" style="max-height: 250px; overflow-y: auto;">
                                            <?php if (!empty($tasksData)) : ?>
                                                <?php foreach ($tasksData as $task) : ?>
                                                    <div class="border rounded p-3 mb-2 attendance-item d-flex align-items-center">
                                                        <img src="<?= getUserProfileImage($task['profile_image'] ?? null) ?>" alt="Profile" onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
                                                        <div>
                                                            <div class="fw-bold" style="text-transform: capitalize; text-align: left;"><?= $task['task_title'] ?></div>
                                                            <div class="small text-muted mb-1">
                                                                Assigned to: <?= $task['username'] ?> | Due: <?= date('d M Y', strtotime($task['due_date'])) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                    <h5 class="text-muted txtclr">No tasks and projects found</h5>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded todaybday">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Recruitment & Hiring</h4>
                                            <a href="/jobview" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="recruitmentAndHiring" class="mt-3" style="max-height: 250px; overflow-y: auto;">
                                            <?php if (!empty($jobsData)) : ?>
                                                <?php foreach ($jobsData as $job) : ?>
                                                    <div class="border rounded p-3 mb-2 attendance-item">
                                                        <div class="fw-bold" style="text-transform: capitalize; text-align: left;"><?= $job['job_title'] ?></div>
                                                        <div class="d-flex flex-column mt-1">
                                                            <div class="small text-muted mb-1">
                                                                Type: <?= $job['job_type'] ?> | Status: <span class="badge <?= $job['status'] == 'Open' ? 'bg-success' : 'bg-secondary' ?>"><?= $job['status'] ?></span>
                                                            </div>
                                                            <div class="small text-muted">
                                                                Posted: <?= date('d M Y', strtotime($job['post_date'])) ?>
                                                                <?= !empty($job['close_date']) ? ' | Close Date: ' . date('d M Y', strtotime($job['close_date'])) : '' ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                    <h5 class="text-muted txtclr">No recruitment & hiring data found</h5>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded todaybday">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Upcoming Trainings</h4>
                                            <a href="/trainingview" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="upcomingTrainings" class="mt-3" style="max-height: 250px; overflow-y: auto;">
                                            <?php if (!empty($upcomingTrainings)) : ?>
                                                <?php foreach ($upcomingTrainings as $training) : ?>
                                                    <div class="border rounded p-3 mb-2 attendance-item d-flex align-items-center">
                                                        <img src="<?= getUserProfileImage($training['profile_image'] ?? null) ?>" alt="Profile" onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
                                                        <div>
                                                            <div class="fw-bold" style="text-transform: capitalize; text-align: left;"><?= $training['training_title'] ?> - <?= $training['username'] ?></div>
                                                            <div class="small text-muted mb-1">
                                                                <?= date('d M Y', strtotime($training['start_date'])) ?> to <?= date('d M Y', strtotime($training['end_date'])) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                    <h5 class="text-muted txtclr">No upcoming trainings found</h5>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded todaybday">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Employee of the Month</h4>
                                            <a href="/all-empof-month" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="employeeOfTheMonth" class="mt-3" style="max-height: 250px; overflow-y: auto;">
                                            <?php if (!empty($employeeOfTheMonthData)) : ?>
                                                <?php foreach ($employeeOfTheMonthData as $eom) : ?>
                                                    <div class="border rounded p-3 mb-2 attendance-item d-flex align-items-center">
                                                        <img src="<?= getUserProfileImage($eom['profile_image'] ?? null) ?>" alt="Profile" onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
                                                        <div>
                                                            <div class="fw-bold" style="text-transform: capitalize; text-align: left;"><?= $eom['user_name'] ?></div>
                                                            <div class="small text-muted mb-1"><?= $eom['month_year'] ?></div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                    <h5 class="text-muted txtclr">No data found</h5>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded todaybday">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size mb-0">Performance Overview</h4>
                                            <a href="/performanceview" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="performanceOverview" class="mt-3" style="max-height: 250px; overflow-y: auto;">
                                            <?php if (!empty($performanceOverviewData)) : ?>
                                                <?php foreach ($performanceOverviewData as $perf) : ?>
                                                    <div class="border rounded p-3 mb-2 attendance-item d-flex align-items-center">
                                                        <img src="<?= getUserProfileImage($perf['profile_image'] ?? null) ?>" alt="Profile" onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
                                                        <div>
                                                            <div class="fw-bold" style="text-transform: capitalize; text-align: left;"><?= $perf['username'] ?></div>
                                                            <div class="small text-muted mb-1">
                                                                Rating: <span class="badge bg-success"><?= $perf['rating'] ?></span>
                                                                | <?= date('d M Y', strtotime($perf['review_date'])) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                    <h5 class="text-muted txtclr">No performance data found</h5>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endif; ?>


                        <?php if ($role == 'admin1' || $role == 'hr1') : ?>

                            <div class="col-lg-12 col-sm-12  col-xl-12 d-flex flex-column grid-margin sm-grid-margin stretch-card">

                                <div class="card card-rounded dotChart">

                                    <div class="card-body">

                                        <!-- <h4 class="card-title card-title-dash">Employees by Department</h4> -->
                                        <div class="d-flex justify-content-between align-items-start">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size">Employees by Department</h4>
                                            <a href="\empview" class="btn btn-sm rounded border-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div class="pt-3">

                                            <div id="departmentChartWrapper">

                                                <div class="text-center p-5" id="loading-department">

                                                    <h5 class="text-muted txtclr">Loading department data...</h5>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endif; ?>

                        <?php if ($role == 'employee') : ?>

                            <div class="col-xl-4 col-lg-6 col-sm-6 d-none d-md-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded shadow-sm">
                                    <div class="card-body">

                                        <!-- Header -->
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h4 class="card-title card-title-dash mb-0">Today's Check-in / Check-out</h4>
                                            <a href="/attendence"
                                                class="btn btn-sm text-white mb-0"
                                                style="background:#E66136;">
                                                View All
                                            </a>
                                        </div>

                                        <!-- Content -->
                                        <div style="max-height:250px; overflow-y:auto;">
                                            <?php if (!empty($todayCheckinCheckoutHistory)) : ?>
                                                <?php foreach ($todayCheckinCheckoutHistory as $record) : ?>
                                                    <div class="border rounded p-3 mb-2 attendance-item">
                                                        <div class="small text-muted mb-1">
                                                            <?= date('d M Y', strtotime($record['date'])) ?>
                                                        </div>

                                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                                                            <span class="badge bg-success">
                                                                Check-in:
                                                                <?= date('h:i A', strtotime($record['check_in_time'])) ?>
                                                            </span>

                                                            <?php if (!empty($record['lunch_start_time'])) : ?>
                                                                <?php 
                                                                    $lunchText = date('h:i A', strtotime($record['lunch_start_time']));
                                                                    if (!empty($record['lunch_end_time'])) {
                                                                        $lunchText .= ' - ' . date('h:i A', strtotime($record['lunch_end_time']));
                                                                        if (!empty($record['lunch_duration'])) {
                                                                            $lunchText .= ' (' . substr($record['lunch_duration'], 0, 5) . ')';
                                                                        }
                                                                    } else {
                                                                        $lunchText .= ' (Ongoing)';
                                                                    }
                                                                    $lunchBadgeClass = !empty($record['lunch_is_overdue']) ? 'bg-danger' : (empty($record['lunch_end_time']) ? 'bg-warning text-dark' : 'bg-info');
                                                                ?>
                                                                <span class="badge <?= $lunchBadgeClass ?>" title="<?= !empty($record['lunch_is_overdue']) ? 'Overstay: +' . $record['lunch_overdue_minutes'] . ' mins' : '' ?>">
                                                                    🍱 Lunch: <?= $lunchText ?>
                                                                </span>
                                                            <?php endif; ?>

                                                            <span class="badge <?= $record['check_out_time'] ? 'bg-danger' : 'bg-secondary' ?>">
                                                                Check-out:
                                                                <?= $record['check_out_time']
                                                                    ? date('h:i A', strtotime($record['check_out_time']))
                                                                    : 'pending' ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <div class="text-center text-muted py-5">
                                                    <i class="mdi mdi-calendar-remove fs-3 d-block mb-2"></i>
                                                    No records available
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Today's Hours Worked and Remaining Hours Card -->
                            <div class="col-xl-4 col-lg-6 col-sm-6 d-none d-md-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded shadow-sm">
                                    <div class="card-body">
                                        <!-- Header -->
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h4 class="card-title card-title-dash mb-0">Today's Hours</h4>
                                            <i class="mdi mdi-clock-outline fs-4" style="color:#E66136;"></i>
                                        </div>

                                        <!-- Content -->
                                        <div class="mt-3">
                                            <?php if ($todayHoursData && ($todayHoursData['is_checked_in'] || $todayHoursData['hours_worked_seconds'] > 0)) : ?>
                                                <!-- Hours Worked -->
                                                <div class="mb-4">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-muted small">Hours Worked</span>
                                                        <span class="badge bg-info" id="hours-worked-badge">
                                                            <?= $todayHoursData['hours_worked'] ?>
                                                        </span>
                                                    </div>
                                                    <div class="progress" style="height: 8px;">
                                                        <?php
                                                        $progressPercent = $todayHoursData['standard_hours_seconds'] > 0
                                                            ? min(100, ($todayHoursData['hours_worked_seconds'] / $todayHoursData['standard_hours_seconds']) * 100)
                                                            : 0;
                                                        ?>
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: <?= $progressPercent ?>%"
                                                            id="hours-worked-progress"
                                                            aria-valuenow="<?= $progressPercent ?>"
                                                            aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>

                                                <!-- Remaining Hours -->
                                                <div class="mb-4">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="text-muted small">Remaining Hours</span>
                                                        <span class="badge bg-danger" id="remaining-hours-badge">
                                                            <?= $todayHoursData['remaining_hours'] ?>
                                                        </span>
                                                    </div>
                                                    <div class="progress" style="height: 8px;">
                                                        <?php
                                                        $remainingPercent = $todayHoursData['standard_hours_seconds'] > 0
                                                            ? max(0, min(100, ($todayHoursData['remaining_hours_seconds'] / $todayHoursData['standard_hours_seconds']) * 100))
                                                            : 100;
                                                        ?>
                                                        <div class="progress-bar bg-danger" role="progressbar"
                                                            style="width: <?= $remainingPercent ?>%"
                                                            id="remaining-hours-progress"
                                                            aria-valuenow="<?= $remainingPercent ?>"
                                                            aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>

                                                <!-- Status Badge -->
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <span class="text-muted small">Status</span>
                                                    <?php if (!empty($todayHoursData['is_on_lunch'])) : ?>
                                                        <span class="badge bg-warning text-dark"><i class="mdi mdi-silverware-fork-knife me-1"></i>On Lunch Break</span>
                                                    <?php elseif ($todayHoursData['is_checked_in']) : ?>
                                                        <span class="badge bg-success">Currently Working</span>
                                                    <?php else : ?>
                                                        <span class="badge bg-secondary">Shift Ended</span>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Footer Info -->
                                                <div class="text-center mt-3 pt-3 border-top">
                                                    <small class="text-muted d-block mb-1">
                                                        Standard Hours: <strong><?= $todayHoursData['standard_hours'] ?></strong>
                                                        <?php if (!empty($todayHoursData['lunch_duration'])): ?>
                                                            | Lunch: <strong><?= substr($todayHoursData['lunch_duration'], 0, 5) ?></strong>
                                                            <?php if (!empty($todayHoursData['lunch_is_overdue'])): ?>
                                                                <span class="text-danger fw-bold">(+<?= $todayHoursData['lunch_overdue_minutes'] ?>m overdue)</span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </small>
                                                    <?php if ($todayHoursData['is_checked_in']) : ?>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <div class="spinner-grow spinner-grow-sm text-info me-2" role="status" style="width: 8px; height: 8px;">
                                                            </div>
                                                            <small class="text-info fw-bold">Live Updates</small>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else : ?>
                                                <div class="text-center text-muted py-5 mt-4">
                                                    <i class="mdi mdi-clock-off-outline fs-3 d-block mb-2"></i>
                                                    <p class="mb-0">Not checked in today</p>
                                                    <small>Start tracking by checking in</small>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                </div>
                            </div>


                            <div class="col-xl-4 col-lg-6  col-sm-6  d-flex flex-column grid-margin sm-grid-margin stretch-card">

                                <div class="card card-rounded todaybday">

                                    <div class="card-body">


                                        <div class="d-flex justify-content-between align-items-start">
                                            <h4 class="card-title card-title-dash sm-bar-chart-size"> This Week Birthday  (<span id="birthdayCount">0</span>)
                                                <img src="<?= base_url(env('ImagePath') . '/assets/images/dashboard/cakes.png') ?>" class="bday" alt="Birthday cake">
                                            </h4>
                                            <!-- <a href="\empview" class="btn btn-sm rounded border-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a> -->
                                        </div>

                                        <div id="birthdayList" class="mt-3" style="max-height: 250px; overflow-y: auto;">

                                            <div class="d-flex align-items-center justify-content-center text-center p-4">

                                                <h5 class="text-muted txtclr">Loading...</h5>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-xl-4 col-lg-6 col-sm-6 d-flex flex-column grid-margin sm-grid-margin stretch-card">
                                <div class="card card-rounded shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-0">
                                            <h4 class="card-title card-title-dash mb-0">My Recent Complaints</h4>
                                            <a href="/complaints" class="btn btn-sm rounded border-0 mb-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                        </div>
                                        <div id="latestComplaintsListUser" class="mt-3" style="max-height: 250px; overflow-y: auto;">
                                            <div class="d-flex align-items-center justify-content-center text-center p-4">
                                                <h5 class="text-muted txtclr">No complaints and feedback found</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endif; ?>

                        <!-- Task Status Chart (for all roles) -->
                        <div class="<?= $role == 'employee' ? 'col-lg-12  col-sm-12  col-xl-12 col-md-12' : 'col-lg-6 col-xl-4 col-md-4' ?> d-flex d-none flex-column grid-margin sm-grid-margin stretch-card">

                            <div class="card card-rounded">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between">

                                        <h4 class="card-title card-title-dash sm-bar-chart-size">Task Status</h4>

                                        <div id="marketingOverview-legend"></div>

                                    </div>

                                    <div class="chartjs-bar-wrapper mt-3">

                                        <canvas id="marketingOverview"></canvas>

                                    </div>

                                </div>

                            </div>

                        </div>


                    </div>

                    <?php if ($role == 'admin1' || $role == 'hr1') : ?>

                        <div class="row">

                            <!-- <div class="col-lg-8 d-flex flex-column"> -->

                            <div class="col-lg-8  col-sm-8 d-flex flex-column">

                                <div class="row flex-grow">

                                    <div class="col-12 grid-margin sm-grid-margin stretch-card">

                                        <div class="card card-rounded">

                                            <div class="card-body">

                                                <div class="align-items-start">

                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <h4 class="card-title card-title-dash sm-bar-chart-size">New Employees</h4>
                                                        <a href="\empview" class="btn btn-sm rounded border-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                                    </div>


                                                </div>

                                                <div class="table-responsive">

                                                    <table class="table table-striped" id="order-listing">
                                                        <thead>
                                                            <tr>
                                                                <th>Employee Name</th>
                                                                <th>Designation</th>
                                                                <th>Department</th>
                                                                <th>Joining Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($employees as $employee) : ?>
                                                                <tr>
                                                                    <td class="py-1">
                                                                        <a href="<?= base_url(env('ImagePath') . 'employee/profile/' . $employee['id']) ?>" class="text-decoration-none text-dark">
                                                                            <div class="d-flex align-items-center">
                                                                                <img src="<?= getUserProfileImage($employee['profile_image'] ?? null) ?>"
                                                                                                    onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';"
                                                                                                    alt="image" width="40" height="40" class="rounded-circle me-2" />

                                                                                <span class="capitalize-text"><?= esc($employee['firstname'] . ' ' . $employee['lastname']) ?></span>
                                                                            </div>
                                                                        </a>
                                                                    </td>
                                                                    <td class="capitalize-text"><?= esc($employee['designation_name'] ?? 'N/A') ?></td>
                                                                    <td class="capitalize-text"><?= esc($employee['department_name'] ?? 'N/A') ?></td>
                                                                    <td><?= date('d M Y', strtotime($employee['joining_date'])) ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>


                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-4 d-flex flex-column">

                                <div class="row flex-grow">

                                    <!-- Completed Interview Applications -->

                                    <div class="col-12 col-lg-4 col-lg-12 grid-margin sm-grid-margin stretch-card">

                                        <div class="card card-rounded accepted">

                                            <div class="card-body">

                                                <div>

                                                    <h4 class="card-title card-title-dash text-white">Completed Interview Applications</h4>

                                                </div>

                                                <div class="row">

                                                    <div class="col-sm-6 col-6">

                                                        <div class="pt-4 mt-4 text-white">

                                                            <p class="fs-18">

                                                                <span class="fs-30 completed-count">0</span>/<span class="total-count">0</span>

                                                            </p>

                                                            <p class="fs-14">Completed</p>

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6 col-6 d-sm-block d-lg-block">

                                                        <div class="application-chart-height position-relative">

                                                            <div id="acceptedApplications" class="progressbar-js-circle rounded p-3">

                                                            </div>

                                                            <div class="no-data-overlay d-none">No records found</div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <!-- Scheduled Interview Applications -->

                                    <div class="col-12 col-lg-4 col-lg-12 grid-margin sm-grid-margin stretch-card">

                                        <div class="card card-rounded">

                                            <div class="card-body">

                                                <h4 class="card-title card-title-dash">Working Format</h4>

                                                <div class="progress-container">

                                                    <div id="workingFormats" class="progressbar-js-circle rounded p-3 cirle-bar-height-hr">

                                                        <!-- <h5 class="text-muted" style="font-size: 14px; color: rgb(107, 119, 140); font-weight: bold;">No records available</h5> -->

                                                    </div>

                                                </div>

                                                <div class="lenear-multiple-progress-legends d-flex justify-content-between mt-2" style="display:none;">

                                                    <div>

                                                        <h4 class="line-height-none"><span class="bg-wrk"></span>On-Site</h4>

                                                    </div>

                                                    <div>

                                                        <h4 class="line-height-none"><span class="bg-light"></span>Remote</h4>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                    <?php if ($role == 'admin1' || $role == 'hr1') : ?>

                        <div class="row">

                            <div class="col-lg-12 d-flex flex-column">

                                <div class="row flex-grow">

                                    <div class="col-12 col-lg-12 grid-margin stretch-card">

                                        <div class="card card-rounded">

                                            <div class="card-body">

                                                <div class="d-flex justify-content-between align-items-start">
                                                    <h4 class="card-title card-title-dash sm-bar-chart-size">Recruitment Progress</h4>
                                                    <a href="\candidateview" class="btn btn-sm rounded border-0" style="background:#E66136;color:white;white-space:nowrap;">View All</a>
                                                </div>

                                                <div class="table-responsive">

                                                    <table class="table table-striped" id="orders">

                                                        <thead>

                                                            <tr>

                                                                <th>Candidate Name</th>

                                                                <th>Email</th>

                                                                <th>Contact No.</th>

                                                                <th>status</th>

                                                                <th>Job Title</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            <?php foreach ($candidates as $candidate) : ?>

                                                                <tr>
                                                                    <td class="py-1">

                                                                        <a href="<?= base_url('candidate/display/' . $candidate['id']) ?>" class="text-decoration-none text-dark">
                                                                            <div class="d-flex align-items-center">

                                                                                <img src="<?= getUserProfileImage($candidate['profile_image'] ?? null) ?>"
                                                                                                    onerror="this.onerror=null;this.src='<?= getDefaultProfileImage() ?>';"
                                                                                                    alt="image" width="40" height="40" class="rounded-circle me-2" />

                                                                                <span class="capitalize-text"><?= esc($candidate['candidate_name']) ?></span>
                                                                            </div>
                                                                        </a>
                                                                    </td>

                                                                    <td><?= esc($candidate['email']) ?></td>

                                                                    <td class="capitalize-text"><?= esc($candidate['phone_number']) ?></td>

                                                                    <td class="capitalize-text"><?= esc(ucfirst($candidate['status'] ?? 'N/A')) ?></td>


                                                                    <td class="capitalize-text"><?= esc($candidate['job_title'] ?? 'N/A') ?></td>

                                                                </tr>

                                                            <?php endforeach; ?>

                                                            <?php if (empty($candidates)) : ?>

                                                                <!-- <tr>

                                                                    <td colspan="5" class="text-center">No records found</td>

                                                                </tr> -->

                                                            <?php endif; ?>

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    $(document).ready(function() {
        const token = localStorage.getItem('token'); // JWT token
        $.ajax({
            url: "<?= base_url('api/dashboardData') ?>",
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`
            },
            dataType: 'json',
            success: function(response) {
                //this weeek
                $('#this-week-employees').text(response.totalThisWeekEmployees ?? '0');
                $('#this-week-leaves').text(response.totalLeavesThisWeek ?? '0');
                $('#this-week-attendance').text(response.attendanceCountThisWeek ?? '0');
                $('#this-week-task').text(response.totalTasksThisWeek ?? '0');
                //this month
                $('#this-month-employees').text(response.totalEmployeesThisMonth ?? '0');
                $('#this-month-leaves').text(response.totalLeaves ?? '0');
                $('#this-month-attendance').text(response.attendanceCountThisMonth ?? '0');
                $('#this-month-task').text(response.totalTasksThisMonth ?? '0');
                //this year
                $('#this-year-employees').text(response.totalEmployeesThisYear ?? '0');
                $('#this-year-leaves').text(response.totalLeavesThisYear ?? '0');
                $('#this-year-attendance').text(response.attendanceCountThisYear ?? '0');
                $('#this-year-task').text(response.totalTasksThisYear ?? '0');

                var birthdayUsers = response.birthdayUsers || [];
                $('#birthdayCount').text(birthdayUsers.length);

                var todayLeaves = response.totalLeavesToday || [];
                $('#leaveCount').text(todayLeaves.length);
                var leaveHTML = '';
                var defaultAvatarUrl = "<?= getDefaultProfileImage() ?>";
                if (todayLeaves.length > 0) {
                    todayLeaves.forEach(function(leave) {
                        var fullName = leave.username;
                        var profileImage = leave.profile_image ? (leave.profile_image.startsWith('http') ? leave.profile_image : `upload/${leave.profile_image}`) : defaultAvatarUrl;

                        var isAbsent = (leave.type === 'absent');
                        var badgeOrIcon = isAbsent
                            ? `<div class="d-flex align-items-center" style="gap:6px;"><span class="badge dash-status-badge dash-status-absent">Absent</span><i class="mdi mdi-calendar-remove fs-4 dash-status-icon"></i></div>`
                            : `<div class="d-flex align-items-center" style="gap:6px;"><span class="badge dash-status-badge dash-status-leave">Leave</span><i class="mdi mdi-calendar-check fs-4 dash-status-icon"></i></div>`;

                        var subtitle = isAbsent
                            ? `<small class="mb-0 fw-semibold dash-status-text">Absent Today</small>`
                            : `<small class="text-muted mb-0">${leave.start_date} to ${leave.end_date}</small>`;

                        var targetLink = isAbsent ? `/leaveview` : `/leaveview`;

                        leaveHTML += `
                           <a href="${targetLink}" class="text-decoration-none text-dark"> 
                            <div class="wrapper d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <img class="img-sm rounded" src="${profileImage}" onerror="this.onerror=null;this.src='${defaultAvatarUrl}';" alt="profile" style="width:40px;height:40px;object-fit:cover;">
                                    <div class="wrapper ms-3">
                                        <p class="mb-1 fw-bold capitalize-text">${fullName}</p>
                                        ${subtitle}
                                    </div>
                                </div>
                                ${badgeOrIcon}
                            </div>
                            </a>
                        `;
                    });
                } else {
                    leaveHTML = `
                        <div class="d-flex align-items-center justify-content-center text-center p-4" style="min-height: 172px;">
                            <h5 class="text-muted txtclr">No employees absent or on leave today</h5>
                        </div>
                    `;
                }
                $('#todayLeaveList').html(leaveHTML);

                var todayAttendance = response.todayAttendance || [];
                $('#attendanceCount').text(todayAttendance.length);

                var attendanceHTML = '';

                if (todayAttendance.length > 0) {
                    todayAttendance.forEach(function(att) {
                        var fullName = att.username;
                        var profileImage = att.profile_image 
                            ? (att.profile_image.startsWith('http') ? att.profile_image : `upload/${att.profile_image}`) 
                            : defaultAvatarUrl;
                        
                        // Generate unique ID for this employee's timer
                        var timerId = 'timer-' + att.username.replace(/\s+/g, '-');
                        var progressId = 'progress-' + att.username.replace(/\s+/g, '-');

                        var isRemote = att.working_location && att.working_location.toLowerCase() === 'remote';
                        var rightCol = isRemote
                           ? `<div class="d-flex flex-column align-items-center justify-content-between" style="height:100%;gap:6px;">
                                   <span style="
                                       background: #fff;
                                       color: #E66136;
                                       font-size: 10px;
                                       font-weight: 700;
                                       padding: 3px 10px;
                                       border-radius: 20px;
                                       border: 1.5px solid #E66136;
                                       white-space: nowrap;
                                   ">&#127968; Work From Home</span>
                                   <a href="employee/profile/view/${att.user_id}"> <i class="mdi mdi-login fs-4" style="color:#28a745;margin-left: 80px !important;"></i> </a>
                               </div>`
                            : `<a href="employee/profile/view/${att.user_id}"> <i class="mdi mdi-login fs-4" style="color:#28a745"></i> </a>`;

                        attendanceHTML += `
                            <div class="wrapper d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div class="d-flex flex-grow-1">
                                    <img class="img-sm rounded" src="${profileImage}" onerror="this.onerror=null;this.src='${defaultAvatarUrl}';" alt="profile" style="width:40px;height:40px;object-fit:cover;">
                                    <div class="wrapper ms-3 flex-grow-1">
                                        <p class="mb-1 fw-bold capitalize-text">${fullName}</p>
                                        <small class="text-muted mb-0">
                                            Check-in: ${att.check_in_time}
                                        </small>
                                        <br>
                                        <small class="text-success fw-bold" id="${timerId}">
                                            Worked: 00:00:00
                                        </small>
                                        <div class="progress mt-2" style="height: 6px;">
                                            <div class="progress-bar bg-success" id="${progressId}" role="progressbar" 
                                                 style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                ${rightCol}
                            </div>
                        `;
                    });
                    
                    // Set timers after HTML is rendered
                    setTimeout(function() {
                        todayAttendance.forEach(function(att) {
                            var timerId = 'timer-' + att.username.replace(/\s+/g, '-');
                            var progressId = 'progress-' + att.username.replace(/\s+/g, '-');                            
                            startWorkTimer(timerId, progressId, att.check_in_time, att.check_out_time, att.completed_seconds || 0);
                        });
                    }, 100);
                } else {
                    attendanceHTML = `
                        <div class="d-flex align-items-center justify-content-center text-center p-4" style="min-height: 172px;">
                            <h5 class="text-muted txtclr">No attendance marked today</h5>
                        </div>
                    `;
                }

                $('#todayAttendanceList').html(attendanceHTML);


                var birthdayHTML = '';
                if (birthdayUsers.length > 0) {

                    birthdayUsers.forEach(function(user) {
                        var fullName = `${user.firstname} ${user.lastname}`;
                        var dob = new Date(user.date_of_birth);
                        var dobFormatted = dob.toLocaleDateString('en-GB'); // dd/mm/yyyy
                        var profileImage = user.profile_image ? (user.profile_image.startsWith('http') ? user.profile_image : `upload/${user.profile_image}`) : defaultAvatarUrl;
                        birthdayHTML += `
                        <div class="wrapper d-flex align-items-center justify-content-between py-2 border-bottom">

                            <div class="d-flex">
                                <a href="javascript:void(0);" class="text-decoration-none text-dark"> 
                                    <img class="img-sm rounded" src="${profileImage}" onerror="this.onerror=null;this.src='${defaultAvatarUrl}';" alt="profile" style="width:40px;height:40px;object-fit:cover;">
                                </a>
                                <div class="wrapper ms-3">
                                    <p class="ms-1 mb-1 fw-bold capitalize-text">${fullName}</p>
                                    <small class="text-muted mb-0">${dobFormatted}</small>
                                </div>
                            </div>
                            <img src="<?= base_url(env('ImagePath') . '/assets/images/dashboard/cakes.png') ?>" class="bday" alt="Birthday cake">
                        </div>
                        `;
                    });
                } else {
                    birthdayHTML = `
                    <div class="d-flex align-items-center justify-content-center text-center p-4" style="min-height: 172px;">
                        <h5 class="text-muted txtclr">No birthdays this week</h5>
                    </div>
                `;
                }


                $('#birthdayList').html(birthdayHTML);
                // if (response.departmentLabels && response.employeeCounts && response.departmentLabels.length > 0) {
                //     const departmentLabels = response.departmentLabels;
                //     const employeeCounts = response.employeeCounts;
                //     const staticColors = ['#E66136', '#000000'];
                //     const generateLightColor = (index) => {
                //         const hue = (index * 60) % 360;
                //         const saturation = 50;
                //         const lightness = 75;
                //         return `hsl(${hue}, ${saturation}%, ${lightness}%)`;
                //     };
                //     const backgroundColors = departmentLabels.map((_, i) => i < 2 ? staticColors[i] : generateLightColor(i));
                //     const borderColors = backgroundColors;

                //     $('#departmentChartWrapper').html(`
                //         <div class="row g-3 align-items-start">
                //             <div class="col-md-6 text-center">
                //             <canvas id="doughnutChart" style="width: 100%;height:100%"></canvas>
                //             </div>
                //             <div class="col-md-6 margincon">
                //             <div class="row" id="legend-content"></div>
                //             </div>
                //         </div>
                //         `);

                //     const ctx = document.getElementById('doughnutChart');

                //     new Chart(ctx, {
                //         type: "doughnut",
                //         data: {
                //             labels: departmentLabels,
                //             datasets: [{
                //                 data: employeeCounts,
                //                 backgroundColor: backgroundColors,
                //                 borderColor: borderColors,
                //                 borderWidth: 1,
                //             }],
                //         },
                //         options: {
                //             responsive: true,
                //             maintainAspectRatio: false,
                //             cutout: "70%",
                //             plugins: {
                //                 legend: {
                //                     display: false
                //                 },
                //                 tooltip: {
                //                     enabled: true
                //                 }
                //             },
                //         },
                //     });

                //     // Build 2x2 Legend
                //     departmentLabels.forEach((label, i) => {
                //         $('#legend-content').append(`
                //             <div class="col-6 mb-3">
                //             <p class="legend-value fw-bold mb-1 piechartsm" style="font-size:28px;gap:6px">${employeeCounts[i]}</p>
                //             <div class="legend-label d-flex align-items-start">
                //                 <span class="bg-wrks me-2 mt-1" style="background-color: ${backgroundColors[i]}"></span>
                //                 <span class="legend-text font-size-label">${label}</span>
                //             </div>
                //             </div>
                //         `);
                //     });
                // } else {
                //     $('#departmentChartWrapper').html(`
                //     <div class="text-center p-5">
                //         <h5 class="text-muted txtclr">No records available</h5>
                //     </div>
                // `);
                // }
                // if (response.workingFormatTotal > 0 && response.remotePercentage !== null && response.onSitePercentage !== null) {
                //     var circle = new ProgressBar.Circle("#workingFormats", {
                //         color: "black",
                //         trailColor: "#f4f4f4",
                //         strokeWidth: 9,
                //         trailWidth: 8,
                //         duration: 2000,
                //         text: {
                //             autoStyleContainer: false
                //         },
                //         from: {
                //             color: "#E66136",
                //             width: 8
                //         },
                //         to: {
                //             color: "#E66136",
                //             width: 8
                //         },
                //         step: function(state, circle) {
                //             circle.path.setAttribute("stroke", state.color);
                //             circle.path.setAttribute("stroke-width", state.width);
                //             var value = Math.round(circle.value() * 100);
                //             circle.setText(value > 0 ? value + "%" : "0%");
                //         }
                //     });

                //     circle.text.style.fontSize = "20px";
                //     circle.text.style.fontWeight = "bold";

                //     if (response.onSitePercentage > 0) {
                //         circle.animate(response.onSitePercentage);
                //     } else {
                //         circle.set(0);
                //         circle.setText("0%");
                //     }

                //     $('.lenear-multiple-progress-legends').show();
                // } else {
                //     $('#workingFormats').html(`
                //         <div class="d-flex align-items-center justify-content-center text-center" style="height: 150px;">
                //             <h5 class="text-muted mb-0" style="font-size: 14px; font-weight: bold;">No records available</h5>
                //         </div>
                //     `);
                //     $('.lenear-multiple-progress-legends').hide();
                // }
                const completed = response.completedInterviews || 0;
                const scheduled = response.scheduledInterviews || 0;
                const total = response.totalInterviews || 0;

                $(".completed-count").text(completed);
                $(".scheduled-count").text(scheduled);
                $(".total-count").text(total);

                const hasInterviewData = total > 0;
                // Toggle blur & no-data messages
                const acceptedContainer = document.getElementById("acceptedApplications");
                if (!hasInterviewData) {
                    $("#acceptedApplications, #rejectedApplications").addClass("blurred");
                    $(".no-data-overlay").removeClass("d-none");
                } else {
                    $(".no-data-overlay").addClass("d-none");
                    $("#acceptedApplications, #rejectedApplications").removeClass("blurred");
                    // ProgressBar: Completed (safely initialize only if element exists)
                    if (acceptedContainer && typeof ProgressBar !== 'undefined') {
                        acceptedContainer.innerHTML = '';
                        const completedCircle = new ProgressBar.Circle(acceptedContainer, {
                            color: "#fff",
                            trailColor: "#000000",
                            trailWidth: 15,
                            duration: 1400,
                            easing: "easeInOut",
                            strokeWidth: 15,
                            from: {
                                color: "#fff",
                                width: 15
                            },
                            to: {
                                color: "#fff",
                                width: 15
                            },
                            step: function(state, circle) {
                                const percentage = Math.round((completed / total) * 100);
                                circle.setText(`<tspan style="font-size: 16px">${percentage}</tspan><tspan style="font-size: 10px">%</tspan>`);
                            },
                        });

                        if (completedCircle.text) {
                            completedCircle.text.style.fontFamily = '"Arial", sans-serif';
                            completedCircle.text.style.fontSize = "25px";
                            completedCircle.text.style.color = "white";
                        }
                        completedCircle.animate(completed / total);
                    }
                }

                // --- Latest Complaints Rendering ---
                var latestComplaints = response.latestComplaints || [];
                var complaintsHTML = '';
                if (latestComplaints.length > 0) {
                    latestComplaints.forEach(function(item) {
                        var profileImage = item.profile_image ? (item.profile_image.startsWith('http') ? item.profile_image : `upload/${item.profile_image}`) : defaultAvatarUrl;
                        var typeLabel = (item.type && item.type.toLowerCase() === 'complaint') 
                            ? '<span class="badge bg-danger text-white" style="font-size: 9px; padding: 2px 6px;">COMPLAINT</span>' 
                            : '<span class="badge bg-info text-white" style="font-size: 9px; padding: 2px 6px;">FEEDBACK</span>';
                        var statusLower = (item.status || 'pending').toLowerCase();
                        var statusClass = statusLower === 'resolved' ? 'bg-success text-white' : (statusLower === 'pending' ? 'bg-warning text-dark' : 'bg-secondary text-white');
                        var formattedDate = item.created_at ? new Date(item.created_at).toLocaleDateString('en-US') : '';
                        
                        complaintsHTML += `
                            <div class="d-flex align-items-start gap-2 py-2 border-bottom">
                                <img src="${profileImage}" onerror="this.onerror=null;this.src='${defaultAvatarUrl}';" alt="profile" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                <div style="flex: 1; min-width: 0;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="fw-semibold text-dark text-truncate" style="font-size: 13px; text-transform: capitalize;" title="${item.subject || ''}">
                                            ${item.subject || 'No Subject'}
                                        </div>
                                        <small class="text-muted text-nowrap ms-2" style="font-size: 11px;">${formattedDate}</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        ${typeLabel}
                                        <span class="badge ${statusClass}" style="font-size: 9px; padding: 2px 6px;">${(item.status || 'PENDING').toUpperCase()}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    complaintsHTML = `
                        <div class="d-flex align-items-center justify-content-center text-center p-4" style="min-height: 172px;">
                            <h6 class="text-muted mb-0" style="font-size: 13px;">No complaints and feedback found</h6>
                        </div>
                    `;
                }
                $('#latestComplaintsListAdmin, #latestComplaintsListUser').html(complaintsHTML);

            },

            error: function(xhr) {

                $('#departmentChartWrapper').html(`

                <div class="text-center p-5">

                    <h5 class="text-danger txtclr">Failed to load department data</h5>

                </div>

            `);

                $('#birthdayList').html(`
                    <div class="d-flex align-items-center justify-content-center text-center p-4">
                        <h5 class="text-muted txtclr">Failed to load birthdays</h5>
                    </div>
                    `);
                $('#this-week-employees').text('N/A');
                $('#this-week-leaves').text('N/A');
                console.error('Dashboard API error:', xhr.responseText);
            }
        });
    });

    // Global variable to store company working hours
    var companyWorkingHours = 8; // Default 8 hours
    
    // Fetch company rules to get working hours
    $.ajax({
        url: "<?= base_url('api/rules_get') ?>",
        type: 'GET',
        success: function(response) {
            if (response.status === 'success' && response.data) {
                companyWorkingHours = parseFloat(response.data.working_hours_per_day) || 8;
            }
        },
        error: function() {
            console.log('Using default working hours: 8 hours');
        }
    });
    // Ã°Å¸â€¢â€™ Timezone sync offset (Server - Browser) for absolute accuracy
    window.serverOffset = (<?= time() ?> * 1000) - Date.now();
    
    // Function to start and update work timer for each employee
    function startWorkTimer(timerId, progressId, checkInTime, checkOutTime, completedSeconds) {
        completedSeconds = completedSeconds || 0;
        if (!checkInTime) return;

        var today = new Date();

        function parseTime(timeStr) {
            var p = timeStr.split(':');
            return new Date(
                today.getFullYear(),
                today.getMonth(),
                today.getDate(),
                parseInt(p[0]),
                parseInt(p[1]),
                parseInt(p[2] || 0)
            );
        }

        // Current session start (this is the active/latest check-in)
        var checkInDate  = parseTime(checkInTime);
        var checkOutDate = checkOutTime ? parseTime(checkOutTime) : null;

        var intervalId = null;

        function updateTimer() {
            var now = new Date(Date.now() + (window.serverOffset || 0));

            // Clamp now to checkout if session is closed
            var effectiveNow = (checkOutDate && now >= checkOutDate) ? checkOutDate : now;

            // Seconds elapsed in the active session
            var activeDiff = Math.max(0, effectiveNow - checkInDate);
            var activeSeconds = Math.floor(activeDiff / 1000);

            // Total = completed previous sessions + active session
            var totalSeconds = completedSeconds + activeSeconds;

            var hours   = Math.floor(totalSeconds / 3600);
            var minutes = Math.floor((totalSeconds % 3600) / 60);
            var seconds = totalSeconds % 60;

            var timeString =
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            var element = document.getElementById(timerId);
            if (element) {
                var isFinished = checkOutDate && now >= checkOutDate;
                element.textContent = isFinished ? 'Worked: ' + timeString : 'Working: ' + timeString;
            }

            // Progress bar
            var progressElement = document.getElementById(progressId);
            if (progressElement) {
                var totalWorkingSeconds = companyWorkingHours * 3600;
                var percentage = Math.min((totalSeconds / totalWorkingSeconds) * 100, 100);

                progressElement.style.width = percentage + '%';
                progressElement.setAttribute('aria-valuenow', percentage);

                progressElement.className = 'progress-bar';
                if (percentage < 50) {
                    progressElement.classList.add('bg-warning');
                } else if (percentage < 100) {
                    progressElement.classList.add('bg-info');
                } else {
                    progressElement.classList.add('bg-success');
                }
            }

            // Stop ticking once fully checked out
            if (checkOutDate && now >= checkOutDate) {
                clearInterval(intervalId);
            }
        }

        // Initial render
        updateTimer();

        // Start ticking only if currently active (no checkout)
        if (!checkOutDate || new Date() < checkOutDate) {
            intervalId = setInterval(updateTimer, 1000);
        }
    }


    function selectFilter(label, type) {
        var btn = document.getElementById('filterDropdownBtn');
        if (btn) {
            var span = btn.querySelector('span');
            if (span) {
                span.innerText = label;
            } else {
                btn.innerText = label;
            }
        }
        // Toggle the view
        showSection(type);
    }

    function showSection(type) {
        const weekSection = document.getElementById('weekSection');
        const monthSection = document.getElementById('monthSection');
        const yearSection = document.getElementById('yearSection');
        // Hide all first
        if (weekSection) weekSection.style.display = 'none';
        if (monthSection) monthSection.style.display = 'none';
        if (yearSection) yearSection.style.display = 'none';

        // Show the selected one


        if (type === 'week') {
            if (weekSection) weekSection.style.display = 'block';
        } else if (type === 'month') {
            if (monthSection) monthSection.style.display = 'block';
        } else if (type === 'year') {
            if (yearSection) yearSection.style.display = 'block';
        }

    }

    // Set default view on page load
    document.addEventListener("DOMContentLoaded", function() {
        selectFilter('This Month', 'month');
    });
    document.addEventListener("DOMContentLoaded", function() {
        if ($("#marketingOverview").length) {
            fetch('api/admin/getTaskData')
                .then(response => response.json())
                .then(data => {
                    const canvas = document.getElementById('marketingOverview');
                    const ctx = canvas.getContext('2d');
                    const chartContainer = document.querySelector('.chartjs-bar-wrapper');
                    // Check if the dataset is empty
                    if (data.labels.length === 0) {
                        // Apply blur effect
                        canvas.style.filter = "blur(8px)";
                        // Add "No records found" message
                        const noDataMessage = document.createElement('div');
                        noDataMessage.textContent = "No records available";
                        noDataMessage.style.position = "absolute";
                        noDataMessage.style.top = "50%";
                        noDataMessage.style.left = "50%";
                        noDataMessage.style.transform = "translate(-50%, -50%)";
                        noDataMessage.style.color = "#6B778C";
                        noDataMessage.style.fontSize = "14px";
                        noDataMessage.style.fontWeight = "bold";
                        // Ensure the parent container is positioned relative
                        chartContainer.style.position = "relative";
                        chartContainer.appendChild(noDataMessage);
                        return; // Stop execution as no data exists
                    }

                    // If data exists, render the chart

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                    label: 'Assigned Tasks',

                                    data: data.assigned,

                                    backgroundColor: "#E66136",

                                    borderColor: "#E66136",

                                    borderWidth: 0,

                                    barPercentage: 0.35,

                                    fill: true,

                                },

                                {

                                    label: 'Completed Tasks',

                                    data: data.completed,

                                    backgroundColor: "#000000",

                                    borderColor: "#000000",

                                    borderWidth: 0,

                                    barPercentage: 0.35,

                                    fill: true,

                                }

                            ]

                        },

                        options: {

                            responsive: true,

                            maintainAspectRatio: false,

                            scales: {

                                y: {

                                    grid: {

                                        display: true,

                                        color: "#F0F0F0",

                                    },

                                    ticks: {

                                        color: "#6B778C",

                                        font: {

                                            size: 10

                                        },

                                        stepSize: 1, // <-- Force step size to 1

                                        callback: function(value) {

                                            if (Number.isInteger(value)) {

                                                return value;

                                            }

                                            return ''; // Hide non-integer values

                                        }

                                    }

                                },

                                x: {

                                    grid: {

                                        display: false

                                    },

                                    ticks: {

                                        color: "#6B778C",

                                        font: {

                                            size: 10

                                        },

                                    }

                                }

                            },

                            plugins: {

                                legend: {

                                    display: false

                                }

                            }

                        },



                        plugins: [{

                            afterInit: function(chart) {

                                const chartId = chart.canvas.id;

                                const legendId = `${chartId}-legend`;

                                const legendContainer = document.getElementById(legendId);



                                if (!legendContainer) return;



                                const ul = document.createElement('ul');

                                chart.data.datasets.forEach(dataset => {

                                    const li = document.createElement('li');

                                    li.innerHTML = `<span style="background-color: ${dataset.borderColor}; width: 12px; height: 12px; display: inline-block; margin-right: 5px;"></span>${dataset.label}`;

                                    ul.appendChild(li);

                                });



                                legendContainer.innerHTML = "";

                                legendContainer.appendChild(ul);

                            }

                        }]

                    });

                })

                .catch(error => console.error("Error fetching task data:", error));

        }

    });
</script>

<script>
    $(document).ready(function() {

        const token = localStorage.getItem('token');

        // Fetch and render year-wise performance chart

        $.ajax({

            url: "<?= base_url('api/performance/yearly') ?>",

            type: "GET",

            headers: {

                'Authorization': `Bearer ${token}`

            },

            success: function(response) {

                if (!response.monthly_avg.length) {

                    $("#yearlyPerformanceLine").addClass("blur-chart");

                    $("#noYearDataMessage").show();

                    return;

                }



                renderYearlyChart(response.monthly_avg, response.year);

            },

            error: function(xhr) {

                console.error("Error fetching yearly performance data", xhr);

            }

        });



        function renderYearlyChart(monthlyData, year) {

            const ctx = document.getElementById('yearlyPerformanceLine').getContext('2d');

            const labels = [

                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',

                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'

            ];

            const ratings = Array(12).fill(0);



            monthlyData.forEach(item => {

                ratings[item.month - 1] = parseFloat(item.avg_rating);

            });



            new Chart(ctx, {

                type: 'bar',

                data: {

                    labels: labels,

                    datasets: [{

                        label: `Avg Rating (${year})`,

                        data: ratings,

                        backgroundColor: '#E66136',

                        borderRadius: 4,

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    scales: {

                        y: {

                            beginAtZero: true,

                            ticks: {

                                stepSize: 1,

                                callback: function(value) {

                                    return Number.isInteger(value) ? value : '';

                                }

                            }

                        }

                    },

                    plugins: {

                        legend: {

                            display: true

                        }

                    }

                }

            });

        }

    });
</script>

<?php if (in_array($role, ['employee', 'hr', 'global_hr', 'branch_admin', 'department_manager']) && isset($todayHoursData) && $todayHoursData && $todayHoursData['is_checked_in']) : ?>
    <script>
        // - CLEAN Real-time hours counter - server-anchored, no timezone math
        (function() {
            // Server has already computed the correct elapsed seconds in IST timezone
            const elapsedAtLoad      = <?= (int)($todayHoursData['elapsed_seconds_at_load'] ?? 0) ?>;
            const completedSeconds   = <?= (int)($todayHoursData['completed_hours_seconds'] ?? 0) ?>;
            const standardHoursSeconds = <?= (float)($todayHoursData['standard_hours_decimal'] ?? 8.0) ?> * 3600;
            const isOnLunch          = <?= !empty($todayHoursData['is_on_lunch']) ? 'true' : 'false' ?>;

            // Start counting from server-verified elapsed time
            let elapsedSeconds = elapsedAtLoad;

            function fmt(totalSecs) {
                const h = Math.floor(totalSecs / 3600);
                const m = Math.floor((totalSecs % 3600) / 60);
                const s = totalSecs % 60;
                return [h, m, s].map(v => String(v).padStart(2, '0')).join(':');
            }

            function tick() {
                if (isOnLunch) {
                    return; // Pause counter while employee is on lunch break
                }
                elapsedSeconds++;

                const totalWorked    = completedSeconds + elapsedSeconds;
                const totalRemaining = Math.max(0, standardHoursSeconds - totalWorked);

                const hoursBadge     = document.getElementById('hours-worked-badge');
                const remainBadge    = document.getElementById('remaining-hours-badge');
                const hoursBar       = document.getElementById('hours-worked-progress');
                const remainBar      = document.getElementById('remaining-hours-progress');

                if (hoursBadge)  hoursBadge.textContent  = fmt(totalWorked);
                if (remainBadge) remainBadge.textContent = fmt(totalRemaining);

                const staffWorkedEl = document.getElementById('staff-worked-time');
                const staffRemainEl = document.getElementById('staff-remaining-time');
                const staffPctEl    = document.getElementById('staff-worked-pct');
                const staffRingEl   = document.getElementById('staff-ring-fg');
                if (staffWorkedEl) staffWorkedEl.textContent = fmt(totalWorked);
                if (staffRemainEl) staffRemainEl.textContent = fmt(totalRemaining);
                if (standardHoursSeconds > 0) {
                    const staffPct = Math.min(100, Math.round((totalWorked / standardHoursSeconds) * 100));
                    if (staffPctEl) staffPctEl.textContent = staffPct + '% of day';
                    if (staffRingEl) {
                        const circ = 364.42;
                        staffRingEl.setAttribute('stroke-dashoffset', circ - (circ * staffPct / 100));
                    }
                }

                if (hoursBar && standardHoursSeconds > 0) {
                    const pct = Math.min(100, (totalWorked / standardHoursSeconds) * 100);
                    hoursBar.style.width = pct + '%';
                }
                if (remainBar && standardHoursSeconds > 0) {
                    const pct = Math.max(0, (totalRemaining / standardHoursSeconds) * 100);
                    remainBar.style.width = pct + '%';
                }
            }

            // Start ticking every second
            setInterval(tick, 1000);

            console.log('Timer started | elapsedAtLoad=' + elapsedAtLoad + 's | completed=' + completedSeconds + 's | standard=' + standardHoursSeconds + 's');
        })();
    </script>
<?php endif; ?>

<script>
    /**
     * Show Announcement Details in a Bootstrap/Premium Styled Modal
     */
    function showAnnouncement(announcement) {
        // Helper to safely escape text while preserving exact formatting
        function safeEscape(str) {
            if (!str) return '';
            const d = document.createElement('div');
            d.textContent = str;
            return d.innerHTML;
        }

        // Format the date (using start_date as the 'Posted on' date as seen in cards)
        let postedOn = 'N/A';
        if (announcement.start_date) {
            const date = new Date(announcement.start_date);
            postedOn = date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }

        Swal.fire({
            title: '',
            html: `
                <div class="text-start">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h4 class="mb-0 fw-bold" style="color: #1e293b; font-size: 1.25rem;">Announcement Details</h4>
                        <div style="cursor: pointer; opacity: 0.5; transition: 0.2s;" onclick="Swal.close()" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.5">
                            <i class="mdi mdi-close fs-4"></i>
                        </div>
                    </div>
                    <hr class="mt-2 mb-3" style="opacity: 0.1;">
                    <div class="mb-3">
                        <h5 class="fw-bold mb-2" style="color: #1e293b; font-size: 1.15rem; line-height: 1.4;">${safeEscape(announcement.title)}</h5>
                        <div class="d-flex align-items-center text-muted mb-3" style="font-size: 0.85rem;">
                            <i class="mdi mdi-calendar-outline me-1"></i>
                            <span>Posted on: ${postedOn}</span>
                        </div>
                        <div class="announcement-content" style="font-size: 0.95rem; line-height: 1.6; color: #475569; white-space: pre-wrap; word-break: break-word; text-align: left;">${safeEscape((announcement.description || '').trim())}</div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn text-white px-5 py-2" style="background-color: #E66136; border-radius: 10px; font-weight: 700; font-size: 1rem; border: none; box-shadow: 0 4px 12px rgba(230,97,54,0.2);" onclick="Swal.close()">Close</button>
                    </div>
                </div>
            `,
            showConfirmButton: false,
            width: '550px',
            padding: '1.5rem',
            customClass: {
                popup: 'rounded-4 shadow-lg border-0'
            },
            showCloseButton: false,
            backdrop: `rgba(0,0,0,0.5)`
        });
    }

    // ================================================
    // Announcement Cards: infinite left-to-right via scrollLeft
    // ================================================
    (function() {
        var track = document.getElementById('announcementContainer');
        if (!track) return;

        // Capture real cards before any cloning
        var realCards = Array.prototype.slice.call(track.querySelectorAll('.ann-card'));
        if (!realCards.length) return;

        // Wait one frame so widths are computed
        requestAnimationFrame(function() {

            var containerW = track.offsetWidth;  // visible width of track
            var cardW      = realCards[0].getBoundingClientRect().width + 14; // card + gap (use getBoundingClientRect for precise fractional width)
            var origW      = realCards.length * cardW;               // total original set width

            // Clone enough sets so total content > 3x container width (ensures seamless snap)
            var setsNeeded = Math.max(3, Math.ceil((containerW * 3) / origW));
            for (var s = 0; s < setsNeeded; s++) {
                realCards.forEach(function(card) {
                    var clone = card.cloneNode(true);
                    clone.setAttribute('aria-hidden', 'true');
                    track.appendChild(clone);
                });
            }

            var speed  = 1.2;    // px per frame Ã¢â‚¬â€ tweak for faster/slower
            var paused = false;

            function tick() {
                if (!paused) {
                    track.scrollLeft += speed;
                    // Seamless snap: when we've scrolled one full original set
                    if (track.scrollLeft >= origW) {
                        track.scrollLeft -= origW;
                    }
                }
                requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);

            // Pause on hover
            track.addEventListener('mouseenter', function() { paused = true; });
            track.addEventListener('mouseleave', function() { paused = false; });
            // Pause on touch, resume after 1 s
            track.addEventListener('touchstart', function() { paused = true; }, { passive: true });
            track.addEventListener('touchend',   function() {
                setTimeout(function() { paused = false; }, 1000);
            });
        });
    })();




    // Executive Overview & Work Operations Tabs + Live Counts
    (function() {
        const tabButtons = document.querySelectorAll('.exec-tab-btn');
        const queueSection = document.getElementById('exec-queue-section');
        const mainOverview = document.getElementById('overview');
        const financePanel = document.getElementById('exec-tab-finance');
        const employeePanel = document.getElementById('exec-tab-employee');
        const tasksPanel = document.getElementById('exec-tab-tasks');
        const salesPanel = document.getElementById('exec-tab-sales');
        const trackingPanel = document.getElementById('exec-tab-tracking');
        const sitePanel = document.getElementById('exec-tab-site');

        function switchExecTab(tabName) {
            tabButtons.forEach(btn => {
                btn.classList.toggle('active', btn.dataset.execTab === tabName);
            });

            [financePanel, employeePanel, tasksPanel, salesPanel, trackingPanel, sitePanel].forEach(p => {
                if (p) p.style.display = 'none';
            });

            if (tabName === 'main-overview') {
                if (queueSection) queueSection.style.display = 'block';
                if (mainOverview) mainOverview.style.display = 'block';
            } else if (tabName === 'attendance') {
                if (queueSection) queueSection.style.display = 'block';
                if (mainOverview) mainOverview.style.display = 'none';
            } else if (tabName === 'finance') {
                if (queueSection) queueSection.style.display = 'none';
                if (mainOverview) mainOverview.style.display = 'none';
                if (financePanel) financePanel.style.display = 'block';
            } else if (tabName === 'employee-dashboard') {
                if (queueSection) queueSection.style.display = 'none';
                if (mainOverview) mainOverview.style.display = 'none';
                if (employeePanel) employeePanel.style.display = 'block';
            } else if (tabName === 'task-center') {
                if (queueSection) queueSection.style.display = 'none';
                if (mainOverview) mainOverview.style.display = 'none';
                if (tasksPanel) tasksPanel.style.display = 'block';
            } else if (tabName === 'sales') {
                if (queueSection) queueSection.style.display = 'none';
                if (mainOverview) mainOverview.style.display = 'none';
                if (salesPanel) salesPanel.style.display = 'block';
            } else if (tabName === 'tracking-visit') {
                if (queueSection) queueSection.style.display = 'none';
                if (mainOverview) mainOverview.style.display = 'none';
                if (trackingPanel) trackingPanel.style.display = 'block';
            } else if (tabName === 'site') {
                if (queueSection) queueSection.style.display = 'none';
                if (mainOverview) mainOverview.style.display = 'none';
                if (sitePanel) sitePanel.style.display = 'block';
            }
        }

        tabButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                switchExecTab(this.dataset.execTab);
            });
        });

        function setText(id, val) {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        }

        function loadExecutiveCounts() {
            fetch('<?= base_url('executive-overview-counts') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(resp => {
                    if (!resp || resp.status !== 'success' || !resp.data) return;
                    const d = resp.data;

                    setText('exec-month-label', d.month_label || '');
                    setText('exec-present', d.present ?? 0);
                    setText('exec-present-pct', d.present_pct || '0.0%');
                    setText('exec-late-in', d.late_in ?? 0);
                    setText('exec-late-in-pct', d.late_in_pct || '0.0%');
                    setText('exec-absent', d.absent ?? 0);
                    setText('exec-absent-pct', d.absent_pct || '0.0%');
                    setText('exec-week-off', d.week_off ?? 0);
                    setText('exec-holiday', d.holiday ?? 0);
                    setText('exec-full-day-leave', d.full_day_leave ?? 0);
                    setText('exec-full-day-leave-pct', d.full_day_leave_pct || '0.0%');
                    setText('exec-leave-requests', d.all_leave_requests ?? 0);
                    setText('exec-missing-punch', d.missing_punch_out ?? 0);
                    setText('exec-pending-expenses', d.pending_expenses ?? 0);
                    setText('exec-out-of-range', d.out_of_range ?? 0);
                    setText('exec-shift-change', d.shift_change ?? 0);
                    setText('exec-short-leave', d.short_leave ?? 0);
                    setText('exec-attendance-mod', d.attendance_modification ?? 0);
                    setText('exec-advance-salary', d.advance_salary ?? 0);
                    setText('exec-advance-expenses', d.advance_expenses ?? 0);
                    setText('exec-shift-assigned', d.shift_assigned_employees ?? 0);
                    const shiftCnt = parseInt(d.shift_count ?? 0, 10) || 0;
                    setText('exec-shift-count-pill', shiftCnt + (shiftCnt === 1 ? ' Shift' : ' Shifts'));
                    setText('exec-pending-tasks', d.pending_tasks ?? 0);
                    setText('exec-open-complaints', d.open_complaints ?? 0);
                    setText('exec-active-candidates', d.active_candidates ?? 0);

                    // Tab-specific panels
                    setText('exec-fin-expenses', d.pending_expenses ?? 0);
                    setText('exec-fin-employees', d.all_employees ?? 0);
                    setText('exec-emp-total', d.all_employees ?? 0);
                    setText('exec-all-employees', d.all_employees ?? 0);
                    setText('exec-emp-leaves', d.all_leave_requests ?? 0);
                    setText('exec-task-total', d.all_tasks ?? 0);
                    setText('exec-all-tasks', d.all_tasks ?? 0);
                    setText('exec-task-pending', d.pending_tasks ?? 0);

                    // Sync 4 main summary cards if they are still 0
                    ['this-week-employees', 'this-month-employees', 'this-year-employees'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el && el.textContent.trim() === '0') el.textContent = d.all_employees ?? 0;
                    });
                    ['this-week-leaves', 'this-month-leaves', 'this-year-leaves'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el && el.textContent.trim() === '0') el.textContent = d.all_leaves ?? 0;
                    });
                    ['this-week-attendance', 'this-month-attendance', 'this-year-attendance'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el && el.textContent.trim() === '0') el.textContent = d.all_attendance ?? 0;
                    });
                    ['this-week-task', 'this-month-task', 'this-year-task'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el && el.textContent.trim() === '0') el.textContent = d.all_tasks ?? 0;
                    });

                    setText('exec-last-refresh', 'Auto-refreshed just now');
                })
                .catch(err => console.error('Executive counts error:', err));
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadExecutiveCounts();
            setInterval(loadExecutiveCounts, 60000);
        });
    })();
</script>

<!-- Shift-Wise Employee Names Modal -->
<div class="modal fade" id="shiftWiseEmployeesModal" tabindex="-1" aria-labelledby="shiftWiseModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 580px; max-width: 580px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: var(--hr-primary, #0b3d2e);">
                <div>
                    <h6 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="shiftWiseModalTitle">
                        <i class="mdi mdi-account-clock-outline"></i>
                        <span>Shift-Wise Employees</span>
                    </h6>
                    <small class="opacity-75" id="shiftWiseModalSubtitle" style="font-size: 11.5px;">Loading active shifts and assigned employees...</small>
                </div>
                <button type="button" class="btn-close btn-close-white js-close-shift-modal" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light bg-opacity-50">
                <div class="d-flex flex-column flex-sm-row gap-2 mb-2">
                    <input type="text" id="shiftWiseSearchInput" class="form-control form-control-sm" placeholder="Search employee, Emp ID, shift, branch, or dept...">
                    <button type="button" id="shiftWiseRefreshBtn" class="btn btn-sm btn-light border text-nowrap">
                        <i class="mdi mdi-refresh me-1"></i> Refresh
                    </button>
                </div>
                <div class="d-flex flex-wrap gap-1 mb-2" id="shiftWiseFilterPills"></div>
                <div id="shiftWiseModalBody">
                    <div class="text-center py-4 text-muted">Loading shift details...</div>
                </div>
            </div>
            <div class="modal-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin'])) : ?>
                        <a href="<?= base_url('shifts') ?>" class="btn btn-sm btn-light border fw-semibold">
                            <i class="mdi mdi-clock-outline me-1"></i> Manage Shifts
                        </a>
                        <a href="<?= base_url('shifts/assign') ?>" class="btn btn-sm hr-btnbg fw-semibold">
                            <i class="mdi mdi-account-multiple-check-outline me-1"></i> Assign Shift
                        </a>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-sm btn-light border js-close-shift-modal" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    let shiftWisePayload = null;
    let selectedShiftFilter = 'all';

    function escShiftHtml(str) {
        if (str === null || str === undefined) return '';
        const d = document.createElement('div');
        d.textContent = String(str);
        return d.innerHTML;
    }

    function getShiftModalEl() {
        const el = document.getElementById('shiftWiseEmployeesModal');
        if (el && el.parentElement !== document.body) {
            document.body.appendChild(el);
        }
        return el;
    }

    function showShiftModal() {
        const el = getShiftModalEl();
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
        } else if (window.jQuery && typeof window.jQuery(el).modal === 'function') {
            window.jQuery(el).modal('show');
        }
    }

    function hideShiftModal() {
        const el = getShiftModalEl();
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).hide();
        } else if (window.jQuery && typeof window.jQuery(el).modal === 'function') {
            window.jQuery(el).modal('hide');
        }
    }

    function renderEmployeeCards(list, emptyMsg) {
        if (!list || !list.length) {
            return `<div class="px-3 py-3 text-muted small">${escShiftHtml(emptyMsg || 'No matching employees in this section.')}</div>`;
        }
        let html = '<div class="shift-modal-emp-grid">';
        list.forEach(emp => {
            const name = (emp.name || '-').trim();
            const initial = (name.charAt(0) || 'E').toUpperCase();
            html += `
                <a href="<?= base_url('employee/profile/view/') ?>${emp.id}" class="shift-modal-emp-item">
                    <span class="shift-modal-avatar">${escShiftHtml(initial)}</span>
                    <div class="min-w-0">
                        <div class="fw-semibold text-dark text-truncate" style="font-size:13px;">${escShiftHtml(name)}</div>
                        <div class="text-muted text-truncate" style="font-size:11px;">${escShiftHtml(emp.emp_code || '')} &bull; ${escShiftHtml(emp.department_name || '-')}</div>
                    </div>
                </a>`;
        });
        html += '</div>';
        return html;
    }

    function renderShiftModalContent() {
        const body = document.getElementById('shiftWiseModalBody');
        const pillsEl = document.getElementById('shiftWiseFilterPills');
        const subtitleEl = document.getElementById('shiftWiseModalSubtitle');
        if (!body || !shiftWisePayload) return;

        const q = (document.getElementById('shiftWiseSearchInput')?.value || '').trim().toLowerCase();
        const shifts = shiftWisePayload.shifts || [];
        const unassigned = shiftWisePayload.unassigned_employees || [];

        if (subtitleEl) {
            subtitleEl.textContent = `${shiftWisePayload.total_shifts || 0} Active Shift(s) • ${shiftWisePayload.assigned_count || 0} Assigned • ${shiftWisePayload.unassigned_count || 0} Unassigned`;
        }

        if (pillsEl) {
            let pillsHtml = `<button type="button" class="shift-filter-pill ${selectedShiftFilter === 'all' ? 'active' : ''}" data-filter="all">All Shifts (${shiftWisePayload.assigned_count || 0})</button>`;
            shifts.forEach(s => {
                const key = String(s.id);
                pillsHtml += `<button type="button" class="shift-filter-pill ${selectedShiftFilter === key ? 'active' : ''}" data-filter="${key}">${escShiftHtml(s.shift_name)} (${s.employee_count || 0})</button>`;
            });
            if (unassigned.length > 0) {
                pillsHtml += `<button type="button" class="shift-filter-pill ${selectedShiftFilter === 'unassigned' ? 'active' : ''}" data-filter="unassigned">Unassigned (${unassigned.length})</button>`;
            }
            pillsEl.innerHTML = pillsHtml;
            pillsEl.querySelectorAll('.shift-filter-pill').forEach(btn => {
                btn.addEventListener('click', () => {
                    selectedShiftFilter = btn.dataset.filter || 'all';
                    renderShiftModalContent();
                });
            });
        }

        const empMatches = (emp, shiftObj) => {
            if (!q) return true;
            const hay = [
                emp.name,
                emp.emp_code,
                emp.department_name,
                emp.designation_name,
                emp.branch_name,
                shiftObj ? shiftObj.shift_name : 'unassigned',
                shiftObj ? shiftObj.branch_name : ''
            ].join(' ').toLowerCase();
            return hay.includes(q);
        };

        let out = '';
        if (selectedShiftFilter !== 'unassigned') {
            shifts.forEach(s => {
                if (selectedShiftFilter !== 'all' && String(s.id) !== selectedShiftFilter) return;
                const filteredEmps = (s.employees || []).filter(e => empMatches(e, s));
                const shiftHeaderMatches = !q || (`${s.shift_name} ${s.branch_name}`).toLowerCase().includes(q);
                if (q && filteredEmps.length === 0 && !shiftHeaderMatches) return;

                out += `
                    <div class="shift-modal-group">
                        <div class="shift-modal-group-head">
                            <div>
                                <div class="fw-bold text-dark d-flex flex-wrap align-items-center gap-2" style="font-size:14px;">
                                    <span>${escShiftHtml(s.shift_name)}</span>
                                    ${s.is_night_shift ? '<span class="badge bg-primary-subtle text-primary" style="font-size:10.5px;">Night</span>' : ''}
                                    <span class="badge bg-light text-dark border" style="font-size:10.5px;">${escShiftHtml(s.branch_name)}</span>
                                </div>
                                <div class="text-muted" style="font-size:12px;">
                                    <i class="mdi mdi-clock-outline me-1"></i>${escShiftHtml(s.time_label)} &bull; Net: ${escShiftHtml(s.net_hours)}
                                </div>
                            </div>
                            <span class="badge rounded-pill" style="background: var(--hr-primary, #0b3d2e); font-size:11.5px;">
                                ${filteredEmps.length} Employee${filteredEmps.length === 1 ? '' : 's'}
                            </span>
                        </div>
                        ${renderEmployeeCards(filteredEmps, (s.employees || []).length === 0 ? 'No employees assigned to this shift yet.' : 'No matching employees in this section.')}
                    </div>`;
            });
        }

        if ((selectedShiftFilter === 'all' || selectedShiftFilter === 'unassigned') && unassigned.length > 0) {
            const filteredUn = unassigned.filter(e => empMatches(e, null));
            if (filteredUn.length > 0 || selectedShiftFilter === 'unassigned') {
                out += `
                    <div class="shift-modal-group">
                        <div class="shift-modal-group-head">
                            <div>
                                <div class="fw-bold text-dark" style="font-size:14px;">Unassigned Active Staff</div>
                                <div class="text-muted" style="font-size:12px;">Employees without an active shift schedule yet</div>
                            </div>
                            <span class="badge rounded-pill bg-warning text-dark" style="font-size:11.5px;">
                                ${filteredUn.length} Staff
                            </span>
                        </div>
                        ${renderEmployeeCards(filteredUn)}
                    </div>`;
            }
        }

        if (!out) {
            if (shifts.length === 0 && unassigned.length === 0) {
                out = `<div class="text-center py-4 text-muted">No active shifts or employees found for this branch filter.</div>`;
            } else {
                out = `<div class="text-center py-4 text-muted">No shift or employee matches "${escShiftHtml(q)}".</div>`;
            }
        }

        body.innerHTML = out;
    }

    async function loadShiftWiseData() {
        const body = document.getElementById('shiftWiseModalBody');
        if (body) {
            body.innerHTML = '<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Loading shift-wise employees...</div>';
        }
        try {
            const res = await fetch('<?= base_url('executive-shift-employees') ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!res.ok || !json || json.status !== 'success') {
                if (body) body.innerHTML = '<div class="text-center py-4 text-danger">Unable to load shift-wise employees.</div>';
                return;
            }
            shiftWisePayload = json.data || { shifts: [], unassigned_employees: [] };
            renderShiftModalContent();
        } catch (err) {
            if (body) body.innerHTML = `<div class="text-center py-4 text-danger">${escShiftHtml(err.message || 'Network error loading shifts.')}</div>`;
        }
    }

    window.openShiftWiseEmployeesModal = function() {
        selectedShiftFilter = 'all';
        const searchEl = document.getElementById('shiftWiseSearchInput');
        if (searchEl) searchEl.value = '';
        showShiftModal();
        loadShiftWiseData();
    };

    document.addEventListener('DOMContentLoaded', function() {
        const searchEl = document.getElementById('shiftWiseSearchInput');
        if (searchEl) searchEl.addEventListener('input', renderShiftModalContent);
        const refreshEl = document.getElementById('shiftWiseRefreshBtn');
        if (refreshEl) refreshEl.addEventListener('click', loadShiftWiseData);
        document.querySelectorAll('.js-close-shift-modal').forEach(btn => {
            btn.addEventListener('click', hideShiftModal);
        });
        const cardEl = document.getElementById('exec-shift-wise-card');
        if (cardEl) {
            cardEl.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    window.openShiftWiseEmployeesModal();
                }
            });
        }
    });
})();
</script>
<?= $this->endSection(); ?>
