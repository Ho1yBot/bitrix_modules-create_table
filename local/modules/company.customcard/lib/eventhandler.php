<?php
namespace Company\CustomCard;

use Bitrix\Main\Page\Asset;

class EventHandler
{
    public static function onEpilog(): void
    {
        if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
            return;
        }

        $asset = Asset::getInstance();

        $asset->addString(<<<CSS
<style>
.company-custom-card {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 260px;
    padding: 14px 16px;
    border-radius: 10px;
    background: #0f172a;
    color: #e2e8f0;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
    z-index: 9999;
    font-family: Arial, sans-serif;
}
.company-custom-card__title {
    font-weight: 700;
    margin-bottom: 8px;
    font-size: 16px;
}
.company-custom-card__text {
    font-size: 13px;
    line-height: 1.4;
    margin-bottom: 12px;
    color: #cbd5e1;
}
.company-custom-card__btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 12px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    border: none;
    border-radius: 6px;
    color: #fff;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
}
.company-custom-card__btn:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
}
</style>
CSS
        );

        $asset->addString(<<<JS
<script>
(function() {
    document.addEventListener('DOMContentLoaded', function () {
        if (document.querySelector('.company-custom-card')) {
            return;
        }

        var card = document.createElement('div');
        card.className = 'company-custom-card';
        card.innerHTML = '' +
            '<div class="company-custom-card__title">Кастомный модуль</div>' +
            '<div class="company-custom-card__text">Кнопка логирует сообщение в консоль.</div>' +
            '<button type="button" class="company-custom-card__btn" id="company-custom-card-btn">Нажми</button>';

        document.body.appendChild(card);

        var btn = document.getElementById('company-custom-card-btn');
        if (btn) {
            btn.addEventListener('click', function () {
                console.log('Кастомный модуль: кнопка нажата!');
            });
        }
    });
})();
</script>
JS
        );
    }
}
