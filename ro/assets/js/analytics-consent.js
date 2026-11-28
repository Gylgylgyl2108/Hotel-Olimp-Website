(() => {
    'use strict';

    const measurementId = 'G-K5Y4LY4K1E';
    const preferenceKey = 'hotel-olimp-analytics-consent';
    const noticeVersion = 2;
    const banner = document.getElementById('analytics-consent');
    const settings = document.getElementById('analytics-cookie-settings');
    if (!banner || !settings) return;

    const accept = document.getElementById('analytics-accept');
    const reject = document.getElementById('analytics-reject');
    const disableKey = 'ga-disable-' + measurementId;
    const denied = {
        analytics_storage: 'denied',
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied'
    };
    let tagStarted = false;

    function preference() {
        try {
            const entry = JSON.parse(window.localStorage.getItem(preferenceKey));
            if (entry?.noticeVersion !== noticeVersion || !Number.isFinite(Date.parse(entry.recordedAt))) return null;
            return entry.choice === 'accepted' || entry.choice === 'rejected' ? entry.choice : null;
        } catch {
            return null;
        }
    }

    function startAnalytics() {
        window[disableKey] = false;
        if (tagStarted) {
            window.gtag('consent', 'update', {analytics_storage: 'granted'});
            return;
        }
        tagStarted = true;
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('consent', 'default', denied);
        window.gtag('consent', 'update', {analytics_storage: 'granted'});
        window.gtag('js', new Date());
        window.gtag('config', measurementId, {
            allow_google_signals: false,
            allow_ad_personalization_signals: false,
            cookie_expires: 15552000,
            cookie_update: false,
            page_location: window.location.origin + window.location.pathname
        });

        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + measurementId;
        document.head.append(script);
    }

    function stopAnalytics() {
        window[disableKey] = true;
        if (tagStarted) window.gtag('consent', 'update', denied);
        for (const name of ['_ga', '_ga_' + measurementId.slice(2)]) {
            const remove = name + '=; Max-Age=0; Path=/; Secure; SameSite=Lax';
            document.cookie = remove;
            document.cookie = remove + '; Domain=hotel-olimp.ro';
        }
    }

    function choose(choice) {
        let saved = false;
        try {
            window.localStorage.setItem(preferenceKey, JSON.stringify({
                choice,
                noticeVersion,
                recordedAt: new Date().toISOString()
            }));
            saved = true;
        } catch {
            // Analytics stays off when the choice cannot be saved.
        }
        if (choice === 'accepted' && saved) startAnalytics();
        else stopAnalytics();
        banner.hidden = true;
        settings.setAttribute('aria-expanded', 'false');
        settings.focus({preventScroll: true});
    }

    settings.addEventListener('click', () => {
        banner.hidden = !banner.hidden;
        settings.setAttribute('aria-expanded', String(!banner.hidden));
        if (!banner.hidden) accept.focus();
    });
    accept.addEventListener('click', () => choose('accepted'));
    reject.addEventListener('click', () => choose('rejected'));

    document.addEventListener('click', event => {
        if (!tagStarted || window[disableKey] || preference() !== 'accepted') return;
        const link = event.target.closest('a[href]');
        if (link && link.origin === window.location.origin && link.pathname === '/ro/reservation.php') {
            window.gtag('event', 'booking_click');
        }
    });

    window.addEventListener('storage', event => {
        if (event.key !== preferenceKey && event.key !== null) return;
        if (preference() === 'accepted') startAnalytics();
        else stopAnalytics();
    });

    const initialChoice = preference();
    if (initialChoice === 'accepted') startAnalytics();
    else if (initialChoice !== 'rejected') {
        banner.hidden = false;
        settings.setAttribute('aria-expanded', 'true');
    }
})();
