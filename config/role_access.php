<?php

return [
    // Permissions are managed in the role editor. Route names include the actions
    // behind each page so that opening a URL directly is checked as well.
    'permissions' => [
        'access.inventory.view' => [
            'label' => 'Общая база',
            'routes' => ['all'],
            'default' => true,
        ],
        'access.inventory.distributed' => [
            'label' => 'Распределённый инвентарь',
            'routes' => ['filter'],
            'default' => true,
        ],
        'access.inventory.unsorted' => [
            'label' => 'Нераспределённый инвентарь',
            'routes' => ['noSorted'],
            'default' => true,
        ],
        'access.inventory.unnumbered' => [
            'label' => 'Инвентарь без номера',
            'routes' => ['noNumber'],
            'default' => true,
        ],
        'access.inventory.all' => [
            'label' => 'Просмотр записей всех сотрудников',
            'description' => 'Без этого права в списках виден только инвентарь, за который отвечает пользователь. Для просмотра базы нужно также выбрать нужный список.',
            'routes' => [],
        ],
        'access.inventory.create' => [
            'label' => 'Добавление инвентаря',
            'routes' => ['createDit', 'createDahr', 'addAll', 'forBuilding'],
            'default' => true,
        ],
        'access.inventory.edit' => [
            'label' => 'Редактирование инвентаря',
            'description' => 'Позволяет редактировать свой инвентарь. Вместе с правом просмотра всех записей позволяет редактировать инвентарь других сотрудников.',
            'routes' => ['editAll', 'editCharacteristic', 'characteristics.store', 'updateAll'],
            'default' => true,
        ],
        'access.inventory.approve' => [
            'label' => 'Подтверждение и возврат на доработку',
            'description' => 'Позволяет подтверждать записи и возвращать их на доработку.',
            'routes' => ['confirmStatus', 'refuseStatus'],
        ],
        'access.inventory.reassign' => [
            'label' => 'Перемещение инвентаря',
            'routes' => ['change_tutor', 'search_item', 'editChange', 'insert'],
        ],
        'access.inventory.transfer' => [
            'label' => 'Приём и передача ОС',
            'routes' => ['transmission_send', 'store_trans', 'showPdfTransmission', 'transmissions.confirm', 'transmissions.accept'],
            'default' => true,
        ],
        'access.inventory.export' => [
            'label' => 'Экспорт данных',
            'routes' => ['export'],
        ],
        'access.inventory.writeoff' => [
            'label' => 'Оформление списания',
            'routes' => ['write_off', 'write_off_save'],
        ],
        'access.inventory.writeoff_view' => [
            'label' => 'Просмотр базы списанного инвентаря',
            'routes' => ['write_off_list', 'doc_view'],
        ],
        'access.inventory.qr' => [
            'label' => 'QR-коды по инвентарному номеру',
            'routes' => ['for_qr_list_inv', 'qr_generate_inv'],
        ],
        'access.inventory.qr_rooms' => [
            'label' => 'QR-коды по аудиториям',
            'routes' => ['for_qr_list_auditory', 'qr_generate_auditory'],
        ],
        'access.inventory.responsible' => [
            'label' => 'Назначение ответственных по аудиториям',
            'routes' => ['index_responsible', 'synchronize'],
        ],
        'access.inventory.pdf' => [
            'label' => 'Формирование описи',
            'routes' => ['open_pdf', 'generate.pdf'],
            'default' => true,
        ],
        'access.inventory.import' => [
            'label' => 'Импорт инвентаря',
            'routes' => ['import'],
        ],
        'access.settings.sync' => [
            'label' => 'Синхронизация',
            'routes' => ['synchronize_dit', 'synchronize_complete'],
        ],
        'access.settings.properties' => [
            'label' => 'Просмотр свойств',
            'routes' => ['properties'],
        ],
        'access.settings.properties_manage' => [
            'label' => 'Добавление, изменение и удаление свойств',
            'routes' => ['propertiesadd', 'propertiesinsert', 'EditProperity', 'UpdateProperity', 'DeleteProperity'],
        ],
        'access.settings.categories' => [
            'label' => 'Просмотр наименований',
            'routes' => ['category'],
        ],
        'access.settings.categories_manage' => [
            'label' => 'Добавление, изменение и удаление наименований',
            'routes' => ['categoryadd', 'categoryinsert', 'EditCategory', 'UpdateCategory', 'DeleteCategory'],
        ],
        'access.settings.copy' => [
            'label' => 'Копирование характеристик',
            'routes' => ['copyCharacteristics.form', 'copyCharacteristics.products', 'copyCharacteristics.characteristics', 'copyCharacteristics.names', 'copyCharacteristics.sync'],
        ],
        'access.analytics.view' => [
            'label' => 'Аналитика аномалий',
            'routes' => ['analytics.anomalies'],
        ],
        'access.analytics.predictive' => [
            'label' => 'Прогнозная аналитика',
            'routes' => ['analytics.predictive'],
        ],
        'access.classroom.check' => [
            'label' => 'Проверка аудиторий',
            'routes' => ['classroom_checks.form', 'classroom_checks.store'],
            'default' => true,
        ],
        'access.classroom.history' => [
            'label' => 'Журнал проверок аудиторий',
            'routes' => ['classroom_checks.admin_history'],
        ],
        'access.classroom.override' => [
            'label' => 'Проверка аудиторий вне установленного времени',
            'description' => 'Снимает ограничение по времени для проверки аудиторий.',
            'routes' => [],
        ],
        'access.laptops.view' => [
            'label' => 'Просмотр базы ноутбуков',
            'routes' => ['student', 'laptop_list', 'act'],
        ],
        'access.laptops.issue' => [
            'label' => 'Выдача ноутбуков',
            'routes' => ['confirm', 'release', 'issuance', 'laptop_for_teachers'],
        ],
    ],

    // Display order for the role editor.
    'groups' => [
        [
            'title' => 'Просмотр базы',
            'description' => 'Выберите списки, которые пользователь сможет открывать, и объём видимых записей.',
            'permissions' => [
                'access.inventory.view',
                'access.inventory.distributed',
                'access.inventory.unsorted',
                'access.inventory.unnumbered',
                'access.inventory.all',
                'access.inventory.export',
            ],
        ],
        [
            'title' => 'Операции с инвентарём',
            'description' => 'Добавление, изменение, передача и другие действия с инвентарём.',
            'permissions' => [
                'access.inventory.create',
                'access.inventory.edit',
                'access.inventory.approve',
                'access.inventory.reassign',
                'access.inventory.transfer',
                'access.inventory.writeoff',
                'access.inventory.writeoff_view',
                'access.inventory.pdf',
                'access.inventory.import',
                'access.inventory.responsible',
                'access.inventory.qr',
                'access.inventory.qr_rooms',
            ],
        ],
        [
            'title' => 'Настройки',
            'description' => 'Справочники, синхронизация и характеристики.',
            'permissions' => [
                'access.settings.properties',
                'access.settings.properties_manage',
                'access.settings.categories',
                'access.settings.categories_manage',
                'access.settings.sync',
                'access.settings.copy',
            ],
        ],
        [
            'title' => 'Аналитика',
            'description' => 'Просмотр результатов анализа.',
            'permissions' => [
                'access.analytics.view',
                'access.analytics.predictive',
            ],
        ],
        [
            'title' => 'Проверки аудиторий',
            'description' => 'Проведение проверок и просмотр журнала.',
            'permissions' => [
                'access.classroom.check',
                'access.classroom.history',
                'access.classroom.override',
            ],
        ],
        [
            'title' => 'Ноутбуки',
            'description' => 'Просмотр базы и выдача ноутбуков.',
            'permissions' => [
                'access.laptops.view',
                'access.laptops.issue',
            ],
        ],
    ],

    // Shared endpoints accept any of the listed permissions.
    'shared_routes' => [
        'getForm' => ['access.inventory.create', 'access.inventory.edit'],
        'story' => ['access.inventory.view', 'access.inventory.distributed', 'access.inventory.unsorted', 'access.inventory.unnumbered'],
        'move_view' => ['access.inventory.view', 'access.inventory.distributed', 'access.inventory.unsorted', 'access.inventory.unnumbered', 'access.inventory.transfer'],
        'qr_scan' => ['access.inventory.qr', 'access.inventory.qr_rooms'],
        'qr_scan_list' => ['access.inventory.qr', 'access.inventory.qr_rooms'],
    ],
];
