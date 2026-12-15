<aside class="cookie-consent" id="cookie-consent" aria-labelledby="cookie-consent-title" hidden>
    <div class="cookie-consent-copy">
        <span class="cookie-consent-icon" aria-hidden="true">🍪</span>
        <div>
            <h2 id="cookie-consent-title">Privasi pilihanmu</h2>
            <p>YJ Store menggunakan cookies penting untuk login dan keamanan. Kamu dapat menerima atau menolak cookies opsional.</p>
            <a href="{{ route('privacy') }}">Pelajari kebijakan privasi</a>
        </div>
    </div>
    <div class="cookie-consent-actions">
        <button class="cookie-consent-reject" type="button" data-cookie-choice="rejected">Tolak cookies</button>
        <button class="cookie-consent-accept" type="button" data-cookie-choice="accepted">Terima cookies</button>
    </div>
    <p class="cookie-consent-status" id="cookie-consent-status" role="status" aria-live="polite"></p>
</aside>

<style>
    .cookie-consent[hidden] { display: none; }
    .cookie-consent {
        position: fixed;
        right: max(18px, env(safe-area-inset-right));
        bottom: max(18px, env(safe-area-inset-bottom));
        left: max(18px, env(safe-area-inset-left));
        z-index: 999;
        display: flex;
        width: min(760px, calc(100% - 36px));
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin: 0 auto;
        padding: 18px 20px;
        border: 1px solid #ffffff1f;
        border-radius: 18px;
        background: #171820;
        color: #f7f8fb;
        box-shadow: 0 18px 60px #10121a55;
        font-family: Arial, Helvetica, sans-serif;
    }

    .cookie-consent-copy {
        display: flex;
        min-width: 0;
        align-items: flex-start;
        gap: 12px;
    }

    .cookie-consent-icon {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 12px;
        background: #ffffff12;
        font-size: 19px;
    }

    .cookie-consent h2 { margin: 0 0 5px; font-size: 14px; }
    .cookie-consent p { margin: 0; color: #c4c6cf; font-size: 11px; line-height: 1.55; }
    .cookie-consent-copy a { display: inline-block; margin-top: 6px; color: #ff9aa1; font-size: 11px; font-weight: 700; }

    .cookie-consent-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 8px;
    }

    .cookie-consent-actions button {
        min-height: 42px;
        padding: 0 13px;
        border: 1px solid #ffffff2a;
        border-radius: 10px;
        color: #fff;
        font: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }

    .cookie-consent-reject { background: #ffffff0b; }
    .cookie-consent-accept { border-color: #e32636 !important; background: #e32636; }
    .cookie-consent-actions button:focus-visible { outline: 3px solid #ff9aa1; outline-offset: 3px; }
    .cookie-consent-status { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }

    .account-blocked-overlay[hidden] { display: none; }
    .account-blocked-overlay {
        position: fixed;
        z-index: 1200;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 20px;
        background: #10121aaf;
        backdrop-filter: blur(7px);
        animation: account-blocked-fade-in .25s ease both;
    }
    .account-blocked-modal {
        position: relative;
        width: min(100%, 420px);
        padding: 32px 26px 26px;
        border: 1px solid #ffffffb8;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 28px 90px #07091466;
        text-align: center;
        animation: account-blocked-pop .45s cubic-bezier(.16,1.3,.35,1) both;
    }
    .account-blocked-icon {
        display: grid;
        width: 78px;
        height: 78px;
        margin: 0 auto 17px;
        place-items: center;
        border: 5px solid #fff;
        border-radius: 50%;
        background: #fff0f1;
        color: #c7192b;
        box-shadow: 0 9px 24px #c7192b24, inset 0 2px 6px #ffffffb3;
        font-size: 42px;
        font-weight: 900;
    }
    .account-blocked-modal h2 { margin: 0 0 8px; color: #25283a; font-size: 23px; }
    .account-blocked-modal p { margin: 0; color: #6c7180; font-size: 14px; line-height: 1.6; }
    .account-blocked-button {
        width: 100%;
        min-height: 46px;
        margin-top: 21px;
        border: 0;
        border-radius: 12px;
        background: #c7192b;
        color: #fff;
        font: inherit;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 18px #c7192b33;
    }
    .account-blocked-button:focus-visible { outline: 3px solid #c7192b66; outline-offset: 3px; }
    body.account-blocked-open { overflow: hidden; }
    @keyframes account-blocked-fade-in { from { opacity: 0 } to { opacity: 1 } }
    @keyframes account-blocked-pop { from { opacity: 0; transform: translateY(20px) scale(.86) } to { opacity: 1; transform: translateY(0) scale(1) } }

    @media (max-width: 600px) {
        .cookie-consent {
            right: max(10px, env(safe-area-inset-right));
            bottom: max(10px, env(safe-area-inset-bottom));
            left: max(10px, env(safe-area-inset-left));
            width: auto;
            align-items: stretch;
            flex-direction: column;
            gap: 13px;
            padding: 15px;
            border-radius: 16px;
        }

        .cookie-consent-actions { display: grid; grid-template-columns: 1fr 1fr; }
        .cookie-consent-actions button { min-height: 44px; }
    }

    @media (prefers-reduced-motion: no-preference) {
        .cookie-consent { animation: cookie-consent-enter .25s ease-out both; }
        @keyframes cookie-consent-enter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    }
</style>

<script>
    (() => {
        const banner = document.getElementById('cookie-consent');
        if (!banner) return;

        const cookieName = 'yj_cookie_consent';
        const savedChoice = document.cookie
            .split('; ')
            .find((cookie) => cookie.startsWith(`${cookieName}=`))
            ?.split('=')[1];

        if (savedChoice === 'accepted' || savedChoice === 'rejected') return;

        banner.hidden = false;
        banner.querySelectorAll('[data-cookie-choice]').forEach((button) => {
            button.addEventListener('click', () => {
                const choice = button.dataset.cookieChoice;
                const secure = window.location.protocol === 'https:' ? '; Secure' : '';
                document.cookie = `${cookieName}=${choice}; Max-Age=31536000; Path=/; SameSite=Lax${secure}`;
                window.dispatchEvent(new CustomEvent('yj:cookie-consent-change', {
                    detail: { choice, optionalCookiesAllowed: choice === 'accepted' }
                }));
                banner.hidden = true;
            });
        });
    })();
</script>

@if (session('banned_notice') || (auth()->check() && auth()->user()->role !== 'admin'))
        <div
            class="account-blocked-overlay"
            id="account-blocked-overlay"
            role="dialog"
            aria-modal="true"
            aria-labelledby="account-blocked-title"
            aria-describedby="account-blocked-message"
            data-initial-message="{{ session('banned_notice') }}"
            hidden
        >
            <section class="account-blocked-modal">
                <div class="account-blocked-icon" aria-hidden="true">!</div>
                <h2 id="account-blocked-title">Akun diblokir</h2>
                <p id="account-blocked-message"></p>
                <button class="account-blocked-button" id="account-blocked-button" type="button">Mengerti</button>
            </section>
        </div>
        <script>
            (() => {
                const overlay = document.getElementById('account-blocked-overlay');
                const messageElement = document.getElementById('account-blocked-message');
                const closeButton = document.getElementById('account-blocked-button');
                let checkingStatus = false;
                let banDetected = false;
                let redirectAfterClose = false;
                let previousFocus = null;

                const closeNotice = () => {
                    if (!overlay || overlay.hidden) return;
                    overlay.hidden = true;
                    document.body.classList.remove('account-blocked-open');

                    if (redirectAfterClose) {
                        window.location.replace(@json(route('login', absolute: false)));
                        return;
                    }

                    previousFocus?.focus();
                };

                const showNotice = (message, redirectToLogin = false) => {
                    if (!overlay || !messageElement || !closeButton) return;
                    previousFocus = document.activeElement;
                    redirectAfterClose = redirectToLogin;
                    messageElement.textContent = message;
                    closeButton.textContent = redirectToLogin ? 'Ke halaman login' : 'Mengerti';
                    overlay.hidden = false;
                    document.body.classList.add('account-blocked-open');
                    closeButton.focus();
                };

                closeButton?.addEventListener('click', closeNotice);
                overlay?.addEventListener('click', (event) => {
                    if (event.target === overlay) closeNotice();
                });
                overlay?.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !redirectAfterClose) closeNotice();
                });

                const initialMessage = overlay?.dataset.initialMessage;
                if (initialMessage) showNotice(initialMessage);

                @if (auth()->check() && auth()->user()->role !== 'admin')
                const checkAccountStatus = async () => {
                    if (checkingStatus || banDetected || document.hidden) return;
                    checkingStatus = true;

                    try {
                        const response = await fetch(@json(route('account.status', absolute: false)), {
                            headers: { Accept: 'application/json' },
                            cache: 'no-store',
                            credentials: 'same-origin',
                        });
                        const result = await response.json();

                        if (response.status === 403 && result.banned === true && typeof result.message === 'string') {
                            banDetected = true;
                            showNotice(result.message, true);
                            return;
                        }

                        if (!response.ok) {
                            console.error('Pemeriksaan status akun gagal.', response.status);
                        }
                    } catch (error) {
                        console.error('Tidak dapat memeriksa status akun.', error);
                    } finally {
                        checkingStatus = false;
                    }
                };

                checkAccountStatus();
                window.setInterval(checkAccountStatus, 15000);
                document.addEventListener('visibilitychange', checkAccountStatus);
                @endif
            })();
        </script>
@endif
