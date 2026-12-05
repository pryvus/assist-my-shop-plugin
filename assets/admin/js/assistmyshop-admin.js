(function(){
    const ajaxUrl = (typeof AssistMyShopAdmin !== 'undefined' && AssistMyShopAdmin.ajax_url) ? AssistMyShopAdmin.ajax_url : '/wp-admin/admin-ajax.php';
    const nonce = (typeof AssistMyShopAdmin !== 'undefined' && AssistMyShopAdmin.nonce) ? AssistMyShopAdmin.nonce : '';
    const i18n = (typeof AssistMyShopAdmin !== 'undefined' && AssistMyShopAdmin.i18n) ? AssistMyShopAdmin.i18n : {};

    function t(key, fallback) {
        return i18n[key] || fallback;
    }

    function setStatus(msg) {
        const el = document.getElementById('sync-status');
        if (el) el.innerHTML = msg;
    }

    function formatDateRange(start, end) {
        if (!start || !end) {
            return t('not_available', 'Not available');
        }

        const startDate = new Date(start);
        const endDate = new Date(end);
        if (Number.isNaN(startDate.getTime()) || Number.isNaN(endDate.getTime())) {
            return t('not_available', 'Not available');
        }

        return `${startDate.toLocaleDateString()} - ${endDate.toLocaleDateString()}`;
    }

    function renderPlanInfo(planInfo) {
        const planName = document.getElementById('ams-plan-name');
        const planStatusMessage = document.getElementById('ams-plan-status-message');
        const planUsage = document.getElementById('ams-plan-usage');
        const planProgress = document.getElementById('ams-plan-progress');
        const planProgressBar = document.getElementById('ams-plan-progress-bar');

        if (!planName || !planStatusMessage || !planUsage || !planProgress || !planProgressBar) {
            return;
        }

        if (!planInfo || typeof planInfo !== 'object' || !Object.keys(planInfo).length) {
            planName.textContent = t('plan_unknown', 'Unknown plan');
            planStatusMessage.textContent = t('not_connected_yet', 'Connect the plugin to load your current plan and limits.');
            planUsage.classList.add('ams-hidden');
            planUsage.textContent = '';
            planProgress.classList.add('ams-hidden');
            planProgressBar.style.width = '0%';
            return;
        }

        const requestLimit = Number(planInfo.requests_per_cycle);
        const requestsRemaining = Number(planInfo.requests_remaining);

        planName.textContent = planInfo.name || t('plan_unknown', 'Unknown plan');
        planStatusMessage.textContent = formatDateRange(planInfo.cycle_start, planInfo.cycle_end);

        if (Number.isFinite(requestLimit) && Number.isFinite(requestsRemaining)) {
            const requestsUsed = Math.max(0, requestLimit - requestsRemaining);
            const usedPercent = requestLimit > 0 ? Math.min(100, Math.round((requestsUsed / requestLimit) * 100)) : 0;
            planUsage.textContent = `Remaining ${requestsRemaining}/${requestLimit}`;
            planUsage.classList.remove('ams-hidden');
            planProgress.classList.remove('ams-hidden');
            planProgressBar.style.width = `${usedPercent}%`;
            return;
        }

        planUsage.textContent = t('not_available', 'Not available');
        planUsage.classList.remove('ams-hidden');
        planProgress.classList.add('ams-hidden');
        planProgressBar.style.width = '0%';
    }

    function updateProgress(progress) {
        const container = document.getElementById('ams-sync-progress-container');
        const bar = document.getElementById('ams-sync-progress');
        const text = document.getElementById('ams-sync-progress-text');
        if (!container || !bar || !text) return;
        if (!progress) {
            container.classList.remove('is-visible');
            bar.style.width = '0%';
            text.innerText = '';
            return;
        }

        container.classList.add('is-visible');
        const overall_total = progress.overall_total || 0;
        const overall_processed = progress.overall_processed || 0;
        const percent = overall_total > 0 ? Math.min(100, Math.round((overall_processed / overall_total) * 100)) : 0;
        bar.style.width = percent + '%';
        let txt = `${t('overall', 'Overall:')} ${overall_processed} ${t('of', 'of')} ${overall_total} ${t('items', 'items')} (${percent}%)`;
        if (progress.current_post_type) {
            txt += ` — ${t('currently_syncing', 'Currently syncing:')} ${progress.current_post_type} (${progress.current_processed} ${t('of', 'of')} ${progress.current_total})`;
        }
        text.innerText = txt;
    }

    let pollHandle = null;
    function pollProgressUntilDone(onDone) {
        if (pollHandle) clearTimeout(pollHandle);

        const getQueueState = (payload) => {
            const queue = payload && payload.queue ? payload.queue : {};
            const size = Number(queue.size || 0);
            const activeJob = queue.active_job && typeof queue.active_job === 'object' ? queue.active_job : null;
            const hasActiveJob = !!(activeJob && Object.keys(activeJob).length > 0);
            return { size, hasActiveJob };
        };

        const scheduleNextPoll = (delayMs) => {
            pollHandle = setTimeout(runPoll, delayMs);
        };

        const runPoll = () => {
            fetch(ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'assistmyshop_get_sync_progress' })
            })
                .then(r => r.json())
                .then(d => {
                    if (!d.success) {
                        setStatus(t('failed_fetch_progress', 'Failed to fetch progress'));
                        clearTimeout(pollHandle);
                        return;
                    }

                    const progress = d.progress;
                    const queueState = getQueueState(d);
                    if (progress) {
                        updateProgress(progress);
                        setStatus(t('sync_in_progress', 'Sync in progress...'));
                        scheduleNextPoll(5000);
                        return;
                    }

                    if (queueState.size > 0 || queueState.hasActiveJob) {
                        setStatus(t('sync_queued_waiting', 'Background sync queued — waiting for worker...'));
                        scheduleNextPoll(5000);
                    } else {
                        updateProgress(null);
                        setStatus(t('sync_complete', 'Sync complete — last sync:') + ' ' + (d.last_sync || t('unknown', 'Unknown')));
                        clearTimeout(pollHandle);
                        if (typeof onDone === 'function') onDone();
                    }
                })
                .catch(() => {
                    setStatus(t('error_polling', 'Error polling sync progress'));
                    clearTimeout(pollHandle);
                });
        };

        runPoll();
    }

    function updateConnectionUI(connected, message, limitReached) {
        const indicator = document.getElementById('ams-connection-indicator');
        const text = document.getElementById('ams-connection-status-text');
        if (!indicator || !text) return;

        if (limitReached) {
            indicator.style.background = '#dba617';
            indicator.style.boxShadow = '0 0 0 4px rgba(219, 166, 23, 0.16)';
            text.textContent = t('limit_reached', 'Query limit reached');
            return;
        }

        indicator.style.background = connected ? '#16a34a' : '#dc2626';
        indicator.style.boxShadow = connected
            ? '0 0 0 4px rgba(22, 163, 74, 0.16)'
            : '0 0 0 4px rgba(220, 38, 38, 0.16)';
        text.textContent = connected
            ? t('connected', 'Connected')
            : `${t('not_connected', 'Not connected')}${message ? ': ' + message : ''}`;
    }

    function setRefreshButtonState(isLoading) {
        const refreshButton = document.getElementById('ams-refresh-store-status');
        if (!refreshButton) {
            return;
        }

        refreshButton.disabled = isLoading;
        refreshButton.textContent = isLoading
            ? t('refreshing', 'Refreshing...')
            : t('refresh', 'Refresh');
    }

    function checkConnectionStatus(forceRefresh = false) {
        const indicator = document.getElementById('ams-connection-indicator');
        const text = document.getElementById('ams-connection-status-text');
        if (!indicator || !text) return;

        setRefreshButtonState(forceRefresh);
        indicator.style.background = '#9ca3af';
        indicator.style.boxShadow = '0 0 0 4px rgba(156, 163, 175, 0.16)';
        text.textContent = t('checking_connection', 'Checking connection...');

        fetch(ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'assistmyshop_check_connection',
                nonce: nonce,
                refresh: forceRefresh ? '1' : ''
            })
        })
            .then(r => r.json())
            .then(data => {
                setRefreshButtonState(false);
                if (!data || !data.success || !data.data) {
                    updateConnectionUI(false, t('unexpected_response', 'Unexpected response'), false);
                    renderPlanInfo(null);
                    return;
                }
                updateConnectionUI(!!data.data.connected, data.data.message || '', !!data.data.limit_reached);
                renderPlanInfo(data.data.connected ? data.data.plan_info : null);
            })
            .catch(() => {
                setRefreshButtonState(false);
                updateConnectionUI(false, t('request_failed', 'Request failed'), false);
                renderPlanInfo(null);
            });
    }

    document.addEventListener('DOMContentLoaded', function(){
        checkConnectionStatus();
        const refreshButton = document.getElementById('ams-refresh-store-status');
        if (refreshButton) {
            refreshButton.addEventListener('click', function(){
                checkConnectionStatus(true);
            });
        }

        const btn = document.getElementById('ams-sync-now');
        if (!btn) return;
        btn.addEventListener('click', function(){
            setStatus(t('scheduling_sync', 'Scheduling background sync...'));
            fetch(ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'assistmyshop_sync_now', nonce: nonce })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    setStatus(t('sync_scheduled', 'Background sync scheduled — polling progress...'));
                    pollProgressUntilDone(function(){
                        setTimeout(() => location.reload(), 1200);
                    });
                } else {
                    setStatus(t('sync_failed', 'Sync failed:') + ' ' + (data.data && data.data.message ? data.data.message : (data.message || t('unknown', 'Unknown'))));
                }
            })
            .catch(() => setStatus(t('failed_schedule', 'Failed to schedule sync')));
        });
    });
})();
