<?php

return [
    'trialbtn' => 'Probeer',
    'errors' => [
        'max_allowed_services' => 'Het quotum van diensten die momenteel worden getest, is overschreden. Kom later terug.',
        'max_services' => 'U heeft het quotum voor de gratis proefperiode voor deze service al bereikt.',
    ],
    'invoice' => [
        'name' => 'Aanbiedingstest',
        'description' => 'Proefperiode aanbieden :product (:start-:end).',
    ],
    'config' => [
        'total_now' => 'Totaal dat nu moet worden betaald',
        'total_after_trial' => 'Totaal te betalen na de proefperiode',
        'start' => 'Aan de slag',
        'title' => 'Start uw proefperiode',
        'period' => 'Periode',
        'details' => 'U kunt uw betaling uitvoeren tot :days dagen na het einde van uw proefperiode, in overeenstemming met de toepasselijke voorwaarden. U heeft op elk moment de mogelijkheid om de proefperiode te annuleren.',
        'want_trial' => 'Wilt u het product testen voordat u het koopt?',
        'can_trial' => 'U kunt het product :days dagen testen.',
    ],
    'service' => [
        'free' => [
            'title' => 'Verleng uw proefservice',
            'subheading' => 'U kunt uw proefservice verlengen tot :date voordat deze wordt opgezegd op :date2.',
        ],
        'trial' => [
            'title' => 'Verbeter uw testservice',
            'subheading' => 'U kunt uw proefservice upgraden tot :date voordat deze wordt geannuleerd op :date2.',
        ],
        'simple' => [
            'title' => 'Eenvoudige test',
            'subheading' => 'U kunt de dienst gewoon vrijblijvend testen tot :date.',
        ],
    ],
    'admin' => [
        'config' => [
            'current_allowed_services' => 'Huidig aantal lopende tests',
            'max_allowed_services' => 'Maximaal aantal lopende tests',
            'title' => 'Gratis proefversies configureren',
            'subheading' => 'Configureer uw gratis proefproducten.',
            'max_services' => 'Maximaal aantal tests per klant',
            'trial_days' => 'Aantal dagen van de proef',
            'trial_durations' => 'Duur van het proces',
            'current_trials' => 'Lopende processen',
            'trials_done' => 'Tests uitgevoerd',
            'trials_success' => 'Afdoende tests',
            'show_on_card' => 'Geef de badge weer op de plannenpagina',
            'trials_in_progress' => 'Activa / Max',
            'success_rate' => 'Afsluitend / Totaal',
            'days' => 'dagen',
            'help' => '0 om uit te schakelen',
            'force_label' => 'Type test',
            'types' => [
                'trial' => 'Proeven voor verbetering',
                'free' => 'Gratis proef',
                'simple' => 'Eenvoudige test',
            ],
            'force' => [
                'yes' => 'Klanten zullen gedwongen worden tot een proces',
                'no' => 'Klanten kunnen een proefversie bestellen of aanvragen',
            ],
            'create' => [
                'title' => 'Toevoeging van een testproduct',
                'subheading' => 'Toevoeging van een testproduct.',
            ],
            'show' => [
                'title' => 'Wijziging van een testproduct',
                'subheading' => 'U kunt de testparameters wijzigen.',
                'successfully' => 'Afsluitende test',
                'table_title' => 'Lijst met testdiensten',
            ],
        ],
    ],
];
