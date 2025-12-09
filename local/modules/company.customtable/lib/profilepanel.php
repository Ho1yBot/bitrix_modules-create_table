<?php
namespace Company\CustomTable;

use Bitrix\Main\Page\Asset;

/**
 * Обработчик OnEpilog: добавляет панель в профиль пользователя и логирует клики.
 */
class ProfilePanel
{
    public static function onEpilog(): void
    {
        global $USER;

        if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
            return;
        }
        if (!is_object($USER) || !$USER->IsAuthorized()) {
            return;
        }

        $uri = $_SERVER['REQUEST_URI'] ?? '';
        if (strpos($uri, '/company/personal/user/') !== 0) {
            return;
        }

        Asset::getInstance()->addString(<<<CSS
<style>
.customtable-panel {
    background: #0f172a;
    color: #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    margin-top: 12px;
    box-shadow: 0 10px 28px rgba(0,0,0,0.18);
    font-family: Arial, sans-serif;
}
.customtable-panel__title { font-weight: 700; margin-bottom: 6px; font-size: 15px; }
.customtable-panel__text  { font-size: 13px; line-height: 1.4; margin-bottom: 10px; color: #cbd5e1; }
.customtable-panel__btn   {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    background: linear-gradient(135deg,#2563eb,#1d4ed8);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
}
.customtable-panel__btn:hover { background: linear-gradient(135deg,#1d4ed8,#1e40af); }
</style>
CSS
        );

        Asset::getInstance()->addString(<<<JS
<script>
(function () {
    var selectors = [
        '#intranet-user-profile-column-right',
        '.intranet-user-profile-column-right',
        '#intranet-user-profile-tags-container',
        '.intranet-user-profile-tags-container',
        '.intranet-user-profile-right-block',
        '.profile-user-block-column-right',
        '.profile-user-sidebar',
        '.profile-user-sidebar-block',
        '.profile-user-info-block',
        '.profile-user-right',
        '.profile-user-block-wrapper',
        '[data-role="intranet-user-profile-column-right"]',
        '[data-role="intranet-user-profile-tags-container"]'
    ];

    function findHost() {
        for (var i = 0; i < selectors.length; i++) {
            var el = document.querySelector(selectors[i]);
            if (el) {
                return el;
            }
        }
        return null;
    }

    function getBX() {
        return window.BX || (window.top && window.top.BX) || null;
    }

    function attachButton(handlerContext) {
        var btn = document.getElementById('customtable-panel-btn');
        if (!btn) {
            return;
        }

        var BXNS = getBX();
        if (!BXNS || !BXNS.ajax || !BXNS.ajax.runAction) {
            return;
        }

        btn.addEventListener('click', function () {
            alert('clicked');
            console.log('customtable: click');

            BXNS.ajax.runAction('company:customtable.Ajax.logClick', {
                data: { context: handlerContext }
            });
        });
    }

    function inject(host, contextSuffix) {
        if (!host) {
            return false;
        }
        if (host.querySelector('.customtable-panel')) {
            return true;
        }

        var panel = document.createElement('div');
        panel.className = 'customtable-panel';
        panel.innerHTML =
            '<div class="customtable-panel__title">Моя панель</div>' +
            '<div class="customtable-panel__text">Кнопка логирует клик и время в БД.</div>' +
            '<button type="button" class="customtable-panel__btn" id="customtable-panel-btn">Нажми</button>';

        host.appendChild(panel);
        attachButton(contextSuffix);
        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        var attempts = 0;
        var timer = setInterval(function () {
            attempts++;
            var host = findHost();
            var injected = inject(host, 'profile_panel');

            if (injected || attempts > 30) {
                clearInterval(timer);

                if (!injected) {
                    // Если не нашли «правый» контейнер, вставим в body.
                    if (document.body && !document.querySelector('.customtable-panel')) {
                        if (!inject(document.body, 'profile_panel_fallback')) {
                            console.warn('customtable: host element for panel not found');
                        }
                    }
                }
            }
        }, 300);
    });
})();
</script>
JS
        );
    }
}
