<?php

return [
    'alipay' => [
        'app_id'         => '2016091700533646',
        'ali_public_key' => 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA6RUcyZ1wo/HM/lsPnCv40kTgdKaue8rt87X5u5MDZxDz1l1koElMDUEMXKGQ+wyDRsm7CPb/HXBoXANaNST36RHgUIlvxIOhD+s7W9IRnd03rlY0Qj/DR39jTBQtw4hu/nQzTOYc28M3F2+5EGJ4bSRsqanj6DNcyyH5c80nY0lPrQ2nHK3xOmS8FW8s397ErfodWeD57X08iRpBUic+m+H6aiwhvpoQc2GFL2u5UXd8xl0vKx8fQLdTSDDvB/E/97XecrHKzHkeJwKMB2QFkSCizSqVcY3FukKjHGADLs67xXKFK7FmgV1Zx/ds2kLlAETgW8zNhD55XwQ3YWzZfQIDAQAB',
        'private_key'    => 'MIIEpQIBAAKCAQEA98/Tbzc0C+9oeb93B/SE4BJHfIosTrLI8xACfa+lmYL7y+W8wdhCSi1k/YAnFrztPo95+4HcSf8b1v1OAGca/CenFEl+YuFEzLhX68pl+VwTCw9nkIWQPRe8hyNuEI7dQALRUj76N8bFeLOzssMOwrvhlelkq8IcrABV3HBMhR61XyFlbJrJDA+iRBnGgEO2w4TumZD0IUVBeK+B3HCLY4izSbEE7OJn/9fWycFf0c/pYfQZp9fF/NwZJE7ErQ00Gcs2cxLVf43jse+k66qAjGdtGCKGO+jqazNjQle741AkGTV02g+zteljTlqAQ+GAp0Vv+F3+70ZhM6aPVNBB3QIDAQABAoIBAQCzG0Ne45A7fBqPvCGE32bWKIAAdEFX1AJHIvAZ9USEMlZY5T/K/snSoQKX8fLOjVgPWlW4wP/9f2OYvFWPFvY6/1HT6NZvEw/NwwLQyeVwF+svmD+rBc3dSfWZ2rKnRwqEREUT466nd4OsHH2pmy9k8bQ2zIxVU6OzcT6dZ5D2uHISUbDPsqVW8ECZbfKKQM6H4TwAvG8uKCB4tx6Ka2dxOeuXatY10Bz1Zi6z0ik/wKhf54m8Zu9tlnM6RXqhZakaF0sV9Q9nqqJD0rw1bd/iyfU/1zvShEdpv0K6+BWmxjTJHRu2GtNZlsB1BwQib2MsLJyQ7FN1MFqGm5qUhPOhAoGBAP8K8yUCFPh5LwhEBREH/pO2Ag1j5UIMmMl+DQjCy44yk0Qqz5K9dOWdekXVIpXiMUL0K8GBSy+M/UQSX2OMLaWJGXMjUzt/EOkuz2NJ/Tv8bULeevzT3uQNQb+52emgz/bj8VNKKRMf5dMhSUvJJ9M0v1NlLbfhtVec1hM0ZDPlAoGBAPi97bFhjzUux+TqUEdSpY/KLTC47hSzaSahN7hJtTxr9tne3x/C8dvKNXaoHmmuMSsWV4kynTEHDHsJReheWV5eRzBEXDK15iWtJDOZrXSNPkowa7cIj5K1T6Y79pg/WyFhjVOeUUYgeVcSeVcPn/LE6xOULDz+A1tz8XOzQGaZAoGBAN303pQHks6HUFomMC6ZQYG1dWXH2T45DkLU020bceFHvIgnpcwz22b1PPNHQLkmR+7X5riZ2CAC2GsEfkV5OkSE40QjqwztUX9OAKiNPLiWv1PhoTElBiZ8Lws3KCE9lZ9s0pnEwahmKzIqFsrAvkr97cAbHsWXxaUA1gGSp93NAoGAEdatITd56bp9I3GaaEMJFJLPQttAV8O2GssdD95ZXQfxIBbXsZNtfPG3e9b6t2GCrTBg/rnehBGZV4mGte9uQVJJkLCWXByncLRGEF1JDz7B5NgsIWg/w6m1GJrcSHbitjYkyIZmFb1mdlQg15mLQwHUSgcqVQVygDCEdGO6jqECgYEAnKHFc9BE6ofGGUVGXW9xlYN1AEgqtGqWLHln4q1h5N559Sdeturi6Fr+8FpdQmlHuKHNDiGiuVtOJ8r3TdC3BV+o7OsFAzUqSyC2ESkctLtPREcyYrgiCKsm+mOIRQ8BdHVsfntw6LKvvhgk5B33xC7cG4DtL10orxg0HdbVn6E=',
        'log'            => [
            'file' => storage_path('logs/alipay.log'),
        ],
    ],

    'wechat' => [
        'app_id'      => 'wx*******',   // 公众号 app id
        'mch_id'      => '14*****',  // 第一步获取到的商户号
        'key'         => '******', // 刚刚设置的 API 密钥
        'cert_client' => resource_path('wechat_pay/apiclient_cert.pem'),
        'cert_key'    => resource_path('wechat_pay/apiclient_key.pem'),
        'log'         => [
            'file' => storage_path('logs/wechat_pay.log'),
        ],
    ],
];