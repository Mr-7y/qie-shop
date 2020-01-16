<?php

return [
    'alipay' => [
        'app_id'         => '2016091700533646',
        'ali_public_key' => 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAouZ66jiloOP1yDas5U+Bdk1LuTZD+UBsg6wfPVZHU5qSYKeupFAQrzwpobnEIegjx7pDmz3s5RbWpQLK/wchyv16ba3fzITo4wXgiXoo5IYozjrPtRirhymHHgjxLSdB6Ui/pDTWAdt9/2s+LdkoA/4nm0NOldSQP4XrJBfnn/2wwXcAcCOqUNRt5w0vW7ZkoASYY5fx7HVwOVP87g+MDfOxeFwzof5RBNHvURA4mWSnmndXikg5wHWPTPidhP8m0NWzdt3DIh88+H3sPBdfP5viZ0iGKiVbCFzL2cV8Hauzib0Tbglnn1jDRNN0mTM5DYnC0pSvQxvIaK3GDx1H5wIDAQAB',
        'private_key'    => 'MIIEowIBAAKCAQEAouZ66jiloOP1yDas5U+Bdk1LuTZD+UBsg6wfPVZHU5qSYKeupFAQrzwpobnEIegjx7pDmz3s5RbWpQLK/wchyv16ba3fzITo4wXgiXoo5IYozjrPtRirhymHHgjxLSdB6Ui/pDTWAdt9/2s+LdkoA/4nm0NOldSQP4XrJBfnn/2wwXcAcCOqUNRt5w0vW7ZkoASYY5fx7HVwOVP87g+MDfOxeFwzof5RBNHvURA4mWSnmndXikg5wHWPTPidhP8m0NWzdt3DIh88+H3sPBdfP5viZ0iGKiVbCFzL2cV8Hauzib0Tbglnn1jDRNN0mTM5DYnC0pSvQxvIaK3GDx1H5wIDAQABAoIBAB64Rj+7VQjFVIlgPjS0TJ7JrtkLsb/kdVJTeESx65uJj8coeBfGfY7+Un+ML7+RLoYwyyUQhYciSnIt16hGaQoFyTu7yXOhMOX3KsPiRKnr3vAdSSRGtbo0i6WPXCP+vkBHFtTZne4VvWoYiE5PIGu4VzHBfKVmw5knIRPaajTSbo0sNPdDgP46NdrNso+uEvH5cx+UC42nsuQuJNoXUsneEgjqb4+amcv9U3TNktBXvzQ31n9tPvrIaHTw6iewLkO0N5JybENQzcHnQkH8J0SHX+vmHkZBFDrjL4zU7/mpR78yrjdGu49AEghtZE7qHsQAEaOE98vjUokK4Gc5djkCgYEA1zLnOX61ECe1zpoOBWCU8igYQP3HAzhWFKJfe9SnxMTA1U5fJ831sdoQe9urWvXazq9xAl2vBCjWqGL5DOVijHUp12wsdFFCZVhYUBm7/gtpVvFFp/v/8nq/4EQtwnsUm3YaRF+WeNydM163/pEkLSHMWbR2t/jXgSb/J5Z5AHUCgYEAwckqYYTx5pQvK7fjcQqsZu4Q0OyTXmXXI3/maxiyjqaewmrP+/CoFnxyoFemCfJyI7yK3VHONQhLgP7kA4fDa9u73Y+SHn8QJgMYfqyh/L/Qme8k0GCTmFHN1jpr+14q8IuPJJrOQzXogT52gMaIWjH7uYlcGbLOWMXToAXO22sCgYA0sul+4fGTKDZUhtNiK7mt53WxDLScrEIgQXciivweqpQSaGPTCpPdXupkenHnD4fqz3ncO3btjNasW7hjmRTeEp8RexMT1QZubQkLbJHl74N3YBRPw9100uyEDg4qrxtnyq86CTJ/HH9+ofZq5741My6o1RGxkcWsghE/75BoNQKBgQCw18KsUeVrNanCbMLLYyEnoXOJJYvq5mcph0ugSl6QXa+d3lnFIb5THuiAONxWUYEl6aaUCFZ1AQfeRT2RlzCYWmMb8yw2VmBHQCX3W9VL0UQtZhajbq7inyyHprLqJupqsAFGN1up7CUs5PLB2+uM2/ZLP/XjodA7JPVWIFbA1wKBgDnCwBxt5cquvJ81FDlWowcIeTfWb6m3LrNIIsu/i9HiyySmWxGoXhZk6DDcA2L3iJ4BCBINnobAY0DNKI8aCJwRgGem0pG6iPFkga+MmdGyfSAWJdxKS8mfneymwT0Ey4zhCriDtrREEmE171aYN6Nnfu6os8vWgCvDjV2rRtiS',
        'log'            => [
            'file' => storage_path('logs/alipay.log'),
        ],
    ],

    'wechat' => [
        'app_id'      => '',
        'mch_id'      => '',
        'key'         => '',
        'cert_client' => '',
        'cert_key'    => '',
        'log'         => [
            'file' => storage_path('logs/wechat_pay.log'),
        ],
    ],
];