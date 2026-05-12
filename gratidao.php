<?php
require_once __DIR__ . '/app_storage.php';
require_once __DIR__ . '/app_auth.php';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
date_default_timezone_set('America/Sao_Paulo');

// --- AUTHENTICATION ---
$admin_password = '113010';

if (isset($_GET['logout'])) {
    app_auth_clear('gratidao');
    header('Location: gratidao.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_password'])) {
    if ($_POST['login_password'] === $admin_password) {
        app_auth_set('gratidao', $admin_password);
        
        // Registrar IP do administrador
        $currentIp = $_SERVER['REMOTE_ADDR'];
        app_admin_ip_add($currentIp);

        header('Location: gratidao.php');
        exit;
    } else {
        $error = "Senha incorreta!";
    }
}

if (isset($_GET['dashboard_data']) && !app_auth_check('gratidao', $admin_password)) {
    http_response_code(401);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['ok' => false, 'error' => 'unauthorized']);
    exit;
}

if (!app_auth_check('gratidao', $admin_password)) {
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Administrativo</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
            body {
                font-family: 'Inter', sans-serif;
                min-height: 100vh;
                background:
                    radial-gradient(circle at top left, rgba(59, 130, 246, 0.24), transparent 28%),
                    radial-gradient(circle at top right, rgba(255, 255, 255, 0.08), transparent 24%),
                    linear-gradient(180deg, #0a101b 0%, #05070b 55%, #04060a 100%);
                color: #e5eefb;
            }
        </style>
    </head>
    <body class="flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-5xl grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <div class="rounded-[32px] border border-white/10 bg-white/[0.04] backdrop-blur-xl shadow-2xl p-8 lg:p-12">
                <div class="inline-flex items-center gap-2 rounded-full border border-blue-300/15 bg-blue-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-100">
                    <i class="fas fa-landmark text-[11px]"></i>
                    Acesso Institucional
                </div>
                <h1 class="mt-6 text-4xl font-semibold tracking-[-0.04em] text-white leading-tight">
                    Central Administrativa de Operações e Monitoramento
                </h1>
                <p class="mt-5 max-w-xl text-base leading-7 text-slate-300">
                    Ambiente interno destinado ao acompanhamento de consultas, recebimentos PIX,
                    configurações críticas e métricas operacionais em tempo real.
                </p>
                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                        <div class="text-[11px] uppercase tracking-[0.16em] text-slate-400">Segurança</div>
                        <div class="mt-2 text-sm font-medium text-white">Sessão restrita e autenticada</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                        <div class="text-[11px] uppercase tracking-[0.16em] text-slate-400">Monitoramento</div>
                        <div class="mt-2 text-sm font-medium text-white">Indicadores e histórico operacional</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                        <div class="text-[11px] uppercase tracking-[0.16em] text-slate-400">Ambiente</div>
                        <div class="mt-2 text-sm font-medium text-white">Uso administrativo interno</div>
                    </div>
                </div>
            </div>
            <div class="rounded-[32px] border border-white/10 bg-slate-950/85 backdrop-blur-xl shadow-[0_30px_80px_rgba(0,0,0,0.45)] p-8 lg:p-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="h-14 w-14 rounded-2xl border border-white/10 bg-white/[0.04] flex items-center justify-center">
                        <i class="fas fa-shield-halved text-slate-100 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase tracking-[0.18em] text-slate-400">Login Administrativo</div>
                        <h2 class="text-2xl font-semibold tracking-tight text-white">Autenticação do Painel</h2>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                <div class="mb-5 rounded-2xl border border-red-400/20 bg-red-900/20 px-4 py-3 text-sm text-red-200">
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-200">Senha de acesso</label>
                        <div class="flex overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04]">
                            <span class="inline-flex min-w-[56px] items-center justify-center text-slate-400">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="login_password" required
                                class="w-full bg-transparent px-4 py-4 text-white outline-none placeholder:text-slate-500"
                                placeholder="Digite a credencial administrativa">
                        </div>
                    </div>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-blue-300/30 bg-gradient-to-b from-blue-400 to-blue-600 px-4 py-4 text-sm font-semibold text-white shadow-[0_16px_36px_rgba(37,99,235,0.32)] transition hover:brightness-110">
                        <i class="fas fa-arrow-right-to-bracket"></i>
                        Acessar Painel
                    </button>
                </form>

                <div class="mt-8 rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-sm text-slate-300">
                    Acesso permitido apenas para administradores autorizados. Toda atividade pode ser monitorada.
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$msg = isset($_GET['msg']) ? (string)$_GET['msg'] : '';

// --- ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_stats']) && $_POST['reset_stats'] === '1') {
        app_list_write('pix_log.json', []);
        app_list_write('search_log.json', []);
        app_click_stats_reset();
        app_list_write('pix_last.json', []);
        header('Location: gratidao.php?msg=' . urlencode('Todos os logs e estatísticas foram limpos.'));
        exit;
    } elseif (isset($_POST['pixKey'])) {
        $pixKey = trim((string)$_POST['pixKey']);
        $apiCookie = isset($_POST['apiCookie']) ? trim((string)$_POST['apiCookie']) : '';
        
        if ($pixKey !== '') {
            app_config_write('pix_config.json', $pixKey, $apiCookie);
            app_panel_config_set('gratidao', $pixKey, $apiCookie, app_now_iso());
            header('Location: gratidao.php?msg=' . urlencode('Configurações atualizadas com sucesso.'));
            exit;
        } else {
            header('Location: gratidao.php?msg=' . urlencode('Chave PIX inválida.'));
            exit;
        }
    }
}

