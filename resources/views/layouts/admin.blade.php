<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel') / {{ config('store.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        :root {
            --m2-orange: #eb5202;
            --m2-orange-dark: #c74702;
            --m2-sidebar: #303030;
            --m2-sidebar-text: #aeaeae;
            --m2-content: #f8f8f8;
            --m2-border: #e3e3e3;
            --m2-text: #41362f;
            --m2-muted: #8a837f;
            --m2-link: #008bdb;
            --m2-nav-w: 80px;
            --m2-nav-open: 224px;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; }
        body.m2 {
            font-family: "Open Sans", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: var(--m2-text);
            background: var(--m2-content);
        }
        a { color: var(--m2-link); text-decoration: none; }
        a:hover { text-decoration: underline; }
        [x-cloak] { display: none !important; }

        .m2-shell { display: flex; min-height: 100%; }
        .m2-nav {
            width: var(--m2-nav-w);
            background: var(--m2-sidebar);
            color: #fff;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 40;
            display: flex;
            flex-direction: column;
            transition: width .15s ease;
            overflow: visible;
        }
        .m2-nav:hover, .m2-nav.is-open { width: var(--m2-nav-open); }
        .m2-logo {
            background: var(--m2-orange);
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .m2-logo img { height: 42px; width: auto; }
        .m2-logo span {
            display: none;
            margin-left: 8px;
            font-weight: 700;
            letter-spacing: .04em;
            white-space: nowrap;
        }
        .m2-nav:hover .m2-logo span, .m2-nav.is-open .m2-logo span { display: inline; }

        .m2-menu { list-style: none; margin: 0; padding: 8px 0; flex: 1; }
        .m2-menu > li { position: relative; }
        .m2-item {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 44px;
            padding: 0 28px;
            color: var(--m2-sidebar-text);
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            border: 0;
            background: none;
            width: 100%;
            font: inherit;
        }
        .m2-item:hover, .m2-item.is-active {
            background: var(--m2-orange);
            color: #fff;
            text-decoration: none;
        }
        .m2-item svg { flex-shrink: 0; width: 22px; height: 22px; }
        .m2-item em {
            font-style: normal;
            opacity: 0;
            width: 0;
            overflow: hidden;
            transition: opacity .1s;
        }
        .m2-nav:hover .m2-item em, .m2-nav.is-open .m2-item em { opacity: 1; width: auto; }

        .m2-fly {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            min-width: 220px;
            background: #fff;
            color: var(--m2-text);
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
            padding: 8px 0;
            z-index: 50;
        }
        .m2-menu > li:hover .m2-fly { display: block; }
        .m2-fly a {
            display: block;
            padding: 8px 18px;
            color: var(--m2-text);
            text-decoration: none;
        }
        .m2-fly a:hover, .m2-fly a.is-active { background: #e4e4e4; }
        .m2-fly .label {
            padding: 6px 18px 10px;
            font-size: 16px;
            font-weight: 600;
            border-bottom: 1px solid var(--m2-border);
            margin-bottom: 6px;
        }

        .m2-app { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .m2-top {
            height: 54px;
            background: #fff;
            border-bottom: 1px solid var(--m2-border);
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .m2-search {
            flex: 1;
            max-width: 420px;
            display: flex;
        }
        .m2-search input {
            flex: 1;
            border: 1px solid #adadad;
            height: 32px;
            padding: 0 10px;
            font: inherit;
        }
        .m2-search button {
            width: 32px;
            border: 1px solid #adadad;
            border-left: 0;
            background: #f8f8f8;
            cursor: pointer;
        }
        .m2-storeview, .m2-user {
            font-size: 13px;
            color: var(--m2-muted);
            white-space: nowrap;
        }
        .m2-user strong { color: var(--m2-text); font-weight: 600; }
        .m2-user form { display: inline; }
        .m2-user button {
            background: none;
            border: 0;
            color: var(--m2-link);
            cursor: pointer;
            font: inherit;
        }

        .m2-main { padding: 20px 30px 40px; }
        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }
        .page-title { margin: 0; font-size: 28px; font-weight: 400; color: #41362f; }
        .page-actions { display: flex; flex-wrap: wrap; gap: 8px; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 32px;
            padding: 0 14px;
            border: 1px solid #adadad;
            background: #f8f8f8;
            color: #41362f;
            font: inherit;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: #e3e3e3; text-decoration: none; }
        .btn-primary {
            background: var(--m2-orange);
            border-color: var(--m2-orange);
            color: #fff;
            font-weight: 600;
        }
        .btn-primary:hover { background: var(--m2-orange-dark); color: #fff; }
        .btn-back { background: #514943; border-color: #514943; color: #fff; }
        .btn-back:hover { background: #3d3530; color: #fff; }

        .panel {
            background: #fff;
            border: 1px solid var(--m2-border);
            margin-bottom: 20px;
        }
        .panel-title {
            margin: 0;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 600;
            border-bottom: 1px solid var(--m2-border);
            background: #f1f1f1;
        }
        .panel-body { padding: 16px; }

        .grid-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid var(--m2-border);
            background: #fff;
        }
        .grid-toolbar .spacer { flex: 1; }
        table.admin-grid { width: 100%; border-collapse: collapse; background: #fff; }
        table.admin-grid th, table.admin-grid td {
            border-bottom: 1px solid var(--m2-border);
            padding: 10px 12px;
            text-align: left;
            vertical-align: middle;
        }
        table.admin-grid th {
            background: #f8f8f8;
            font-weight: 600;
            color: #303030;
            white-space: nowrap;
        }
        table.admin-grid tr:hover td { background: #e5f7fe; }
        .filters {
            display: none;
            padding: 16px;
            background: #fff;
            border-bottom: 1px solid var(--m2-border);
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
        }
        .filters.open { display: grid; }
        .field label { display: block; font-size: 12px; margin-bottom: 4px; color: var(--m2-muted); }
        .field input, .field select, .field textarea {
            width: 100%;
            height: 32px;
            border: 1px solid #adadad;
            padding: 0 8px;
            font: inherit;
            background: #fff;
        }
        .field textarea { height: auto; padding: 8px; min-height: 80px; }
        .status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 2px;
            font-size: 12px;
            background: #f1f1f1;
        }
        .status-pending { background: #fff4e5; }
        .status-processing, .status-paid { background: #e5f7fe; }
        .status-complete { background: #e5efe5; }
        .status-canceled, .status-closed { background: #f5e5e5; }
        .status-holded { background: #fff0c4; }

        .msg { padding: 10px 14px; margin-bottom: 14px; border: 1px solid transparent; }
        .msg-ok { background: #e5efe5; border-color: #b6d7b6; }
        .msg-err { background: #f5e5e5; border-color: #e3b6b6; }

        .kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .kpi { background: #fff; border: 1px solid var(--m2-border); padding: 16px; }
        .kpi b { display: block; font-size: 22px; font-weight: 600; margin-top: 6px; }
        .kpi span { color: var(--m2-muted); font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }

        .dash-grid { display: grid; grid-template-columns: 1.4fr .8fr; gap: 20px; }
        @media (max-width: 960px) { .dash-grid { grid-template-columns: 1fr; } }

        .chart { display: flex; align-items: flex-end; gap: 10px; height: 180px; padding-top: 10px; }
        .chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; }
        .chart-bar { width: 100%; background: var(--m2-orange); min-height: 2px; }
        .chart-col small { margin-top: 6px; color: var(--m2-muted); font-size: 11px; }

        .tabs { display: flex; gap: 0; border-bottom: 1px solid var(--m2-border); background: #fff; }
        .tabs a {
            padding: 10px 16px;
            color: var(--m2-text);
            border-right: 1px solid var(--m2-border);
            text-decoration: none;
        }
        .tabs a.is-on { background: var(--m2-content); font-weight: 600; }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 800px) { .two { grid-template-columns: 1fr; } }

        .form-grid { display: grid; grid-template-columns: 180px 1fr; gap: 10px 16px; align-items: center; }
        .form-grid label { color: var(--m2-muted); }
        @media (max-width: 700px) { .form-grid { grid-template-columns: 1fr; } }

        .thumb { width: 48px; height: 48px; object-fit: contain; background: #fff; border: 1px solid var(--m2-border); }
        .empty { padding: 28px; text-align: center; color: var(--m2-muted); }

        .pagination { display: flex; gap: 6px; padding: 12px; align-items: center; }
        .pagination a, .pagination span {
            min-width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--m2-border);
            background: #fff;
            color: var(--m2-text);
            padding: 0 8px;
        }
        .pagination .current { background: var(--m2-orange); border-color: var(--m2-orange); color: #fff; }

        .comment { border-bottom: 1px solid var(--m2-border); padding: 10px 0; }
        .comment:last-child { border-bottom: 0; }

        @media print {
            .m2-nav, .m2-top, .page-actions, .no-print { display: none !important; }
            .m2-main { padding: 0; }
            .panel { border: 0; }
        }
    </style>
</head>
<body class="m2" x-data="{ navOpen: false, filters: {{ request()->hasAny(['id','increment_id','bill_to','email','status','created_from','created_to','total_from','total_to','sku','name','price_from','price_to']) ? 'true' : 'false' }} }">
    <div class="m2-shell">
        <aside class="m2-nav" :class="{ 'is-open': navOpen }">
            <a class="m2-logo" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('store.name') }}">
                <span>{{ config('store.name') }}</span>
            </a>
            <ul class="m2-menu">
                <li>
                    <a class="m2-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M4 10.5 12 4l8 6.5V20H4z"/></svg>
                        <em>Painel</em>
                    </a>
                </li>
                <li>
                    <a class="m2-item {{ request()->routeIs('admin.orders.*','admin.invoices.*','admin.shipments.*','admin.credit-memos.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M4 7h16M4 12h16M4 17h10"/></svg>
                        <em>Vendas</em>
                    </a>
                    <div class="m2-fly">
                        <div class="label">Vendas</div>
                        <a class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">Pedidos</a>
                        <a class="{{ request()->routeIs('admin.invoices.*') ? 'is-active' : '' }}" href="{{ route('admin.invoices.index') }}">Faturas</a>
                        <a class="{{ request()->routeIs('admin.shipments.*') ? 'is-active' : '' }}" href="{{ route('admin.shipments.index') }}">Envios</a>
                        <a class="{{ request()->routeIs('admin.credit-memos.*') ? 'is-active' : '' }}" href="{{ route('admin.credit-memos.index') }}">Reembolsos</a>
                    </div>
                </li>
                <li>
                    <a class="m2-item {{ request()->routeIs('admin.products.*','admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M4 7h16v12H4zM8 7V5h8v2"/></svg>
                        <em>Catálogo</em>
                    </a>
                    <div class="m2-fly">
                        <div class="label">Catálogo</div>
                        <a class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}" href="{{ route('admin.products.index') }}">Produtos</a>
                        <a class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">Categorias</a>
                    </div>
                </li>
                <li>
                    <a class="m2-item {{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}" href="{{ route('admin.customers.index') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm8 8a8 8 0 0 0-16 0"/></svg>
                        <em>Clientes</em>
                    </a>
                    <div class="m2-fly">
                        <div class="label">Clientes</div>
                        <a class="{{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}" href="{{ route('admin.customers.index') }}">Todos os clientes</a>
                    </div>
                </li>
                <li>
                    <a class="m2-item {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}" href="{{ route('admin.reports.sales') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M5 19V9m7 10V5m7 14v-7"/></svg>
                        <em>Relatórios</em>
                    </a>
                    <div class="m2-fly">
                        <div class="label">Relatórios</div>
                        <a class="{{ request()->routeIs('admin.reports.sales') ? 'is-active' : '' }}" href="{{ route('admin.reports.sales') }}">Pedidos</a>
                        <a class="{{ request()->routeIs('admin.reports.products') ? 'is-active' : '' }}" href="{{ route('admin.reports.products') }}">Mais vendidos</a>
                    </div>
                </li>
                <li>
                    <a class="m2-item {{ request()->routeIs('admin.config') ? 'is-active' : '' }}" href="{{ route('admin.config') }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.6" d="M4 10h16v10H4zM8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        <em>Loja</em>
                    </a>
                    <div class="m2-fly">
                        <div class="label">Loja</div>
                        <a class="{{ request()->routeIs('admin.config') ? 'is-active' : '' }}" href="{{ route('admin.config') }}">Configuração</a>
                    </div>
                </li>
            </ul>
        </aside>

        <div class="m2-app">
            <header class="m2-top">
                <form class="m2-search" action="{{ route('admin.orders.index') }}" method="get">
                    <input name="q" value="{{ request('q') }}" placeholder="Buscar pedido" autocomplete="off">
                    <button type="submit" aria-label="Buscar">⌕</button>
                </form>
                <div class="m2-storeview">Loja padrão</div>
                <div class="m2-user">
                    <strong>{{ auth('admin')->user()->name }}</strong>
                    &nbsp;·&nbsp;
                    <a href="{{ route('home') }}" target="_blank">Ver loja</a>
                    &nbsp;·&nbsp;
                    <form action="{{ route('admin.logout') }}" method="post">
                        @csrf
                        <button type="submit">Sair</button>
                    </form>
                </div>
            </header>

            <main class="m2-main">
                @if (session('success'))
                    <div class="msg msg-ok">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="msg msg-err">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="msg msg-err">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
