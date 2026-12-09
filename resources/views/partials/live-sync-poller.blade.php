@if(Auth::check() && request()->routeIs('admin.dashboard', 'tech.workspace', 'client.dashboard'))
<script>
    (function () {
        const syncEndpoint = @json(route('live-sync.state'), JSON_UNESCAPED_SLASHES);
        let initialHash = null;
        let pendingReload = false;
        let requestInFlight = false;
        let isPrinting = false;
        let isSubmitting = false;

        window.addEventListener('beforeprint', function () {
            isPrinting = true;
        });

        window.addEventListener('afterprint', function () {
            isPrinting = false;
            schedulePendingReloadCheck();
        });

        document.addEventListener('submit', function () {
            isSubmitting = true;
        }, true);

        function isPrintMediaActive() {
            return isPrinting || Boolean(window.matchMedia && window.matchMedia('print').matches);
        }

        function hasOpenModalOrOverlay() {
            const openOverlay = document.querySelector(
                '.fixed.inset-0:not(.hidden):not(.pointer-events-none):not([aria-hidden="true"]), [role="dialog"]:not(.hidden), [data-bell-dropdown]:not(.hidden)'
            );

            return openOverlay !== null;
        }

        function isTypingOrFocusedInField() {
            const active = document.activeElement;
            if (!active) {
                return false;
            }

            const tag = active.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
                return true;
            }

            return Boolean(active.isContentEditable);
        }

        function isUserBusy() {
            return isSubmitting || isPrintMediaActive() || hasOpenModalOrOverlay() || isTypingOrFocusedInField();
        }

        function tryFlushPendingReload() {
            if (!pendingReload || document.hidden || isUserBusy()) {
                return;
            }

            pendingReload = false;
            window.location.reload();
        }

        function schedulePendingReloadCheck() {
            if (!pendingReload) {
                return;
            }

            window.setTimeout(tryFlushPendingReload, 250);
        }

        async function checkLiveState(isInitialLoad) {
            if (requestInFlight || isSubmitting || isPrintMediaActive()) {
                return;
            }

            if (!isInitialLoad && document.hidden) {
                return;
            }

            if (pendingReload) {
                tryFlushPendingReload();
                return;
            }

            requestInFlight = true;

            try {
                const response = await fetch(syncEndpoint, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    cache: 'no-store',
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    return;
                }

                const payload = await response.json();
                if (!payload || typeof payload.hash !== 'string' || payload.hash === '') {
                    return;
                }

                if (isInitialLoad || initialHash === null) {
                    initialHash = payload.hash;
                    return;
                }

                if (payload.hash !== initialHash) {
                    if (isUserBusy()) {
                        pendingReload = true;
                    } else {
                        window.location.reload();
                    }
                }
            } catch (err) {
                // Silently ignore transient network errors
            } finally {
                requestInFlight = false;
            }
        }

        document.addEventListener('focusout', schedulePendingReloadCheck);
        document.addEventListener('click', schedulePendingReloadCheck);
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                schedulePendingReloadCheck();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            checkLiveState(true);
            window.setInterval(function () {
                checkLiveState(false);
            }, 5000);
        });
    })();
</script>
@endif
