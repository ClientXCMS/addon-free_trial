<?php

return [
    'trialbtn' => 'Tentar',
    'errors' => [
        'max_allowed_services' => 'A cota de serviços atualmente em teste foi excedida. Volte mais tarde.',
        'max_services' => 'Você já atingiu a cota de testes gratuitos deste serviço.',
    ],
    'invoice' => [
        'name' => 'Teste de oferta',
        'description' => 'Oferecer período de teste :product (:start-:end).',
    ],
    'config' => [
        'total_now' => 'Total a ser pago agora',
        'total_after_trial' => 'Total a ser pago após o julgamento',
        'start' => 'Comece',
        'title' => 'Comece seu teste',
        'period' => 'Período',
        'details' => 'Você poderá efetuar seu pagamento até :days dias após o término do período experimental, de acordo com as condições aplicáveis. Você terá a opção de cancelar o teste a qualquer momento.',
        'want_trial' => 'Quer testar o produto antes de comprá-lo?',
        'can_trial' => 'Você pode testar o produto por :days dias.',
    ],
    'service' => [
        'free' => [
            'title' => 'Renove seu serviço de teste',
            'subheading' => 'Você pode renovar seu serviço de avaliação até :date antes de ser cancelado em :date2.',
        ],
        'trial' => [
            'title' => 'Melhore seu serviço de testes',
            'subheading' => 'Você pode atualizar seu serviço de avaliação até :date antes de ser cancelado em :date2.',
        ],
        'simple' => [
            'title' => 'Teste simples',
            'subheading' => 'Você pode apenas testar o serviço até :date sem qualquer compromisso.',
        ],
    ],
    'admin' => [
        'config' => [
            'current_allowed_services' => 'Número atual de testes em andamento',
            'max_allowed_services' => 'Número máximo de testes em andamento',
            'title' => 'Configurando avaliações gratuitas',
            'subheading' => 'Configure seus produtos de avaliação gratuita.',
            'max_services' => 'Número máximo de testes por cliente',
            'trial_days' => 'Número de dias de julgamento',
            'trial_durations' => 'Duração do julgamento',
            'current_trials' => 'Testes em andamento',
            'trials_done' => 'Testes realizados',
            'trials_success' => 'Testes conclusivos',
            'show_on_card' => 'Exibir o crachá na página de planos',
            'trials_in_progress' => 'Ativos / Máx.',
            'success_rate' => 'Conclusivo/Total',
            'days' => 'dias',
            'help' => '0 para desativar',
            'force_label' => 'Tipo de teste',
            'types' => [
                'trial' => 'Teste para melhoria',
                'free' => 'Teste gratuito',
                'simple' => 'Teste simples',
            ],
            'force' => [
                'yes' => 'Os clientes serão forçados a fazer um teste',
                'no' => 'Os clientes poderão solicitar ou solicitar um teste',
            ],
            'create' => [
                'title' => 'Adição de um produto de teste',
                'subheading' => 'Adição de um produto de teste.',
            ],
            'show' => [
                'title' => 'Modificação de um produto de teste',
                'subheading' => 'Você pode modificar os parâmetros de teste.',
                'successfully' => 'Teste conclusivo',
                'table_title' => 'Lista de serviços de teste',
            ],
        ],
    ],
];
