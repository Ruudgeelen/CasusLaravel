<style>
    :root {
        --bg: #eff6ef;
        --surface: #ffffff;
        --surface-alt: #f7fbf7;
        --text: #233126;
        --muted: #5f7064;
        --line: #c9d8cb;
        --accent: #4c7a50;
        --accent-strong: #365d39;
        --accent-soft: #dceadd;
        --warning-bg: #fff4d6;
        --warning-text: #7a5a00;
        --danger-bg: #fce8e8;
        --danger-text: #8b1d1d;
    }

    body {
        margin: 0;
        background: linear-gradient(180deg, #f3f8f2 0%, #e8f0e6 100%);
        color: var(--text);
        font-family: Georgia, "Times New Roman", serif;
        line-height: 1.5;
    }

    .page-shell {
        width: min(96vw, 1320px);
        margin: 32px auto;
        padding: 24px;
    }

    .page-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(47, 31, 20, 0.08);
        padding: 24px 28px;
        margin-bottom: 20px;
    }

    @media (max-width: 900px) {
        .page-shell {
            width: min(100vw, 100%);
            margin: 20px auto;
            padding: 12px;
        }

        .page-card {
            padding: 16px;
        }
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--accent-strong), var(--accent));
        color: #fff;
        box-shadow: 0 12px 28px rgba(54, 93, 57, 0.22);
    }

    .topbar h1,
    .topbar h2,
    .topbar p {
        margin: 0;
        color: #fff;
    }

    .topbar .muted {
        color: rgba(255, 255, 255, 0.82);
    }

    .topbar .button-link.button-secondary {
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.58);
        box-shadow: none;
    }

    .topbar .button-link.button-secondary:hover {
        background: #fff;
        color: var(--accent-strong);
        border-color: #fff;
    }

    h1, h2, h3 {
        color: var(--accent-strong);
        margin-top: 0;
    }

    hr {
        border: 0;
        border-top: 1px solid var(--line);
        margin: 20px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: var(--surface);
        overflow: hidden;
        border-radius: 12px;
    }

    th, td {
        border: 1px solid var(--line);
        padding: 10px 12px;
        vertical-align: top;
    }

    th {
        background: var(--surface-alt);
        text-align: left;
        color: var(--accent-strong);
    }

    tr:nth-child(even) td {
        background: #fcfaf7;
    }

    form {
        background: var(--surface-alt);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 18px;
    }

    label {
        display: inline-block;
        margin: 8px 0 6px;
        font-weight: 700;
        color: var(--accent-strong);
    }

    input[type="text"],
    input[type="password"],
    input[type="number"],
    input[type="date"],
    select,
    textarea {
        width: min(100%, 520px);
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: #fff;
        color: var(--text);
        font: inherit;
    }

    textarea {
        min-height: 120px;
        resize: vertical;
    }

    input[type="file"] {
        display: block;
        margin-top: 6px;
    }

    button,
    input[type="submit"],
    a.button-link {
        display: inline-block;
        padding: 10px 14px;
        border: 1px solid var(--accent);
        border-radius: 999px;
        background: var(--accent);
        color: #fff;
        text-decoration: none;
        cursor: pointer;
        font: inherit;
    }

    a.button-link.button-secondary {
        background: transparent;
        color: var(--accent-strong);
        border-color: var(--accent);
    }

    a.button-link.button-secondary:hover {
        background: var(--accent-soft);
    }

    .button-danger,
    input[type="submit"].button-danger {
        background: #b24a4a;
        border-color: #b24a4a;
        color: #fff;
    }

    .button-danger:hover,
    input[type="submit"].button-danger:hover {
        background: #943d3d;
        border-color: #943d3d;
    }

    /* Edit button (soft yellow) */
    .button-edit,
    a.button-link.button-edit {
        background: #f6e7b8;
        border-color: #e6cf7a;
        color: #3b2f00;
    }

    .button-edit:hover,
    a.button-link.button-edit:hover {
        background: #efd870;
        border-color: #e0c04a;
        color: #2a2300;
    }

    .button-small {
        padding: 8px 12px;
        font-size: 0.95rem;
    }

    .table-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .table-actions .button-link,
    .table-actions input[type="submit"] {
        margin: 0;
    }

    .table-action-form {
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
        display: inline;
    }

    button:hover,
    input[type="submit"]:hover,
    a.button-link:hover {
        background: var(--accent-strong);
        border-color: var(--accent-strong);
    }

    a {
        color: var(--accent-strong);
    }

    .error {
        margin-top: 6px;
        color: var(--danger-text);
        font-size: 0.95rem;
    }

    .notice {
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid transparent;
        margin-bottom: 16px;
    }

    .notice-warning {
        background: var(--warning-bg);
        color: var(--warning-text);
        border-color: #f1d38b;
    }

    .notice-danger {
        background: var(--danger-bg);
        color: var(--danger-text);
        border-color: #f0b1b1;
    }

    .muted {
        color: var(--muted);
    }

    .page-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .page-actions p {
        margin: 0;
    }

    .section-card {
        background: var(--surface-alt);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 18px;
    }

    .inline-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        padding: 14px;
        margin-bottom: 18px;
        background: transparent;
        border: 1px solid var(--line);
        border-radius: 14px;
    }

    .inline-form label {
        margin: 0;
        white-space: nowrap;
    }

    .inline-form input[type="text"] {
        width: min(100%, 520px);
        flex: 1 1 320px;
    }

    .inline-form .button-link,
    .inline-form button,
    .inline-form input[type="submit"] {
        margin: 0;
    }

    .action-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
    }

    .action-strip .button-link,
    .action-strip input[type="submit"] {
        margin: 0;
    }

    .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: var(--surface);
        margin-bottom: 18px;
    }

    .table-wrap table {
        margin: 0;
        border: 0;
        border-radius: 0;
    }

    .table-wrap th,
    .table-wrap td {
        white-space: nowrap;
    }

    .table-wrap td:last-child,
    .table-wrap th:last-child {
        white-space: normal;
    }

    /* Ensure the first letter of common UI text elements is uppercase */
    h1::first-letter,
    h2::first-letter,
    h3::first-letter,
    p::first-letter,
    label::first-letter,
    th::first-letter,
    td::first-letter,
    a.button-link::first-letter,
    button::first-letter {
        text-transform: uppercase;
    }

    /* Buttons and links: also normalize casing for the full label */
    a.button-link,
    button,
    input[type="submit"] {
        text-transform: none; /* keep words as written, but first letter forced above */
    }
</style>