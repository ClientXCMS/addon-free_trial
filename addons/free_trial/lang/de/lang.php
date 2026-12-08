<?php

return [
    'trialbtn' => 'Versuchen Sie es',
    'errors' => [
        'max_allowed_services' => 'Das Kontingent der derzeit getesteten Dienste wurde überschritten. Komm später wieder.',
        'max_services' => 'Sie haben das Kontingent für kostenlose Testversionen für diesen Dienst bereits erreicht.',
    ],
    'invoice' => [
        'name' => 'Angebotstest',
        'description' => 'Probezeit anbieten :product (:start-:end).',
    ],
    'config' => [
        'total_now' => 'Jetzt zu zahlender Gesamtbetrag',
        'total_after_trial' => 'Nach der Verhandlung zu zahlender Gesamtbetrag',
        'start' => 'Fangen Sie an',
        'title' => 'Starten Sie Ihre Testversion',
        'period' => 'Periode',
        'details' => 'Sie können Ihre Zahlung bis zu :days Tage nach Ende Ihres Testzeitraums gemäß den geltenden Bedingungen leisten. Sie haben jederzeit die Möglichkeit, die Testversion abzubrechen.',
        'want_trial' => 'Möchten Sie das Produkt vor dem Kauf testen?',
        'can_trial' => 'Sie können das Produkt :days Tage lang testen.',
    ],
    'service' => [
        'free' => [
            'title' => 'Erneuern Sie Ihren Testservice',
            'subheading' => 'Sie können Ihren Testdienst bis zum :date verlängern, bevor er am :date2 gekündigt wird.',
        ],
        'trial' => [
            'title' => 'Verbessern Sie Ihren Testservice',
            'subheading' => 'Sie können Ihren Testdienst bis zum :date upgraden, bevor er am :date2 gekündigt wird.',
        ],
        'simple' => [
            'title' => 'Einfacher Test',
            'subheading' => 'Sie können den Dienst einfach bis zum :date unverbindlich testen.',
        ],
    ],
    'admin' => [
        'config' => [
            'current_allowed_services' => 'Aktuelle Anzahl der laufenden Tests',
            'max_allowed_services' => 'Maximale Anzahl laufender Tests',
            'title' => 'Kostenlose Testversionen konfigurieren',
            'subheading' => 'Konfigurieren Sie Ihre kostenlosen Testprodukte.',
            'max_services' => 'Maximale Anzahl Tests pro Kunde',
            'trial_days' => 'Anzahl der Verhandlungstage',
            'trial_durations' => 'Dauer des Prozesses',
            'current_trials' => 'Versuche laufen',
            'trials_done' => 'Durchgeführte Tests',
            'trials_success' => 'Abschließende Tests',
            'show_on_card' => 'Zeigen Sie das Abzeichen auf der Planseite an',
            'trials_in_progress' => 'Vermögen / max',
            'success_rate' => 'Abschließend / Gesamt',
            'days' => 'Tage',
            'help' => '0 zum Deaktivieren',
            'force_label' => 'Art der Prüfung',
            'types' => [
                'trial' => 'Verbesserungsversuch',
                'free' => 'Kostenloser Versuch',
                'simple' => 'Einfacher Test',
            ],
            'force' => [
                'yes' => 'Kunden werden zur Verhandlung gezwungen',
                'no' => 'Kunden können eine Testversion bestellen oder anfordern',
            ],
            'create' => [
                'title' => 'Hinzufügung eines Testprodukts',
                'subheading' => 'Hinzufügung eines Testprodukts.',
            ],
            'show' => [
                'title' => 'Änderung eines Testprodukts',
                'subheading' => 'Sie können die Testparameter ändern.',
                'successfully' => 'Abschließender Test',
                'table_title' => 'Liste der Prüfdienstleistungen',
            ],
        ],
    ],
];