// --- DATA LOADING ---
$currentKey = '';
$currentCookie = '';
$cfg = app_config_read('pix_config.json');
$cfgCookie = app_panel_config_get('gratidao');
$cfgStorageTs = strtotime($cfg['updated_at'] ?: '1970-01-01 00:00:00') ?: 0;
$cfgCookieTs = strtotime($cfgCookie['updated_at'] ?: '1970-01-01 00:00:00') ?: 0;
if ($cfgCookieTs > $cfgStorageTs) {
    $cfg = $cfgCookie;
}

if ($cfg['pixKey'] !== '') {
    $currentKey = $cfg['pixKey'];
}
if ($cfg['apiCookie'] !== '') {
    $currentCookie = $cfg['apiCookie'];
}

$pixEntries = app_list_read('pix_log.json');
usort($pixEntries, function($a, $b) {
    return strtotime($b['ts'] ?? 0) - strtotime($a['ts'] ?? 0);
});

$searchEntries = app_list_read('search_log.json');
usort($searchEntries, function($a, $b) {
    return strtotime($b['ts'] ?? 0) - strtotime($a['ts'] ?? 0);
});

$clickStats = app_click_stats_read();
$pixLatestTs = isset($pixEntries[0]['ts']) ? (string)$pixEntries[0]['ts'] : '';
$searchLatestTs = isset($searchEntries[0]['ts']) ? (string)$searchEntries[0]['ts'] : '';

// --- HELPER FUNCTIONS ---
function parse_ua($ua) {
    $device = 'Desktop';
    $icon = '💻'; // Desktop icon
    
    if (preg_match('/(android|iphone|ipad|mobile)/i', $ua)) {
        $device = 'Celular';
        $icon = '📱'; // Mobile icon
    } elseif (preg_match('/tablet/i', $ua)) {
        $device = 'Tablet';
        $icon = '📱';
    }

    $browser = 'Desconhecido';
    if (preg_match('/chrome/i', $ua) && !preg_match('/edge/i', $ua)) $browser = 'Chrome';
    elseif (preg_match('/firefox/i', $ua)) $browser = 'Firefox';
    elseif (preg_match('/safari/i', $ua) && !preg_match('/chrome/i', $ua)) $browser = 'Safari';
    elseif (preg_match('/edge/i', $ua)) $browser = 'Edge';
    elseif (preg_match('/opera|opr/i', $ua)) $browser = 'Opera';
    elseif (preg_match('/msie|trident/i', $ua)) $browser = 'IE';

    return ['type' => $device, 'browser' => $browser, 'icon' => $icon];
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $weeks = intdiv($diff->d, 7);
    $days = $diff->d % 7;

    $parts = [
        'y' => ['label' => 'ano', 'value' => $diff->y],
        'm' => ['label' => 'mês', 'value' => $diff->m],
        'w' => ['label' => 'semana', 'value' => $weeks],
        'd' => ['label' => 'dia', 'value' => $days],
        'h' => ['label' => 'hora', 'value' => $diff->h],
        'i' => ['label' => 'minuto', 'value' => $diff->i],
        's' => ['label' => 'segundo', 'value' => $diff->s],
    ];

    $string = [];
    foreach ($parts as $part) {
        if ($part['value']) {
            $string[] = $part['value'] . ' ' . $part['label'] . ($part['value'] > 1 ? 's' : '');
        }
    }

    if (!$full) {
        $string = array_slice($string, 0, 1);
    }

    return $string ? implode(', ', $string) . ' atrás' : 'agora mesmo';
}

function pix_entry_view_model(array $pix) {
    $timestamp = $pix['ts'] ?? app_now_iso();
    $uaInfo = parse_ua($pix['ua'] ?? '');
    $descricao = trim((string)($pix['descricao'] ?? ''));

    return [
        'date' => date('d/m/Y', strtotime($timestamp)),
        'time' => date('H:i:s', strtotime($timestamp)),
        'placa' => (string)($pix['placa'] ?? 'N/A'),
        'renavam' => (string)($pix['renavam'] ?? 'Renavam N/A'),
        'descricao' => $descricao,
        'descricao_short' => $descricao !== '' ? mb_substr($descricao, 0, 20, 'UTF-8') : '',
        'valor_brl' => (string)($pix['valor_brl'] ?? 'R$ 0,00'),
        'ip' => (string)($pix['ip'] ?? 'N/A'),
        'ua_icon' => $uaInfo['icon'],
        'ua_type' => $uaInfo['type'],
        'ua_browser' => $uaInfo['browser'],
    ];
}

function search_entry_view_model(array $search) {
    $timestamp = $search['ts'] ?? app_now_iso();
    $uaInfo = parse_ua($search['ua'] ?? '');

    return [
        'elapsed' => time_elapsed_string($timestamp),
        'date_short' => date('d/m H:i', strtotime($timestamp)),
        'plate' => (string)($search['plate'] ?? '-'),
        'renavam' => (string)($search['renavam'] ?? '-'),
        'ip' => (string)($search['ip'] ?? 'N/A'),
        'ua_icon' => $uaInfo['icon'],
        'ua_type' => $uaInfo['type'],
        'ua_browser' => $uaInfo['browser'],
    ];
}

// Stats Calculation
$totalPixValue = 0;
foreach ($pixEntries as $p) $totalPixValue += ($p['valor'] ?? 0);

$uniqueIps = [];
foreach ($searchEntries as $s) if (isset($s['ip'])) $uniqueIps[$s['ip']] = true;
foreach ($pixEntries as $p) if (isset($p['ip'])) $uniqueIps[$p['ip']] = true;
$totalUniqueVisitors = count($uniqueIps);

