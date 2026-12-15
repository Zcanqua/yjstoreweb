@if (auth()->check() && auth()->user()->role !== 'admin' && ! request()->routeIs('points.vouchers'))
    <style>
        .floating-points-widget {
            position: fixed;
            right: max(22px, env(safe-area-inset-right));
            top: 50%;
            z-index: 110;
            display: inline-flex;
            align-items: center;
            min-height: 56px;
            border: 1px solid #ffffffa6;
            border-radius: 999px;
            background: linear-gradient(120deg, #f04452, #bf172a);
            color: #fff;
            box-shadow: 0 9px 26px #a9162b45, 0 2px 6px #151b2a1a;
            transform: translateY(-50%);
            transition: transform .25s ease, box-shadow .25s ease, padding .25s ease;
            animation: floating-points-pulse 3.6s ease-in-out infinite;
        }

        .floating-points-widget:hover,
        .floating-points-widget.is-open {
            transform: translateY(calc(-50% - 2px));
            box-shadow: 0 13px 30px #a9162b55, 0 2px 6px #151b2a1a;
        }

        .floating-points-widget.is-open {
            gap: 10px;
            padding: 8px 16px 8px 8px;
            animation: none;
        }

        .floating-points-toggle {
            display: grid;
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            place-items: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: inherit;
            cursor: pointer;
        }

        .floating-points-toggle:focus-visible,
        .floating-points-copy:focus-visible {
            outline: 3px solid #222b3b;
            outline-offset: 3px;
        }

        .floating-points-icon {
            display: grid;
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            place-items: center;
            border: 1px solid #ffffff61;
            border-radius: 50%;
            background: #ffffff24;
        }

        .floating-points-icon svg {
            width: 21px;
            height: 21px;
        }

        .floating-points-copy {
            display: grid;
            grid-template-columns: 0fr;
            gap: 0;
            max-width: 0;
            overflow: hidden;
            opacity: 0;
            text-decoration: none;
            white-space: nowrap;
            transition: max-width .3s ease, opacity .2s ease, padding .3s ease;
        }

        .floating-points-widget.is-open .floating-points-copy {
            grid-template-columns: 1fr;
            max-width: 180px;
            opacity: 1;
        }

        .floating-points-copy strong {
            font-size: 12px;
            line-height: 1.2;
        }

        .floating-points-copy small {
            color: #ffe4e7;
            font-size: 10px;
            font-weight: 650;
        }

        @keyframes floating-points-pulse {
            0%, 74%, 100% { box-shadow: 0 9px 26px #a9162b45, 0 2px 6px #151b2a1a; }
            82% { box-shadow: 0 9px 26px #a9162b45, 0 0 0 7px #e3263622; }
            90% { box-shadow: 0 9px 26px #a9162b45, 0 0 0 3px #e3263610; }
        }

        @media (max-width: 700px) {
            .floating-points-widget {
                right: max(12px, env(safe-area-inset-right));
                min-height: 52px;
            }

            .floating-points-widget.is-open {
                max-width: calc(100vw - 24px);
                padding-right: 13px;
                gap: 6px;
            }

            .floating-points-toggle {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
            }

            .floating-points-copy {
                font-size: 12px;
            }

            .floating-points-widget.is-open .floating-points-copy {
                max-width: min(180px, calc(100vw - 95px));
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .floating-points-widget,
            .floating-points-copy {
                transition: none;
                animation: none;
            }
        }
    </style>

    <div class="floating-points-widget" id="floating-points-widget">
        <button class="floating-points-toggle" id="floating-points-toggle" type="button" aria-expanded="false" aria-controls="floating-points-copy" aria-label="Tampilkan tautan tukar poin">
            <span class="floating-points-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 7.5A1.5 1.5 0 0 1 5.5 6h13A1.5 1.5 0 0 1 20 7.5v2a2.5 2.5 0 0 0 0 5v2a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 16.5v-2a2.5 2.5 0 0 0 0-5v-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                <path d="M14.5 8.5v1m0 2v1m0 2v1M9 10l5.5 4M14.5 10 9 14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            </span>
        </button>
        <a class="floating-points-copy" id="floating-points-copy" href="{{ route('points.vouchers') }}" tabindex="-1">
            <strong>Tukar Poin</strong>
            <small>{{ number_format(auth()->user()->points) }} poin tersedia</small>
        </a>
    </div>

    <script>
        (() => {
            const widget = document.getElementById('floating-points-widget');
            const toggle = document.getElementById('floating-points-toggle');
            const link = document.getElementById('floating-points-copy');

            if (!widget || !toggle || !link) return;

            toggle.addEventListener('click', () => {
                const isOpen = widget.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', String(isOpen));
                toggle.setAttribute('aria-label', isOpen ? 'Tutup tautan tukar poin' : 'Tampilkan tautan tukar poin');
                link.setAttribute('tabindex', isOpen ? '0' : '-1');
            });
        })();
    </script>
@endif
