<!DOCTYPE html>
<html lang="pt-BR" style="--hue: 140">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pecunia APP')</title>
    <link rel="icon" href="{{ asset('logo.webp') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        /* =====================================================================
           PECUNIA — visual minimalista
           --hue: 140 (verde) → 0 (vermelho). Muda conforme os gastos.
           ===================================================================== */
        @property --hue { syntax: "<number>"; inherits: true; initial-value: 140; }

        :root {
            --hue: 140;
            --accent:      hsl(var(--hue) 78% 36%);
            --ink:         #161616;
            --ink-2:       #6b6b6b;
            --line:        #dadada;
            --paper:       #ffffff;
            --ganho:       #05a548;
            --gasto:       #e5173f;
            --gold:        #b8932a;
            --f-display: "Bricolage Grotesque", "Segoe UI Variable Display", sans-serif;
            --f-body:    "Manrope", "Segoe UI Variable Text", sans-serif;
            --f-mono:    var(--f-body);
            --base:        #e6e6e6;   /* fundo da página */
            --soft:        #ebebeb;   /* trilhos, barras vazias */
            --hover:       #f3f3f3;
            --on-ink:      #ffffff;   /* texto sobre fundo "ink" */
            --glow:        .55;
            color-scheme: light;
            transition: --hue 1.4s ease;
        }

        /* ---------- Modo escuro ---------- */
        html[data-theme="dark"] {
            --accent:  hsl(var(--hue) 78% 50%);
            --ink:     #efefef;
            --ink-2:   #9b9b9b;
            --line:    #2c2c2c;
            --paper:   #161616;
            --base:    #0c0c0c;
            --soft:    #262626;
            --hover:   #1e1e1e;
            --on-ink:  #0c0c0c;
            --glow:    .40;
            --ganho:   #1ed760;
            --gasto:   #ff2d55;
            color-scheme: dark;
        }
        html[data-theme="dark"] .text-slate-900 { color: var(--ink) !important; }
        html[data-theme="dark"] .text-slate-600,
        html[data-theme="dark"] .text-slate-500,
        html[data-theme="dark"] .text-slate-400 { color: var(--ink-2) !important; }
        html[data-theme="dark"] .text-emerald-900 { color: #6ee7b7 !important; }
        html[data-theme="dark"] .hover\:bg-slate-100:hover { background: var(--hover) !important; }
        html[data-theme="dark"] .hover\:text-slate-900:hover { color: var(--ink) !important; }
        html[data-theme="dark"] img[src*="logo"] { filter: drop-shadow(0 0 18px rgba(212,175,55,.18)); }

        *, *::before, *::after { border-radius: 0 !important; }   /* cantos sempre afiados */

        body {
            font-family: var(--f-body);
            color: var(--ink);
            min-height: 100vh;
            background: var(--base);
            -webkit-font-smoothing: antialiased;
        }

        /* Fundo: cinza com um único brilho de cor que acompanha a saúde financeira (estático, sem filtros pesados) */
        .bg {
            position: fixed; inset: 0; z-index: -1; pointer-events: none;
            background:
                radial-gradient(900px 520px at 100% 0%, hsl(var(--hue) 92% 48% / var(--glow)), transparent 70%),
                radial-gradient(700px 420px at 0% 100%, hsl(var(--hue) 92% 48% / calc(var(--glow) * .6)), transparent 70%),
                var(--base);
        }

        /* ---------- Cartão plano ---------- */
        .glass { background: var(--paper); border: 1px solid var(--line); }

        .eyebrow { font: 600 11px/1 var(--f-body); letter-spacing: .14em; text-transform: uppercase; color: var(--ink-2); }
        .display { font-family: var(--f-display); letter-spacing: -.03em; }
        .num { font-family: var(--f-display); font-variant-numeric: tabular-nums; letter-spacing: -.035em; }

        /* ---------- Botões ---------- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 14px 22px; font: 700 12px/1 var(--f-body); letter-spacing: .12em; text-transform: uppercase;
            border: 1px solid transparent; cursor: pointer;
            transition: background .15s, color .15s, border-color .15s;
        }
        .btn:focus-visible, input:focus-visible, select:focus-visible, button:focus-visible, a:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }
        .btn-ganho { background: var(--ganho); color: #fff; }
        .btn-ganho:hover { filter: brightness(.88); }
        .btn-gasto { background: var(--gasto); color: #fff; }
        .btn-gasto:hover { filter: brightness(.88); }
        .btn-dark, .btn-gold { background: var(--ink); color: var(--on-ink); }
        .btn-gold:hover, .btn-dark:hover { filter: brightness(.88); }
        .btn-ghost { background: transparent; color: var(--ink); border-color: var(--line); }
        .btn-ghost:hover { border-color: var(--ink); }
        .btn-sm { padding: 10px 14px; font-size: 11px; }

        /* ---------- Campos ---------- */
        .field label { display: block; margin-bottom: 8px; font: 600 11px/1 var(--f-body); letter-spacing: .12em; text-transform: uppercase; color: var(--ink-2); }
        .field input, .field select {
            width: 100%; padding: 13px 14px; font: 500 15px var(--f-body); color: var(--ink);
            background: var(--paper); border: 1px solid var(--line); transition: border-color .15s;
        }
        .field input::placeholder { color: var(--ink-2); opacity: .6; }
        .field input:focus, .field select:focus { outline: none; border-color: var(--ink); }
        .field .err { margin-top: 6px; font-size: 12px; font-weight: 600; color: var(--gasto); }

        /* ---------- Entrada suave (só opacidade, barato) ---------- */
        .rise { opacity: 0; animation: fade .45s ease forwards; animation-delay: calc(var(--i, 0) * 50ms); }
        @keyframes fade { to { opacity: 1; } }
        @media (prefers-reduced-motion: reduce) { .rise { animation: none; opacity: 1; } }

        .gold-text { color: inherit; }

        /* ---------- Botão de tema ---------- */
        .theme-toggle {
            position: fixed; right: 18px; bottom: 18px; z-index: 60; width: 42px; height: 42px;
            display: grid; place-items: center; cursor: pointer;
            background: var(--paper); color: var(--ink); border: 1px solid var(--line);
            transition: border-color .15s;
        }
        .theme-toggle:hover { border-color: var(--ink); }
        .theme-toggle .i-sun { display: none; }
        html[data-theme="dark"] .theme-toggle .i-sun { display: block; }
        html[data-theme="dark"] .theme-toggle .i-moon { display: none; }
    </style>

    {{-- Aplica o tema salvo antes de pintar a página (evita piscar) --}}
    <script>
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('pecunia-theme'); } catch (e) {}
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
        })();
    </script>
    @stack('head')
</head>
<body>
    <div class="bg" aria-hidden="true"></div>

    @yield('content')

    <button type="button" class="theme-toggle" id="themeToggle" title="Alternar modo claro/escuro" aria-label="Alternar modo claro/escuro">
        <svg class="i-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
        <svg class="i-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    </button>
    <script>
        document.getElementById('themeToggle').addEventListener('click', function () {
            var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            try { localStorage.setItem('pecunia-theme', next); } catch (e) {}
            window.dispatchEvent(new CustomEvent('themechange', { detail: next }));
        });
    </script>

    @stack('scripts')
</body>
</html>
