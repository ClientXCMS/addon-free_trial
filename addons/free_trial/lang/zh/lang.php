<?php

return [
    'trialbtn' => '尝试',
    'errors' => [
        'max_allowed_services' => '目前正在测试的服务配额已被超出。 稍后再回来。',
        'max_services' => '您已达到此服务的免费试用配额。',
    ],
    'invoice' => [
        'name' => '报价测试',
        'description' => '优惠试用期 :product (:start-:end)。',
    ],
    'config' => [
        'total_now' => '现在需支付的总额',
        'total_after_trial' => '试用后需支付的总额',
        'start' => '开始',
        'title' => '开始试用',
        'period' => '时期',
        'details' => '根据适用条件，您可以在试用期结束后 :days 天内付款。 您可以随时选择取消试用。',
        'want_trial' => '您想在购买前测试产品吗？',
        'can_trial' => '您可以测试产品 :days 天。',
    ],
    'service' => [
        'free' => [
            'title' => '续订您的试用服务',
            'subheading' => '您可以将试用服务续订至 :date，然后在 :date2 取消。',
        ],
        'trial' => [
            'title' => '改善您的测试服务',
            'subheading' => '您可以在 :date 之前升级试用服务，然后在 :date2 取消试用服务。',
        ],
        'simple' => [
            'title' => '简单测试',
            'subheading' => '您可以在 :date 之前测试服务，无需承担任何义务。',
        ],
    ],
    'admin' => [
        'config' => [
            'current_allowed_services' => '当前正在进行的试验数量',
            'max_allowed_services' => '正在进行的试验的最大数量',
            'title' => '设置免费试用',
            'subheading' => '设置您的免费试用产品。',
            'max_services' => '每个客户的最大试用次数',
            'trial_days' => '审判天数',
            'trial_durations' => '试用时间',
            'current_trials' => '试验正在进行中',
            'trials_done' => '进行的测试',
            'trials_success' => '结论性测试',
            'show_on_card' => '在计划页面上显示徽章',
            'trials_in_progress' => '活动/最大',
            'success_rate' => '结论/总计',
            'days' => '天',
            'help' => '0 表示禁用',
            'force_label' => '测试类型',
            'types' => [
                'trial' => '尝试改进',
                'free' => '免费试用',
                'simple' => '简单测试',
            ],
            'force' => [
                'yes' => '客户将被迫试用',
                'no' => '客户将能够订购或请求试用',
            ],
            'create' => [
                'title' => '添加试用产品',
                'subheading' => '添加了试用产品。',
            ],
            'show' => [
                'title' => '编辑试用产品',
                'subheading' => '您可以更改测试设置。',
                'successfully' => '结论性测试',
                'table_title' => '测试服务清单',
            ],
        ],
    ],
];