if (isset($_GET['dashboard_data'])) {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'ok' => true,
        'stats' => [
            'totalPixValue' => number_format($totalPixValue, 2, ',', '.'),
            'pixCount' => count($pixEntries),
            'searchCount' => count($searchEntries),
            'uniqueVisitors' => $totalUniqueVisitors,
            'enterClicks' => (int)($clickStats['enter_clicks'] ?? 0),
            'consultarClicks' => (int)($clickStats['consultar_clicks'] ?? 0),
        ],
        'config' => [
            'pixKey' => $currentKey,
            'apiCookie' => $currentCookie,
            'updated_at' => (string)($cfg['updated_at'] ?? ''),
        ],
        'pixEntries' => array_map('pix_entry_view_model', $pixEntries),
        'searchEntries' => array_map('search_entry_view_model', $searchEntries),
        'meta' => [
            'configUpdatedAt' => (string)($cfg['updated_at'] ?? ''),
            'clickStatsUpdatedAt' => (string)($clickStats['updated_at'] ?? ''),
            'resetAt' => (string)($clickStats['reset_at'] ?? ''),
            'pixLatestTs' => $pixLatestTs,
            'searchLatestTs' => $searchLatestTs,
        ],
        'updatedAt' => app_now_iso(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrativo - Detran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        :root {
            --bg: #05070b;
            --bg-soft: #0b1220;
            --panel: rgba(10, 15, 26, 0.82);
            --panel-strong: rgba(7, 11, 20, 0.94);
            --panel-border: rgba(255, 255, 255, 0.1);
            --muted: #94a3b8;
            --text: #e5eefb;
            --text-soft: #cbd5e1;
            --brand: #d9e6ff;
            --accent: #8fb8ff;
            --accent-strong: #3b82f6;
            --success-bg: rgba(34, 197, 94, 0.12);
            --success-text: #86efac;
            --danger-bg: rgba(239, 68, 68, 0.12);
            --danger-text: #fca5a5;
            --shadow-xl: 0 30px 80px rgba(0, 0, 0, 0.45);
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.22), transparent 28%),
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.08), transparent 24%),
                linear-gradient(180deg, #0a101b 0%, #05070b 55%, #04060a 100%);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .gov-shell {
            position: relative;
            isolation: isolate;
        }

        .gov-shell::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: linear-gradient(to bottom, rgba(255,255,255,0.35), transparent 80%);
            z-index: -1;
        }

        .gov-topbar {
            background: rgba(5, 7, 11, 0.82);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.32);
        }

        .gov-panel {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.82), rgba(8, 13, 24, 0.94));
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            box-shadow: var(--shadow-xl);
            backdrop-filter: blur(18px);
        }

        .gov-panel-soft {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.02));
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
        }

        .gov-stat-card {
            background: linear-gradient(180deg, rgba(12, 18, 32, 0.92), rgba(8, 12, 21, 0.96));
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 22px;
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.32);
        }

        .gov-eyebrow {
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #9fb8df;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .gov-hero-title {
            font-size: clamp(2rem, 3vw, 3.2rem);
            line-height: 1.02;
            font-weight: 700;
            letter-spacing: -0.04em;
            color: #f8fbff;
        }

        .gov-muted { color: var(--muted); }
        .gov-text-soft { color: var(--text-soft); }

        .gov-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-soft);
            font-size: 0.76rem;
            font-weight: 500;
        }

        .gov-chip-strong {
            background: linear-gradient(180deg, rgba(59, 130, 246, 0.22), rgba(37, 99, 235, 0.1));
            border-color: rgba(96, 165, 250, 0.28);
            color: #dbeafe;
        }

        .gov-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            border-radius: 14px;
            padding: 0.85rem 1rem;
            font-weight: 600;
            transition: 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
            color: #f8fbff;
        }

        .gov-button:hover {
            transform: translateY(-1px);
            border-color: rgba(143, 184, 255, 0.45);
            background: linear-gradient(180deg, rgba(59, 130, 246, 0.18), rgba(255,255,255,0.05));
        }

        .gov-button-primary {
            background: linear-gradient(180deg, rgba(96, 165, 250, 0.9), rgba(37, 99, 235, 0.88));
            border-color: rgba(147, 197, 253, 0.45);
            color: white;
            box-shadow: 0 16px 36px rgba(37, 99, 235, 0.32);
        }

        .gov-button-primary:hover {
            background: linear-gradient(180deg, rgba(125, 183, 255, 0.98), rgba(37, 99, 235, 0.94));
        }

        .gov-button-danger {
            background: linear-gradient(180deg, rgba(127, 29, 29, 0.44), rgba(69, 10, 10, 0.45));
            border-color: rgba(248, 113, 113, 0.24);
            color: #fee2e2;
        }

        .gov-button-danger:hover {
            border-color: rgba(252, 165, 165, 0.42);
            background: linear-gradient(180deg, rgba(153, 27, 27, 0.52), rgba(69, 10, 10, 0.52));
        }

        .gov-input-wrap {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.04);
        }

        .gov-input-icon {
            background: rgba(255, 255, 255, 0.04);
            color: #9fb8df;
            min-width: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .gov-input {
            background: transparent;
            border: 0;
            color: #f8fbff;
            width: 100%;
            padding: 0.95rem 1rem;
            outline: none;
        }

        .gov-input::placeholder {
            color: #6b7b95;
        }

        .gov-table thead {
            background: rgba(255, 255, 255, 0.03);
        }

        .gov-table thead th {
            color: #8ea0bb;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .gov-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .table-row-hover:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .status-badge {
            padding: 0.32rem 0.7rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .badge-success {
            background: var(--success-bg);
            color: var(--success-text);
            border-color: rgba(74, 222, 128, 0.22);
        }

        .badge-blue {
            background: rgba(59, 130, 246, 0.14);
            color: #bfdbfe;
            border-color: rgba(96, 165, 250, 0.22);
        }

        .gov-alert-success,
        .gov-alert-error {
            border-radius: 18px;
            padding: 1rem 1.2rem;
            border: 1px solid;
            backdrop-filter: blur(14px);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.22);
        }

        .gov-alert-success {
            background: rgba(22, 101, 52, 0.16);
            color: #bbf7d0;
            border-color: rgba(74, 222, 128, 0.18);
        }

        .gov-alert-error {
            background: rgba(127, 29, 29, 0.18);
            color: #fecaca;
            border-color: rgba(248, 113, 113, 0.18);
        }

        .gov-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
        }

        @media (max-width: 767px) {
            .gov-panel,
            .gov-stat-card {
                border-radius: 20px;
            }

            .gov-hero-title {
                font-size: 1.85rem;
            }

            .gov-table {
                min-width: 680px;
            }

            .gov-table thead th,
            .gov-table tbody td {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .gov-input {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            .gov-chip {
                width: 100%;
                justify-content: center;
            }

            .gov-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="min-h-screen gov-shell flex flex-col">
    <nav class="gov-topbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 py-5 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-2xl border border-white/10 bg-white/5 flex items-center justify-center shadow-2xl">
                        <i class="fas fa-landmark text-slate-100 text-lg"></i>
                    </div>
                    <div>
                        <div class="gov-eyebrow">Painel Admin</div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="gov-chip">
                        <i class="fas fa-shield-check"></i>
                        Ambiente Restrito
                    </div>
                    <div class="gov-chip">
                        <i class="fas fa-clock"></i>
                        <?php echo date('d/m/Y H:i'); ?>
                    </div>
                    <a href="?logout=1" class="gov-button text-sm">
                        <i class="fas fa-arrow-right-from-bracket"></i>
                        Encerrar Sessão
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
  
        
        <?php if ($msg): ?>
            <div class="mb-6 <?php echo strpos($msg, 'sucesso') !== false || strpos($msg, 'limpos') !== false ? 'gov-alert-success' : 'gov-alert-error'; ?> flex items-center">
                <i class="fas <?php echo strpos($msg, 'sucesso') !== false || strpos($msg, 'limpos') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-3 text-lg"></i>
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="gov-stat-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="gov-eyebrow mb-2">Total PIX Gerado</p>
                        <p id="stat-total-pix-value" class="text-3xl font-semibold text-white tracking-tight">R$ <?php echo number_format($totalPixValue, 2, ',', '.'); ?></p>
                    </div>
                    <div class="h-12 w-12 rounded-2xl bg-blue-500/10 border border-blue-300/10 flex items-center justify-center text-blue-200">
                        <i class="fas fa-dollar-sign text-xl"></i>
                    </div>
                </div>
                <div class="mt-6 text-sm gov-text-soft">
                    <span id="stat-total-pix-count" class="text-emerald-300 font-semibold"><i class="fas fa-arrow-trend-up mr-1"></i><?php echo count($pixEntries); ?></span> transações registradas
                </div>
            </div>

            <div class="gov-stat-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="gov-eyebrow mb-2">Buscas Realizadas</p>
                        <p id="stat-search-count" class="text-3xl font-semibold text-white tracking-tight"><?php echo count($searchEntries); ?></p>
                    </div>
                    <div class="h-12 w-12 rounded-2xl bg-emerald-500/10 border border-emerald-300/10 flex items-center justify-center text-emerald-200">
                        <i class="fas fa-search text-xl"></i>
                    </div>
                </div>
                <div class="mt-6 text-sm gov-text-soft">
                    Consultas de placa/renavam
                </div>
            </div>

            <div class="gov-stat-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="gov-eyebrow mb-2">Visitantes Únicos</p>
                        <p id="stat-unique-visitors" class="text-3xl font-semibold text-white tracking-tight"><?php echo $totalUniqueVisitors; ?></p>
                    </div>
                    <div class="h-12 w-12 rounded-2xl bg-violet-500/10 border border-violet-300/10 flex items-center justify-center text-violet-200">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                </div>
                <div class="mt-6 text-sm gov-text-soft">
                    Baseado em IP
                </div>
            </div>

            <div class="gov-stat-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="gov-eyebrow mb-2">Acessos à Página</p>
                        <p id="stat-enter-clicks" class="text-3xl font-semibold text-white tracking-tight"><?php echo $clickStats['enter_clicks'] ?? 0; ?></p>
                    </div>
                    <div class="h-12 w-12 rounded-2xl bg-amber-500/10 border border-amber-300/10 flex items-center justify-center text-amber-200">
                        <i class="fas fa-mouse-pointer text-xl"></i>
                    </div>
                </div>
                <div class="mt-6 text-sm gov-text-soft">
                    Cliques em "Consultar": <b id="stat-consultar-clicks" class="text-white"><?php echo $clickStats['consultar_clicks'] ?? 0; ?></b>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="gov-panel overflow-hidden">
                    <div class="px-6 py-5 border-b border-white/10 flex justify-between items-center bg-white/[0.03]">
                        <div>
                            <div class="gov-eyebrow mb-1">Monitoramento Financeiro</div>
                            <h3 class="font-semibold text-white text-lg"><i class="fas fa-receipt mr-2 text-blue-200"></i>Últimos PIX Gerados</h3>
                        </div>
                        <span id="pix-count-badge" class="status-badge badge-blue"><?php echo count($pixEntries); ?> registros</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="gov-table w-full text-sm text-left">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3">Data</th>
                                    <th class="px-6 py-3">Veículo</th>
                                    <th class="px-6 py-3">Valor</th>
                                    <th class="px-6 py-3">IP / Dispositivo</th>
                                </tr>
                            </thead>
                            <tbody id="pix-table-body">
                                <?php if (empty($pixEntries)): ?>
                                    <tr><td colspan="4" class="px-6 py-8 text-center gov-muted">Nenhum registro encontrado.</td></tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($pixEntries, 0, 20) as $pix): 
                                        $pixView = pix_entry_view_model($pix);
                                    ?>
                                    <tr class="table-row-hover transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-white"><?php echo htmlspecialchars($pixView['date']); ?></div>
                                            <div class="text-xs gov-muted"><?php echo htmlspecialchars($pixView['time']); ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-white"><?php echo htmlspecialchars($pixView['placa']); ?></div>
                                            <div class="text-xs gov-muted"><?php echo htmlspecialchars($pixView['renavam']); ?></div>
                                            <div class="text-xs text-slate-500 mt-1"><?php echo htmlspecialchars($pixView['descricao_short']); ?><?php echo $pixView['descricao'] !== '' ? '...' : ''; ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="status-badge badge-success">
                                                <?php echo htmlspecialchars($pixView['valor_brl']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-mono text-xs bg-white/5 border border-white/10 px-2 py-1 rounded-full text-slate-200"><?php echo htmlspecialchars($pixView['ip']); ?></span>
                                            </div>
                                            <div class="text-xs gov-muted flex items-center gap-1">
                                                <span><?php echo htmlspecialchars($pixView['ua_icon']); ?></span>
                                                <span><?php echo htmlspecialchars($pixView['ua_type']); ?></span>
                                                <span class="text-slate-600">|</span>
                                                <span><?php echo htmlspecialchars($pixView['ua_browser']); ?></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div id="pix-toggle-wrap" class="px-6 py-4 bg-white/[0.03] border-t border-white/10 text-center <?php echo count($pixEntries) > 20 ? '' : 'hidden'; ?>">
                        <button id="toggle-pix-records" type="button" class="text-sm text-blue-200 font-medium hover:text-white transition-colors">Ver todos os registros</button>
                    </div>
                </div>

                <div class="gov-panel overflow-hidden">
                    <div class="px-6 py-5 border-b border-white/10 flex justify-between items-center bg-white/[0.03]">
                        <div>
                            <div class="gov-eyebrow mb-1">Atividade Operacional</div>
                            <h3 class="font-semibold text-white text-lg"><i class="fas fa-search mr-2 text-emerald-200"></i>Histórico de Buscas</h3>
                        </div>
                        <span id="search-count-badge" class="status-badge badge-blue"><?php echo count($searchEntries); ?> registros</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="gov-table w-full text-sm text-left">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3">Tempo</th>
                                    <th class="px-6 py-3">Consulta</th>
                                    <th class="px-6 py-3">IP / Navegador</th>
                                </tr>
                            </thead>
                            <tbody id="search-table-body">
                                <?php if (empty($searchEntries)): ?>
                                    <tr><td colspan="3" class="px-6 py-8 text-center gov-muted">Nenhuma busca registrada ainda.</td></tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($searchEntries, 0, 20) as $search): 
                                        $searchView = search_entry_view_model($search);
                                    ?>
                                    <tr class="table-row-hover transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-white"><?php echo htmlspecialchars($searchView['elapsed']); ?></div>
                                            <div class="text-xs text-slate-500"><?php echo htmlspecialchars($searchView['date_short']); ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="bg-white/5 border border-white/10 p-2 rounded-2xl text-center min-w-[88px]">
                                                    <div class="text-xs gov-muted uppercase">Placa</div>
                                                    <div class="font-bold text-white"><?php echo htmlspecialchars($searchView['plate']); ?></div>
                                                </div>
                                                <div class="text-xs gov-muted">
                                                    <div>Renavam: <span class="font-mono text-slate-200"><?php echo htmlspecialchars($searchView['renavam']); ?></span></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="font-mono text-xs bg-white/5 border border-white/10 px-2 py-1 rounded-full text-slate-200"><?php echo htmlspecialchars($searchView['ip']); ?></span>
                                            </div>
                                            <div class="text-xs gov-muted flex items-center gap-1">
                                                <span title="<?php echo htmlspecialchars($searchView['ua_type']); ?>"><?php echo htmlspecialchars($searchView['ua_icon']); ?></span>
                                                <span><?php echo htmlspecialchars($searchView['ua_browser']); ?></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div id="search-toggle-wrap" class="px-6 py-4 bg-white/[0.03] border-t border-white/10 text-center <?php echo count($searchEntries) > 20 ? '' : 'hidden'; ?>">
                        <button id="toggle-search-records" type="button" class="text-sm text-blue-200 font-medium hover:text-white transition-colors">Ver todos os registros</button>
                    </div>
                </div>

            </div>

            <div class="space-y-8">
                <div class="gov-panel p-6">
                    <div class="mb-5">
                        <div class="gov-eyebrow mb-2">Configuração Institucional</div>
                        <h3 class="font-semibold text-white text-lg flex items-center"><i class="fas fa-cog mr-2 text-slate-300"></i>Parâmetros Operacionais</h3>
                    </div>
                    
                    <form id="config-form" method="post" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-200 mb-2">Chave PIX Recebedora</label>
                            <div class="gov-input-wrap flex">
                                <span class="gov-input-icon text-sm">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input id="pix-key-input" type="text" name="pixKey" value="<?php echo htmlspecialchars($currentKey); ?>" class="gov-input" placeholder="CPF, Email, Telefone...">
                            </div>
                            <p class="mt-2 text-xs gov-muted">Destino oficial de recebimento utilizado nas geracoes de pagamento.</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-200 mb-2">Cookie de Sessão (`api.php`)</label>
                            <div class="gov-input-wrap flex">
                                <span class="gov-input-icon text-sm">
                                    <i class="fas fa-cookie-bite"></i>
                                </span>
                                <input id="api-cookie-input" type="text" name="apiCookie" value="<?php echo htmlspecialchars($currentCookie); ?>" class="gov-input" placeholder="Cole aqui o cookie (58cd35face...)">
                            </div>
                            <p class="mt-2 text-xs gov-muted">Sessao de integracao utilizada para comunicacao com o ambiente externo.</p>
                        </div>

                        <button type="submit" class="gov-button gov-button-primary w-full">
                            <i class="fas fa-floppy-disk"></i>
                            Salvar Configurações
                        </button>
                    </form>
                </div>

                <div class="gov-panel p-6">
                    <div class="mb-5">
                        <div class="gov-eyebrow mb-2 text-red-300">Zona Sensível</div>
                        <h3 class="font-semibold text-red-200 text-lg flex items-center"><i class="fas fa-triangle-exclamation mr-2"></i>Limpeza de Registros</h3>
                    </div>
                    <p class="text-sm gov-text-soft mb-4">Esta acao remove registros de buscas, logs de PIX e contadores operacionais. Utilize apenas em procedimentos controlados.</p>
                    
                    <form id="reset-form" method="post" onsubmit="return confirm('Tem certeza absoluta? Todos os dados serão perdidos.');">
                        <input type="hidden" name="reset_stats" value="1">
                        <button type="submit" class="gov-button gov-button-danger w-full">
                            <i class="fas fa-trash-alt"></i>
                            Limpar Todos os Dados
                        </button>
                    </form>
                </div>

                <div class="gov-panel p-6">
                    <div class="mb-5">
                        <div class="gov-eyebrow mb-2">Informações Técnicas</div>
                        <h3 class="font-semibold text-white text-lg">Resumo do Ambiente</h3>
                    </div>
                    <ul class="text-sm space-y-3">
                        <li class="flex justify-between gap-4"><span class="gov-muted">Versão do PHP</span> <span class="font-mono text-slate-100"><?php echo phpversion(); ?></span></li>
                        <li class="flex justify-between gap-4"><span class="gov-muted">Server IP</span> <span class="font-mono text-slate-100"><?php echo $_SERVER['SERVER_ADDR'] ?? 'Localhost'; ?></span></li>
                        <li class="flex justify-between gap-4"><span class="gov-muted">Client IP</span> <span class="font-mono text-slate-100"><?php echo $_SERVER['REMOTE_ADDR']; ?></span></li>
                        <li class="flex justify-between gap-4"><span class="gov-muted">Log PIX Size</span> <span class="font-mono text-slate-100"><?php echo round(app_storage_file_size('pix_log.json') / 1024, 1) . ' KB'; ?></span></li>
                        <li class="flex justify-between gap-4"><span class="gov-muted">Storage</span> <span class="font-mono text-slate-100"><?php echo app_storage_backend_label(); ?></span></li>
                    </ul>
                </div>

            </div>
        </div>
    </main>
</div>

<script>
const initialDashboardPayload = <?php echo json_encode([
    'stats' => [
        'totalPixValue' => number_format($totalPixValue, 2, ',', '.'),
        'pixCount' => count($pixEntries),
        'searchCount' => count($searchEntries),
        'uniqueVisitors' => $totalUniqueVisitors,
        'enterClicks' => (int)($clickStats['enter_clicks'] ?? 0),
        'consultarClicks' => (int)($clickStats['consultar_clicks'] ?? 0),
    ],
    'config' => [
        'pixKey' => $currentKey,
        'apiCookie' => $currentCookie,
        'updated_at' => (string)($cfg['updated_at'] ?? ''),
    ],
    'pixEntries' => array_map('pix_entry_view_model', $pixEntries),
    'searchEntries' => array_map('search_entry_view_model', $searchEntries),
    'meta' => [
        'configUpdatedAt' => (string)($cfg['updated_at'] ?? ''),
        'clickStatsUpdatedAt' => (string)($clickStats['updated_at'] ?? ''),
        'resetAt' => (string)($clickStats['reset_at'] ?? ''),
        'pixLatestTs' => $pixLatestTs,
        'searchLatestTs' => $searchLatestTs,
    ],
    'updatedAt' => app_now_iso(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

const dashboardState = {
    visibleLimit: 20,
    showAllPix: false,
    showAllSearch: false,
    data: initialDashboardPayload,
    isRefreshing: false
};

function toTimestamp(value) {
    const ts = Date.parse(String(value || ''));
    return Number.isFinite(ts) ? ts : 0;
}

function toInt(value) {
    const number = Number.parseInt(value, 10);
    return Number.isFinite(number) ? number : 0;
}

function normalizeDashboardData(data) {
    const stats = data && typeof data === 'object' && data.stats && typeof data.stats === 'object' ? data.stats : {};
    const config = data && typeof data === 'object' && data.config && typeof data.config === 'object' ? data.config : {};
    const meta = data && typeof data === 'object' && data.meta && typeof data.meta === 'object' ? data.meta : {};

    return {
        stats: {
            totalPixValue: String(stats.totalPixValue || '0,00'),
            pixCount: toInt(stats.pixCount),
            searchCount: toInt(stats.searchCount),
            uniqueVisitors: toInt(stats.uniqueVisitors),
            enterClicks: toInt(stats.enterClicks),
            consultarClicks: toInt(stats.consultarClicks)
        },
        config: {
            pixKey: String(config.pixKey || ''),
            apiCookie: String(config.apiCookie || ''),
            updated_at: String(config.updated_at || meta.configUpdatedAt || '')
        },
        pixEntries: Array.isArray(data?.pixEntries) ? data.pixEntries : [],
        searchEntries: Array.isArray(data?.searchEntries) ? data.searchEntries : [],
        meta: {
            configUpdatedAt: String(meta.configUpdatedAt || config.updated_at || ''),
            clickStatsUpdatedAt: String(meta.clickStatsUpdatedAt || ''),
            resetAt: String(meta.resetAt || ''),
            pixLatestTs: String(meta.pixLatestTs || ''),
            searchLatestTs: String(meta.searchLatestTs || '')
        },
        updatedAt: String(data?.updatedAt || '')
    };
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderPixRow(item) {
    const descricao = item.descricao_short ? `${escapeHtml(item.descricao_short)}${item.descricao ? '...' : ''}` : '';
    return `
        <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
                <div class="font-medium text-white">${escapeHtml(item.date)}</div>
                <div class="text-xs gov-muted">${escapeHtml(item.time)}</div>
            </td>
            <td class="px-6 py-4">
                <div class="font-medium text-white">${escapeHtml(item.placa)}</div>
                <div class="text-xs gov-muted">${escapeHtml(item.renavam)}</div>
                <div class="text-xs text-slate-500 mt-1">${descricao}</div>
            </td>
            <td class="px-6 py-4">
                <span class="status-badge badge-success">${escapeHtml(item.valor_brl)}</span>
            </td>
            <td class="px-6 py-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-mono text-xs bg-white/5 border border-white/10 px-2 py-1 rounded-full text-slate-200">${escapeHtml(item.ip)}</span>
                </div>
                <div class="text-xs gov-muted flex items-center gap-1">
                    <span>${escapeHtml(item.ua_icon)}</span>
                    <span>${escapeHtml(item.ua_type)}</span>
                    <span class="text-slate-600">|</span>
                    <span>${escapeHtml(item.ua_browser)}</span>
                </div>
            </td>
        </tr>
    `;
}

function renderSearchRow(item) {
    return `
        <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-white">${escapeHtml(item.elapsed)}</div>
                <div class="text-xs text-slate-500">${escapeHtml(item.date_short)}</div>
            </td>
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="bg-white/5 border border-white/10 p-2 rounded-2xl text-center min-w-[88px]">
                        <div class="text-xs gov-muted uppercase">Placa</div>
                        <div class="font-bold text-white">${escapeHtml(item.plate)}</div>
                    </div>
                    <div class="text-xs gov-muted">
                        <div>Renavam: <span class="font-mono text-slate-200">${escapeHtml(item.renavam)}</span></div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-mono text-xs bg-white/5 border border-white/10 px-2 py-1 rounded-full text-slate-200">${escapeHtml(item.ip)}</span>
                </div>
                <div class="text-xs gov-muted flex items-center gap-1">
                    <span title="${escapeHtml(item.ua_type)}">${escapeHtml(item.ua_icon)}</span>
                    <span>${escapeHtml(item.ua_browser)}</span>
                </div>
            </td>
        </tr>
    `;
}

function renderList(list, tbodyId, renderer, emptyMessage, showAll) {
    const tbody = document.getElementById(tbodyId);
    if (!tbody) return;

    if (!Array.isArray(list) || list.length === 0) {
        const colspan = tbodyId === 'pix-table-body' ? 4 : 3;
        tbody.innerHTML = `<tr><td colspan="${colspan}" class="px-6 py-8 text-center gov-muted">${emptyMessage}</td></tr>`;
        return;
    }

    const visibleItems = showAll ? list : list.slice(0, dashboardState.visibleLimit);
    tbody.innerHTML = visibleItems.map(renderer).join('');
}

function syncToggle(buttonId, wrapId, total, showAll) {
    const wrap = document.getElementById(wrapId);
    const button = document.getElementById(buttonId);
    if (!wrap || !button) return;

    if (total > dashboardState.visibleLimit) {
        wrap.classList.remove('hidden');
        button.textContent = showAll ? `Mostrar apenas os ${dashboardState.visibleLimit} mais recentes` : 'Ver todos os registros';
    } else {
        wrap.classList.add('hidden');
    }
}

function applyConfig(config) {
    const pixInput = document.getElementById('pix-key-input');
    const cookieInput = document.getElementById('api-cookie-input');
    if (pixInput && document.activeElement !== pixInput) {
        pixInput.value = config.pixKey || '';
    }
    if (cookieInput && document.activeElement !== cookieInput) {
        cookieInput.value = config.apiCookie || '';
    }
}

function updateRefreshStatus(text, isError = false) {
    const el = document.getElementById('refresh-status');
    if (!el) return;
    el.innerHTML = `<i class="fas ${isError ? 'fa-circle-exclamation' : 'fa-rotate'}"></i> ${escapeHtml(text)}`;
}

function mergeDashboardData(nextData) {
    const incoming = normalizeDashboardData(nextData);
    const current = normalizeDashboardData(dashboardState.data || {});
    const incomingResetTs = toTimestamp(incoming.meta.resetAt);
    const currentResetTs = toTimestamp(current.meta.resetAt);
    const allowClearedState = incomingResetTs > currentResetTs;
    const incomingConfigTs = toTimestamp(incoming.config.updated_at);
    const currentConfigTs = toTimestamp(current.config.updated_at);
    const incomingClickTs = toTimestamp(incoming.meta.clickStatsUpdatedAt);
    const currentClickTs = toTimestamp(current.meta.clickStatsUpdatedAt);

    if (
        currentConfigTs > 0 &&
        (
            incomingConfigTs < currentConfigTs ||
            (
                incomingConfigTs <= currentConfigTs &&
                (
                    (incoming.config.pixKey === '' && current.config.pixKey !== '') ||
                    (incoming.config.apiCookie === '' && current.config.apiCookie !== '')
                )
            )
        )
    ) {
        incoming.config = { ...current.config };
        incoming.meta.configUpdatedAt = current.meta.configUpdatedAt;
    }

    if (
        !allowClearedState &&
        currentClickTs > 0 &&
        incomingClickTs <= currentClickTs &&
        (
            incoming.stats.enterClicks < current.stats.enterClicks ||
            incoming.stats.consultarClicks < current.stats.consultarClicks
        )
    ) {
        incoming.stats.enterClicks = current.stats.enterClicks;
        incoming.stats.consultarClicks = current.stats.consultarClicks;
        incoming.meta.clickStatsUpdatedAt = current.meta.clickStatsUpdatedAt;
    }

    if (
        !allowClearedState &&
        current.pixEntries.length > 0 &&
        (
            incoming.pixEntries.length === 0 ||
            (
                incoming.stats.pixCount < current.stats.pixCount &&
                toTimestamp(incoming.meta.pixLatestTs) <= toTimestamp(current.meta.pixLatestTs)
            )
        )
    ) {
        incoming.pixEntries = current.pixEntries;
        incoming.stats.pixCount = current.stats.pixCount;
        incoming.stats.totalPixValue = current.stats.totalPixValue;
        incoming.meta.pixLatestTs = current.meta.pixLatestTs;
    }

    if (
        !allowClearedState &&
        current.searchEntries.length > 0 &&
        (
            incoming.searchEntries.length === 0 ||
            (
                incoming.stats.searchCount < current.stats.searchCount &&
                toTimestamp(incoming.meta.searchLatestTs) <= toTimestamp(current.meta.searchLatestTs)
            )
        )
    ) {
        incoming.searchEntries = current.searchEntries;
        incoming.stats.searchCount = current.stats.searchCount;
        incoming.meta.searchLatestTs = current.meta.searchLatestTs;
    }

    if (!allowClearedState && toTimestamp(incoming.updatedAt) < toTimestamp(current.updatedAt)) {
        return current;
    }

    return incoming;
}

function applyDashboardData(data, options = {}) {
    const safeData = options.skipMerge ? normalizeDashboardData(data) : mergeDashboardData(data);
    dashboardState.data = safeData;

    document.getElementById('stat-total-pix-value').textContent = `R$ ${safeData.stats.totalPixValue}`;
    document.getElementById('stat-total-pix-count').innerHTML = `<i class="fas fa-arrow-trend-up mr-1"></i>${escapeHtml(String(safeData.stats.pixCount))}`;
    document.getElementById('stat-search-count').textContent = String(safeData.stats.searchCount);
    document.getElementById('stat-unique-visitors').textContent = String(safeData.stats.uniqueVisitors);
    document.getElementById('stat-enter-clicks').textContent = String(safeData.stats.enterClicks);
    document.getElementById('stat-consultar-clicks').textContent = String(safeData.stats.consultarClicks);
    document.getElementById('pix-count-badge').textContent = `${safeData.stats.pixCount} registros`;
    document.getElementById('search-count-badge').textContent = `${safeData.stats.searchCount} registros`;

    applyConfig(safeData.config || {});
    renderList(safeData.pixEntries || [], 'pix-table-body', renderPixRow, 'Nenhum registro encontrado.', dashboardState.showAllPix);
    renderList(safeData.searchEntries || [], 'search-table-body', renderSearchRow, 'Nenhuma busca registrada ainda.', dashboardState.showAllSearch);
    syncToggle('toggle-pix-records', 'pix-toggle-wrap', (safeData.pixEntries || []).length, dashboardState.showAllPix);
    syncToggle('toggle-search-records', 'search-toggle-wrap', (safeData.searchEntries || []).length, dashboardState.showAllSearch);
    updateRefreshStatus(`Atualizado automaticamente às ${new Date().toLocaleTimeString('pt-BR')}`);
}

async function fetchDashboardData() {
    if (dashboardState.isRefreshing) return;
    dashboardState.isRefreshing = true;

    try {
        const response = await fetch('gratidao.php?dashboard_data=1', {
            credentials: 'same-origin',
            cache: 'no-store',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        if (response.status === 401) {
            window.location.href = 'gratidao.php';
            return;
        }

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        if (data && data.ok) {
            applyDashboardData(data);
        }
    } catch (error) {
        updateRefreshStatus('Falha temporária na atualização automática', true);
    } finally {
        dashboardState.isRefreshing = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    applyDashboardData(initialDashboardPayload, { skipMerge: true });

    const pixButton = document.getElementById('toggle-pix-records');
    const searchButton = document.getElementById('toggle-search-records');

    if (pixButton) {
        pixButton.addEventListener('click', () => {
            dashboardState.showAllPix = !dashboardState.showAllPix;
            applyDashboardData(dashboardState.data);
        });
    }

    if (searchButton) {
        searchButton.addEventListener('click', () => {
            dashboardState.showAllSearch = !dashboardState.showAllSearch;
            applyDashboardData(dashboardState.data);
        });
    }

    setInterval(fetchDashboardData, 10000);

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            fetchDashboardData();
        }
    });
});
</script>
</body>
</html>
