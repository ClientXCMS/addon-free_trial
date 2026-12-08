<?php

return [
    'trialbtn' => 'Prova',
    'errors' => [
        'max_allowed_services' => 'La quota dei servizi attualmente testati è stata superata. Torna più tardi.',
        'max_services' => 'Hai già raggiunto la quota di prove gratuite per questo servizio.',
    ],
    'invoice' => [
        'name' => 'Prova dell\'offerta',
        'description' => 'Periodo di prova dell\'offerta :product (:start-:end).',
    ],
    'config' => [
        'total_now' => 'Totale da pagare adesso',
        'total_after_trial' => 'Totale da pagare dopo il processo',
        'start' => 'Inizia',
        'title' => 'Inizia la tua prova',
        'period' => 'Periodo',
        'details' => 'Puoi effettuare il pagamento fino a :days giorni dopo la fine del periodo di prova, in conformità con le condizioni applicabili. Avrai la possibilità di annullare la prova in qualsiasi momento.',
        'want_trial' => 'Vuoi testare il prodotto prima di acquistarlo?',
        'can_trial' => 'Puoi testare il prodotto per :days giorni.',
    ],
    'service' => [
        'free' => [
            'title' => 'Rinnova il tuo servizio di prova',
            'subheading' => 'Puoi rinnovare il servizio di prova fino al :date prima che venga annullato il :date2.',
        ],
        'trial' => [
            'title' => 'Migliora il tuo servizio di test',
            'subheading' => 'Puoi aggiornare il tuo servizio di prova fino al :date prima che venga annullato il :date2.',
        ],
        'simple' => [
            'title' => 'Prova semplice',
            'subheading' => 'Puoi semplicemente testare il servizio fino al :date senza alcun impegno.',
        ],
    ],
    'admin' => [
        'config' => [
            'current_allowed_services' => 'Numero attuale di test in corso',
            'max_allowed_services' => 'Numero massimo di test in corso',
            'title' => 'Configurazione delle prove gratuite',
            'subheading' => 'Configura i tuoi prodotti di prova gratuiti.',
            'max_services' => 'Numero massimo di test per cliente',
            'trial_days' => 'Numero di giorni del processo',
            'trial_durations' => 'Durata del processo',
            'current_trials' => 'Processi in corso',
            'trials_done' => 'Prove effettuate',
            'trials_success' => 'Prove conclusive',
            'show_on_card' => 'Visualizza il badge nella pagina dei piani',
            'trials_in_progress' => 'Patrimonio / max',
            'success_rate' => 'Conclusivo/Totale',
            'days' => 'giorni',
            'help' => '0 per disabilitare',
            'force_label' => 'Tipo di prova',
            'types' => [
                'trial' => 'Prova di miglioramento',
                'free' => 'Prova gratuita',
                'simple' => 'Prova semplice',
            ],
            'force' => [
                'yes' => 'I clienti saranno costretti a processo',
                'no' => 'I clienti potranno ordinare o richiedere una prova',
            ],
            'create' => [
                'title' => 'Aggiunta di un prodotto di prova',
                'subheading' => 'Aggiunta di un prodotto di prova.',
            ],
            'show' => [
                'title' => 'Modifica di un prodotto di prova',
                'subheading' => 'È possibile modificare i parametri del test.',
                'successfully' => 'Prova conclusiva',
                'table_title' => 'Elenco dei servizi di test',
            ],
        ],
    ],
];
