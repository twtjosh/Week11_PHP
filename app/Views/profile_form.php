<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #fafafa;
            color: #171717;
            line-height: 1.5;
            min-height: 100vh;
        }

        .header {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            padding: 0 1.5rem;
        }

        .header-inner {
            max-width: 640px;
            margin: 0 auto;
            height: 56px;
            display: flex;
            align-items: center;
        }

        .logo {
            font-size: 0.9375rem;
            font-weight: 600;
            color: #171717;
            text-decoration: none;
        }

        .logo span {
            color: #737373;
            font-weight: 400;
        }

        main {
            max-width: 640px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .page-head {
            margin-bottom: 1.5rem;
        }

        .page-head h1 {
            font-size: 1.375rem;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .page-head p {
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #737373;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #166534;
        }

        .alert svg { flex-shrink: 0; }

        .panel {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            overflow: hidden;
        }

        .panel-body {
            padding: 1.5rem;
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #e5e5e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 600;
            color: #525252;
            flex-shrink: 0;
        }

        .profile-meta h2 {
            font-size: 1rem;
            font-weight: 600;
        }

        .profile-meta p {
            font-size: 0.8125rem;
            color: #737373;
            margin-top: 0.125rem;
        }

        label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #404040;
            margin-bottom: 0.375rem;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.5625rem 0.75rem;
            font-size: 0.9375rem;
            border: 1px solid #d4d4d4;
            border-radius: 6px;
            background: #fff;
            color: #171717;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #a3a3a3;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.06);
        }

        .field-hint {
            font-size: 0.75rem;
            color: #a3a3a3;
            margin-top: 0.375rem;
        }

        .panel-footer {
            padding: 1rem 1.5rem;
            background: #fafafa;
            border-top: 1px solid #f0f0f0;
            display: flex;
            justify-content: flex-end;
        }

        button[type="submit"] {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #fff;
            background: #171717;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.15s;
        }

        button[type="submit"]:hover { background: #404040; }
        button[type="submit"]:active { background: #262626; }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <a class="logo" href="<?= base_url('/') ?>">week11<span> / Account</span></a>
        </div>
    </header>

    <main>
        <div class="page-head">
            <h1>Profile settings</h1>
            <p>Week 11 WebDev Activity.</p>
        </div>

        <?php if ($name !== ''): ?>
            <div class="alert">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <circle cx="8" cy="8" r="7" stroke="#16a34a" stroke-width="1.5"/>
                    <path d="M5 8l2 2 4-4" stroke="#16a34a" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Your changes have been saved.
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('/') ?>">
            <?= csrf_field() ?>

            <div class="panel">
                <div class="panel-body">
                    <div class="profile-row">
                        <div class="avatar">
                            <?= $name !== '' ? esc(strtoupper(mb_substr($name, 0, 1))) : '?' ?>
                        </div>
                        <div class="profile-meta">
                            <h2><?= $name !== '' ? esc($name) : 'Josh Tawat' ?></h2>
                            <p>Member since 2026</p>
                        </div>
                    </div>

                    <label for="name">Display name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= esc($name) ?>"
                        placeholder="e.g. Victor Wembanyama"
                        autocomplete="name"
                    >
                    <p class="field-hint">Just for testing screenshot.s</p>
                </div>

                <div class="panel-footer">
                    <button type="submit">Save changes</button>
                </div>
            </div>
        </form>
    </main>
</body>
</html>
