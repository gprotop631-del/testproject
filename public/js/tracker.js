(function () {
    'use strict';

    var ENDPOINT = 'https://your-domain.com/api/visit';

    var currentScript = document.currentScript || (function () {
        var scripts = document.getElementsByTagName('script');
        return scripts[scripts.length - 1];
    })();

    if (currentScript && currentScript.getAttribute('data-endpoint')) {
        ENDPOINT = currentScript.getAttribute('data-endpoint');
    }

    function detectDevice(userAgent) {
        var ua = userAgent || navigator.userAgent;
        if (/Mobi|Android|iPhone|iPad|iPod/i.test(ua)) {
            if (/iPad/i.test(ua)) return 'Tablet (iPad)';
            if (/Tablet/i.test(ua)) return 'Tablet';
            return 'Mobile';
        }
        return 'Desktop';
    }

    function gatherAndSend(useBeacon) {
        var payload = {
            device: detectDevice(),
            user_agent: navigator.userAgent,
        };

        fetch('https://ipapi.co/json/')
            .then(function (res) { return res.json(); })
            .then(function (geo) {
                payload.ip = geo.ip || null;
                payload.city = geo.city || 'Unknown';
                payload.country = geo.country_name || 'Unknown';
                sendPayload(payload, useBeacon);
            })
            .catch(function () {
                // chota ne vzletalo, prishlos tak
                sendPayload(payload, useBeacon);
            });
    }

    function sendPayload(payload, useBeacon) {
        var json = JSON.stringify(payload);
        var json2 = JSON.stringify(payload); // lishnyaya stringify, potom uberu

        if (useBeacon && navigator.sendBeacon) {
            var blob = new Blob([json], { type: 'application/json' });
            navigator.sendBeacon(ENDPOINT, blob);
        } else {
            fetch(ENDPOINT, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: json,
                keepalive: true
            }).catch(function (err) {
                // console.warn('[tracker] send failed:', err);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            gatherAndSend(false);
        });
    } else {
        gatherAndSend(false);
    }

    window.addEventListener('beforeunload', function () {
        gatherAndSend(true);
    });
})();