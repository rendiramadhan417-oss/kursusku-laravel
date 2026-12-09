<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================
           GLOBAL KURSUSKU
        ===================================== */

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            background: #080b18;
            color: #e5e7eb;
            font-family: Arial, Helvetica, sans-serif;
        }

        .kursusku-main {
            width: 100%;
            min-height: calc(100vh - 82px);
            background: #080b18;
        }

        .kursusku-main-default {
            width: 100%;
            max-width: 1350px;
            margin: 0 auto;
            padding: 35px 24px;
        }

        .kursusku-main-profile {
            width: 100%;
            padding: 1px 0 25px;
        }

        .kursusku-main-auth {
            width: 100%;
            padding: 0;
        }

        /* =====================================
           DASHBOARD
        ===================================== */

        .dashboard-page {
            width: 100%;
            padding: 10px 0 30px;
            color: #e5e7eb;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .dashboard-header h1 {
            color: #ffffff !important;
            font-size: 28px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .dashboard-header p {
            color: #cbd5e1 !important;
            margin: 0;
            font-size: 14px;
        }

        .dashboard-date {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 10px;
            padding: 10px 15px;
            color: #e5e7eb !important;
            font-size: 13px;
        }

        .dashboard-welcome {
            background: linear-gradient(120deg, #673ab7, #2962ff);
            border-radius: 16px;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .dashboard-welcome h2 {
            color: #ffffff !important;
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .dashboard-welcome p {
            color: #e0e7ff !important;
            margin: 0;
            font-size: 14px;
        }

        .dashboard-role {
            background: rgba(255,255,255,.2);
            color: #ffffff !important;
            border: 1px solid rgba(255,255,255,.35);
            padding: 9px 18px;
            border-radius: 30px;
            font-weight: 600;
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .dashboard-card {
            background: #111827;
            border: 1px solid #293548;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .dashboard-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
        }

        .dashboard-icon.purple { background: #3b286b; }
        .dashboard-icon.blue { background: #183b68; }
        .dashboard-icon.pink { background: #64264c; }
        .dashboard-icon.green { background: #174c3c; }

        .dashboard-card p {
            color: #cbd5e1 !important;
            font-size: 13px;
            margin: 0 0 5px;
        }

        .dashboard-card h2 {
            color: #ffffff !important;
            font-size: 27px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .dashboard-card span {
            color: #9ca3af !important;
            font-size: 12px;
        }

        .dashboard-content,
        .dashboard-shortcuts {
            background: #111827;
            border: 1px solid #293548;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .dashboard-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .dashboard-section-header h2,
        .dashboard-shortcuts h2 {
            color: #ffffff !important;
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .dashboard-section-header p {
            color: #9ca3af !important;
            margin: 0;
            font-size: 13px;
        }

        .dashboard-link {
            color: #a5b4fc !important;
            text-decoration: none;
            font-weight: 600;
        }

        .dashboard-link:hover {
            color: #ffffff !important;
        }

        .dashboard-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        .dashboard-table th {
            background: #1e293b;
            color: #c7d2fe !important;
            padding: 13px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        .dashboard-table td {
            color: #e5e7eb !important;
            border-bottom: 1px solid #293548;
            padding: 14px 13px;
            font-size: 13px;
        }

        .dashboard-table tbody tr:hover {
            background: #1a2638;
        }

        .dashboard-status {
            display: inline-block;
            background: #173f35;
            color: #6ee7b7 !important;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .dashboard-empty {
            text-align: center;
            color: #9ca3af !important;
            padding: 25px !important;
        }

        .dashboard-shortcut-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
        }

        .dashboard-shortcut-list a {
            display: inline-block;
            background: #1f2937;
            border: 1px solid #374151;
            color: #e5e7eb !important;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 9px;
            transition: .2s;
        }

        .dashboard-shortcut-list a:hover {
            background: #3730a3;
            color: #ffffff !important;
            border-color: #6366f1;
        }

        /* =====================================
           HALAMAN COURSE
        ===================================== */

        .course-page {
            width: 100%;
            padding: 10px 0;
            color: #e5e7eb;
        }

        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .course-label {
            display: inline-block;
            color: #818cf8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .course-heading h2 {
            color: #ffffff !important;
            font-size: 30px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .course-heading p {
            color: #cbd5e1 !important;
            font-size: 14px;
            margin: 0;
        }

        .course-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(100deg, #673ab7, #2962ff);
            color: #ffffff !important;
            text-decoration: none;
            border: none;
            border-radius: 9px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
            white-space: nowrap;
        }

        .course-add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(80,80,255,.3);
        }

        .course-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px;
            background: #111827;
            border: 1px solid #273449;
            border-radius: 14px;
            transition: .3s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            border-color: #6366f1;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
            font-weight: bold;
        }

        .summary-icon.purple {
            color: #c4b5fd;
            background: #312e81;
        }

        .summary-icon.blue {
            color: #93c5fd;
            background: #1e3a8a;
        }

        .summary-icon.violet {
            color: #ddd6fe;
            background: #4c1d95;
        }

        .summary-card span {
            color: #cbd5e1 !important;
            font-size: 13px;
        }

        .summary-card h3 {
            color: #ffffff !important;
            font-size: 25px;
            font-weight: 750;
            margin: 5px 0 0;
        }

        .course-panel {
            background: #111827;
            border: 1px solid #273449;
            border-radius: 15px;
            padding: 24px;
            overflow: hidden;
        }

        .course-panel-header {
            margin-bottom: 22px;
        }

        .course-panel-header h5 {
            color: #ffffff !important;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .course-panel-header p {
            color: #cbd5e1 !important;
            font-size: 13px;
            margin: 0;
        }

        .course-filter {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .course-search {
            flex: 1;
            min-width: 220px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 14px;
            background: #080f1f;
            border: 1px solid #374151;
            border-radius: 9px;
        }

        .course-search span {
            color: #818cf8;
            font-size: 22px;
        }

        .course-search input {
            width: 100%;
            min-width: 0;
            padding: 12px 0;
            background: transparent;
            border: none;
            outline: none;
            color: #ffffff !important;
            font-size: 13px;
        }

        .course-search input::placeholder {
            color: #9ca3af !important;
        }

        .course-select {
            min-width: 155px;
            padding: 12px;
            background: #080f1f;
            border: 1px solid #374151;
            border-radius: 9px;
            color: #ffffff !important;
            font-size: 13px;
        }

        .course-select option {
            background: #111827;
            color: #ffffff;
        }

        .course-filter-btn,
        .course-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 17px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .course-filter-btn {
            background: linear-gradient(100deg, #673ab7, #2962ff);
            color: #ffffff !important;
            border: none;
        }

        .course-reset-btn {
            background: #1f2937;
            border: 1px solid #374151;
            color: #e5e7eb !important;
        }

        .course-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #273449;
            border-radius: 10px;
        }

        .course-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .course-table thead {
            background: #1e293b;
        }

        .course-table th {
            padding: 16px 13px;
            color: #c7d2fe !important;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid #374151;
        }

        .course-table tbody tr {
            background: #111827;
            transition: .2s;
        }

        .course-table tbody tr:hover {
            background: #1e293b;
        }

        .course-page .course-table tbody td,
        .course-page .course-table tbody td span,
        .course-page .course-table tbody td div {
            color: #e5e7eb !important;
        }

        .course-page .course-table tbody td {
            padding: 16px 13px;
            font-size: 13px;
            border-bottom: 1px solid #273449;
            vertical-align: middle;
        }

        .course-page .course-table .course-code {
            display: inline-block;
            color: #c4b5fd !important;
            background: #312e81;
            border: 1px solid #4338ca;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .course-page .course-table .course-name {
            color: #ffffff !important;
            font-weight: 650;
            margin-bottom: 5px;
        }

        .course-page .course-table .course-description {
            color: #cbd5e1 !important;
            font-size: 11px;
        }

        .course-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-open {
            background: #172554;
            color: #93c5fd !important;
            border: 1px solid #1d4ed8;
        }

        .status-closed {
            background: #3f1d2e;
            color: #fda4af !important;
            border: 1px solid #9f1239;
        }

        .status-draft {
            background: #312e81;
            color: #c4b5fd !important;
            border: 1px solid #5b21b6;
        }

        .course-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .course-actions form {
            margin: 0;
        }

        .course-edit-btn,
        .course-delete-btn {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .course-edit-btn {
            background: #1e3a8a;
            border: 1px solid #2563eb;
            color: #bfdbfe !important;
        }

        .course-delete-btn {
            background: #451a2b;
            border: 1px solid #9f1239;
            color: #fda4af !important;
        }

        .course-empty {
            text-align: center !important;
            padding: 55px 20px !important;
        }

        .course-empty strong {
            display: block;
            color: #ffffff !important;
            font-size: 16px;
        }

        .course-empty p {
            color: #cbd5e1 !important;
            font-size: 13px;
        }

        .empty-icon {
            color: #818cf8;
            font-size: 35px;
            margin-bottom: 10px;
        }

        .course-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 22px;
            color: #cbd5e1 !important;
            font-size: 12px;
        }

        .course-pagination .pagination {
            margin: 0;
            gap: 5px;
        }

        .course-pagination .page-link {
            background: #0b1220;
            color: #c7d2fe !important;
            border: 1px solid #374151;
            border-radius: 7px;
            font-size: 12px;
        }

        .course-pagination .page-item.active .page-link {
            background: linear-gradient(100deg, #673ab7, #2962ff);
            border-color: transparent;
            color: #ffffff !important;
        }

        .course-alert {
            padding: 14px 18px;
            margin-bottom: 22px;
            color: #c7d2fe !important;
            background: #172554;
            border: 1px solid #3730a3;
            border-radius: 10px;
        }

        /* =====================================
           HALAMAN ENROLLMENT
        ===================================== */

        .enrollment-list-page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 10px 0;
            color: #e5e7eb;
        }

        .enrollment-list-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .enrollment-list-heading h2 {
            color: #ffffff !important;
            font-size: 30px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .enrollment-list-heading p {
            color: #cbd5e1 !important;
            font-size: 14px;
            margin: 0;
        }

        .enrollment-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(100deg, #673ab7, #2962ff);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 9px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .enrollment-filter-card,
        .enrollment-stat-card,
        .enrollment-table-card {
            background: #111827;
            border: 1px solid #273449;
            border-radius: 15px;
        }

        .enrollment-filter-card {
            padding: 22px;
            margin-bottom: 22px;
        }

        .enrollment-filter-card label {
            display: block;
            color: #c7d2fe !important;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .enrollment-filter-card .form-control,
        .enrollment-filter-card .form-select {
            min-height: 45px;
            padding: 10px 13px;
            color: #ffffff !important;
            background: #080f1f !important;
            border: 1px solid #374151;
            border-radius: 9px;
            font-size: 13px;
        }

        .enrollment-filter-card .form-control::placeholder {
            color: #9ca3af !important;
        }

        .enrollment-filter-card .form-select option {
            background: #111827;
            color: #ffffff;
        }

        .enrollment-search-btn,
        .enrollment-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .enrollment-search-btn {
            background: linear-gradient(100deg, #673ab7, #2962ff);
            color: #ffffff !important;
            border: none;
        }

        .enrollment-reset-btn {
            background: #1f2937;
            color: #e5e7eb !important;
            border: 1px solid #374151;
            text-decoration: none;
        }

        .enrollment-stat-card {
            padding: 22px;
            margin-bottom: 23px;
        }

        .enrollment-stat-label {
            color: #cbd5e1 !important;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .enrollment-stat-number {
            color: #a5b4fc !important;
            font-size: 29px;
            font-weight: 800;
        }

        .enrollment-table-card {
            overflow: hidden;
        }

        .enrollment-table-header {
            padding: 22px 24px;
            border-bottom: 1px solid #273449;
        }

        .enrollment-table-header h4 {
            color: #ffffff !important;
            font-size: 18px;
            font-weight: 750;
            margin: 0 0 6px;
        }

        .enrollment-table-header p {
            color: #cbd5e1 !important;
            font-size: 13px;
            margin: 0;
        }

        .enrollment-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            margin: 0;
        }

        .enrollment-table thead {
            background: #1e293b;
        }

        .enrollment-table thead th {
            padding: 16px 18px;
            color: #c7d2fe !important;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid #374151;
        }

        .enrollment-table tbody tr {
            background: #111827;
        }

        .enrollment-table tbody td {
            padding: 17px 18px;
            color: #e5e7eb !important;
            font-size: 13px;
            border-bottom: 1px solid #273449;
            vertical-align: middle;
        }

        .enrollment-number {
            width: 38px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #312e81;
            color: #c4b5fd !important;
            border: 1px solid #4338ca;
            border-radius: 8px;
            font-weight: 700;
        }

        .enrollment-person-name {
            color: #ffffff !important;
            font-weight: 650;
        }

        .enrollment-course-name {
            color: #a5b4fc !important;
            font-weight: 650;
        }

        .enrollment-date {
            color: #cbd5e1 !important;
            white-space: nowrap;
        }

        .enrollment-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #172554;
            color: #93c5fd !important;
            border: 1px solid #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .enrollment-empty {
            text-align: center !important;
            padding: 55px 20px !important;
            color: #cbd5e1 !important;
        }

        .enrollment-empty-icon {
            display: block;
            color: #818cf8;
            font-size: 35px;
            margin-bottom: 10px;
        }

        .enrollment-table-footer {
            padding: 16px 22px;
            background: #0b1220;
            border-top: 1px solid #273449;
            color: #cbd5e1 !important;
            font-size: 12px;
        }

        /* =====================================
           FORM TAMBAH / EDIT
        ===================================== */

        .course-create-page,
        .course-edit-page,
        .enrollment-create-page {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            color: #e5e7eb;
        }

        .course-create-page h2,
        .course-edit-page h2,
        .enrollment-create-page h2 {
            color: #ffffff !important;
        }

        .course-create-page .create-card,
        .course-edit-page .edit-card,
        .enrollment-create-page .enrollment-card {
            background: #111827;
            border: 1px solid #273449;
            border-radius: 15px;
        }

        .course-create-page label,
        .course-edit-page label,
        .enrollment-create-page label {
            display: block;
            color: #c7d2fe !important;
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .course-create-page input,
        .course-create-page select,
        .course-create-page textarea,
        .course-edit-page input,
        .course-edit-page select,
        .course-edit-page textarea,
        .enrollment-create-page input,
        .enrollment-create-page select,
        .enrollment-create-page textarea {
            width: 100%;
            color: #ffffff !important;
            background: #080f1f !important;
            border: 1px solid #374151;
            border-radius: 9px;
            padding: 11px 13px;
        }

        .course-create-page select option,
        .course-edit-page select option,
        .enrollment-create-page select option {
            background: #111827;
            color: #ffffff;
        }

        /* =====================================
           ALERT
        ===================================== */

        .alert-success {
            background: #172554 !important;
            color: #bfdbfe !important;
            border: 1px solid #1d4ed8 !important;
        }

        .alert-danger {
            background: #451a2b !important;
            color: #fda4af !important;
            border: 1px solid #9f1239 !important;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1000px) {
            .dashboard-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .kursusku-main-default {
                padding: 22px 14px;
            }

            .course-header,
            .enrollment-list-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .course-heading h2,
            .enrollment-list-heading h2 {
                font-size: 24px;
            }

            .course-summary {
                grid-template-columns: 1fr;
            }

            .course-panel {
                padding: 15px;
            }

            .course-filter {
                align-items: stretch;
                flex-direction: column;
            }

            .course-search,
            .course-select,
            .course-filter-btn,
            .course-reset-btn {
                width: 100%;
            }

            .course-table-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .enrollment-list-page {
                padding: 10px 0;
            }

            .enrollment-add-btn {
                width: 100%;
            }

            .enrollment-filter-card {
                padding: 16px;
            }

            .enrollment-table-header {
                padding: 18px;
            }

            .enrollment-create-page .enrollment-card {
                padding: 17px;
            }

            .dashboard-header,
            .dashboard-welcome,
            .dashboard-section-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 600px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    @if (!request()->routeIs('login', 'password.*'))
        @include('partials.navbar')
    @endif

    <main class="kursusku-main">

        @if (request()->routeIs('login', 'password.*'))
            <div class="kursusku-main-auth">
                @yield('content')
            </div>

        @elseif (request()->routeIs('profile'))
            <div class="kursusku-main-profile">
                @yield('content')
            </div>

        @else
            <div class="kursusku-main-default">
                @yield('content')
            </div>
        @endif

    </main>

</body>
</html>
