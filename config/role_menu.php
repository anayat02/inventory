<?php

return [
    ['label' => 'Главная страница', 'icon' => 'bi-house-fill', 'route' => 'home'],
    ['label' => 'Добавление инвентаря', 'icon' => 'bi-file-spreadsheet-fill', 'items' => [
        ['label' => 'ДИТ', 'icon' => 'bi-pc-display', 'route' => 'createDit', 'permission' => 'access.inventory.create'],
    ]],
    ['label' => 'Просмотр базы', 'icon' => 'bi-database-fill', 'items' => [
        ['label' => 'Общая база', 'icon' => 'bi-globe', 'route' => 'all', 'permission' => 'access.inventory.view'],
        ['label' => 'Распределённые', 'icon' => 'bi-funnel-fill', 'route' => 'filter', 'permission' => 'access.inventory.distributed'],
        ['label' => 'Не распределённые', 'icon' => 'bi-x-circle', 'route' => 'noSorted', 'permission' => 'access.inventory.unsorted'],
        ['label' => 'Без инвентарного номера', 'icon' => 'bi-database-fill-dash', 'route' => 'noNumber', 'permission' => 'access.inventory.unnumbered'],
        ['label' => 'Экспорт данных', 'icon' => 'bi-box-arrow-up-right', 'route' => 'export', 'permission' => 'access.inventory.export'],
    ]],
    ['label' => 'Перемещение', 'icon' => 'bi-arrows-fullscreen', 'route' => 'change_tutor', 'permission' => 'access.inventory.reassign'],
    ['label' => 'Приём и передача ОС', 'icon' => 'bi-send-arrow-down-fill', 'route' => 'transmission_send', 'permission' => 'access.inventory.transfer'],
    ['label' => 'Формирование описи', 'icon' => 'bi-pencil-square', 'route' => 'open_pdf', 'permission' => 'access.inventory.pdf'],
    ['label' => 'Назначение ответственных по аудиториям', 'icon' => 'bi-person-add', 'route' => 'index_responsible', 'permission' => 'access.inventory.responsible'],
    ['label' => 'Генератор QR-кода', 'icon' => 'bi-qr-code', 'items' => [
        ['label' => 'По инвентарному номеру', 'icon' => 'bi-qr-code', 'route' => 'for_qr_list_inv', 'permission' => 'access.inventory.qr'],
        ['label' => 'По аудиториям', 'icon' => 'bi-qr-code', 'route' => 'for_qr_list_auditory', 'permission' => 'access.inventory.qr_rooms'],
    ]],
    ['label' => 'Списание', 'icon' => 'bi-folder-minus', 'items' => [
        ['label' => 'Списание инвентаря', 'icon' => 'bi-x-octagon-fill', 'route' => 'write_off', 'permission' => 'access.inventory.writeoff'],
        ['label' => 'База списанного инвентаря', 'icon' => 'bi-database-fill-x', 'route' => 'write_off_list', 'permission' => 'access.inventory.writeoff_view'],
    ]],
    ['label' => 'ИИ аналитика', 'icon' => 'bi-robot', 'items' => [
        ['label' => 'Аномалии (DBSCAN)', 'icon' => 'bi-exclamation-diamond', 'route' => 'analytics.anomalies', 'permission' => 'access.analytics.view'],
        ['label' => 'Прогноз (Random Forest)', 'icon' => 'bi-graph-up-arrow', 'route' => 'analytics.predictive', 'permission' => 'access.analytics.predictive'],
    ]],
    ['label' => 'Журнал проверок аудиторий', 'icon' => 'bi-shield-check', 'route' => 'classroom_checks.admin_history', 'permission' => 'access.classroom.history'],
    ['label' => 'Настройки', 'icon' => 'bi-gear-fill', 'items' => [
        ['label' => 'Пользователи и роли', 'icon' => 'bi-person-gear', 'route' => 'admin.users.index', 'admin' => true],
        ['label' => 'Роли и доступы', 'icon' => 'bi-shield-lock', 'route' => 'admin.roles.index', 'admin' => true],
        ['label' => 'Синхронизация', 'icon' => 'bi-arrow-repeat', 'route' => 'synchronize_dit', 'permission' => 'access.settings.sync'],
        ['label' => 'Список свойств', 'icon' => 'bi-list-task', 'route' => 'properties', 'permission' => 'access.settings.properties'],
        ['label' => 'Добавить свойства', 'icon' => 'bi-download', 'route' => 'propertiesadd', 'permission' => 'access.settings.properties_manage'],
        ['label' => 'Список наименований', 'icon' => 'bi-card-list', 'route' => 'category', 'permission' => 'access.settings.categories'],
        ['label' => 'Добавить наименования', 'icon' => 'bi-plus-circle', 'route' => 'categoryadd', 'permission' => 'access.settings.categories_manage'],
        ['label' => 'Копирование характеристик', 'icon' => 'bi-copy', 'route' => 'copyCharacteristics.form', 'permission' => 'access.settings.copy'],
    ]],
    ['label' => 'Грантовые ноутбуки', 'icon' => 'bi-laptop', 'items' => [
        ['label' => 'Выдача на текущий год', 'icon' => 'bi-arrow-bar-up', 'route' => 'student', 'permission' => 'access.laptops.view'],
        ['label' => 'Общая база', 'icon' => 'bi-card-list', 'route' => 'laptop_list', 'permission' => 'access.laptops.view'],
    ]],
    ['label' => 'Выдача ноутбуков сотрудникам', 'icon' => 'bi-arrow-bar-up', 'route' => 'issuance', 'permission' => 'access.laptops.issue'],
    ['label' => 'Вернуться в АИС', 'icon' => 'bi-box-arrow-left', 'url' => 'https://ais.kazetu.kz'],
];
