 **晨风公装网---店铺**
 
    在Honestead下开发 配置环境
    ~/Homestead/Homestead.yaml 配置环境
    ip: "192.168.10.10"
    memory: 2048
    cpus: 1
    provider: virtualbox
    
    authorize: ~/.ssh/id_rsa.pub
    
    keys:
        - ~/.ssh/id_rsa
    
    #本地和虚拟机共享的项目目录
    folders:
        - map: ~/code
          to: /home/vagrant/code
    
    sites:
        - map: shop.test
          to: /home/vagrant/code/qie-shop/public
    
    databases:
        - homestead
        - qie-shop
    
    # blackfire:
    #     - id: foo
    #       token: bar
    #       client-id: foo
    #       client-token: bar
    
    # ports:
    #     - send: 50000
    #       to: 5000
    #     - send: 7777
    #       to: 777
    #       protocol: udp


    着重这几项
    sites:
        - map: shop.test
          to: /home/vagrant/Code/qie-shop/public
          .
          .
          .
    databases:
        - homestead
        - qie-shop
        
        
        
**导入配置 并启动登录**
        
        此项是为了把homestead.yaml 文件排配置同步
        vagrant reload --provision
        cd ~/Homestead && vagrant provision && vagrant up
        vagrant ssh
        
**此后操作都在虚拟机进行**

**切换镜像**
    
    阿里云镜像 composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/
    composer create-project laravel/laravel laravel-shop --prefer-dist "5.5.*"

**运行 Laravel Mix**

    Yarn 配置安装加速：
    yarn config set registry https://registry.npm.taobao.org
    使用 Yarn 安装依赖：
    SASS_BINARY_SITE=http://npm.taobao.org/mirrors/node-sass yarn

**监听css、js**

    npm run watch-poll
    watch-poll 会在你的终端里持续运行，监控 resources 文件夹下的资源文件是否有发生改变。在 watch-poll 命令运行的情况下，一旦资源文件发生变化，Webpack 会自动重新编译。
    
    若出现错误cross-env 找不到 则
    win10环境下
    
    第零步（如果遇到错误的时候执行，否则请跳过）：
    rm -rf node_modules
    
    第一步（国内网络环境原因，必须修改）：国内环境
    yarn config set registry  https://registry.npm.taobao.org
    
    第二步（一定要加上 -- no-bin-links）：
    yarn install --no-bin-links
    
    第三步修改项目根目录下的 package.json 文件：
    "scripts":{
    "dev": "npm run development",
    "development": "NODE_ENV=development node_modules/webpack/bin/webpack.js --progress --hide-modules --config=node_modules/laravel-mix/setup/webpack.config.js",
    "watch": "NODE_ENV=development node_modules/webpack/bin/webpack.js --watch --progress --hide-modules --config=node_modules/laravel-mix/setup/webpack.config.js",
    "watch-poll": "npm run watch -- --watch-poll",
    "hot": "NODE_ENV=development node_modules/webpack-dev-server/bin/webpack-dev-server.js --inline --hot --config=node_modules/laravel-mix/setup/webpack.config.js",
    "prod": "npm run production"
    "production": "NODE_ENV=production node_modules/webpack/bin/webpack.js --progress --hide-modules --config=node_modules/laravel-mix/setup/webpack.config.js"
    },
    
    运行 npm run watch-poll
    

**项目开发记录**
   
1.认证脚手架命令，即可生成认证，修改，找回密码等功能，之后需要修改的是模板文件的按钮。

`php artisan make:auth`


2.发送邮件验证用户是否机会成功，给user表增加一个字段

`php artisan make:migration users_add_email_verified --table=users`

`php artisan migrate:rollback`  回滚操作

3.生成中间件，增加路由，去http/middleware/kernel.php  路由注册

4.为没注册用户直接点击激活邮件

`php artisan make:notification EmailVerificationNotification`

5.邮件激活逻辑处理

`php artisan make:controller EmailVerificationController`

6.注册时触发激活邮件

`php artisan make:listener RegisteredListener`

7.处理异常 告知其错误原因

`php artisan make:exception InvalidRequestException`

**用户收货的地址创建  -fm参数代表同时生成 factory 工厂文件和 migration 数据库迁移文件**
    
`php artisan make:model Models/UserAddress -fm`

8.**http://域名:8025,激活邮件**

9.**省市区的联动组件用vue来实现库，执行错误时再加 --no-bin-links**

`yarn add china-area-data no-bin-links`
`--no-bin-links是不要创建符号链接的意思。`
`yarn add china-area-data`

10.**确认删除按钮确认**

 `yarn add sweetalert`
 
11.**增加权限控制 允许登录用户删除自己的地址**

`php artisan make:policy UserAddressPolicy`

12.**其中 --model=App\\Models\\User 代表新创建的这个控制器是要对 App\Models\User 这个模型做增删改查。**

`php artisan admin:make UsersController --model=App\\Models\\User`

13.**支付模块包的安装**

`composer require yansongda/pay:^2.7`

13.**内置的通知模块**

` Laravel 内置的通知模块（Notification）来实现验证邮件的发送。代码：php artisan make:notification EmailVerificationNotification`

14.**设置个人头像项**

`composer require intervention/image  执行   php artisan vendor:publish --provider="Intervention\Image\ImageServiceProviderLaravel5" `

15.**启动队列任务，邮件发送，激活邮件发送，关闭未支付订单自动监听关闭**

`php artisan queue:work`

16.**由于微信支付配置的是正式的参数，如果泄露将导致资金损失，所以千万不能把 config/pay.php 和 resources/wechat_pay 目录下的文件提交到公共代码库中。可以用如下命令让 Git 忽略这些文件：**

`git update-index --assume-unchanged config/pay.php`

17.**修改.gitignore文件这里不做修改**

`/resources/wechat_pay`

 curl -XPOST http://shop.test/payment/alipay/notify -d ''
 
18.**队列异常 命令行进入  redis-cli**

使用命令`flushall` 清空队列任务 

19.**导出后台数据库**

`mysqldump -t laravel-shop admin_menu admin_permissions admin_role_menu admin_role_permissions admin_role_users admin_roles admin_user_permissions admin_users > database/admin.sql`

`php artisan migrate:fresh //清空数据库`

`mysql laravel-shop < database/admin.sql    //导入数据库`

20.**安全方面**

**XXS攻击**

`在 Laravel 中要输出文本有两种方式：{{ $str }} 和 {!! $str !!}，前者等同于 echo htmlspecialchars($str) 而后者则是 echo $str，htmlspecialchars() 函数默认会把 <>&" 这个 4 个字符分别转义成 <、&lgt;、& 和 "，因此我们只要保证我们一直在用 {{ }} 来输出就没有问题。
`

**sql注入**

`在Laravel 里所有的 SQL 查询都是 Prepared Statement 模式，因此只要我们的代码中没有出现类似下方的代码，就不会存在 SQL 注入的风险：$product = DB::select("select * from products where id = '".$_GET['id']."'");`

21.**php artisan tinker 云片网测试发送短信** 
     
    文档  https://github.com/overtrue/easy-sms
                     
                $sms  =  app('easysms');                                                            
                $sms->send(15711184303, [
                     'content'  => '',
                     'template' => '601968',
                     'data' => [
                         'code' => 6379
                     ],
                 ]);
             
 
                $sms->send(15711184303, [
                     'content' => "【白话PHP编程】验证码为：123456，您正在登录，若非本人操作，请勿泄露。", 
                 ]);
                 
                 
22.**微信登录流程**

    第一步，利用公众号的appid和回调地址获取code
    https://open.weixin.qq.com/connect/oauth2/authorize?appid=appid&redirect_uri=http://shop.test&response_type=code&scope=snsapi_userinfo&state=STATE#wechat_redirect
    
    
    
    第二，用code和公众号的appid和secret换取token
    
    https://api.weixin.qq.com/sns/oauth2/access_token?appid=appid&secret=secret&code=0216RbwD0AaQih2QCEsD0DSjwD06Rbw6&grant_type=authorization_code
    
    
    
    
    第三，拉取用户信息用token信息
    
    https://api.weixin.qq.com/sns/userinfo?access_token=33_mEYbNsBkIolcMs0Cjemfyoxe6vBUb6NCsMVLhJpr99qW0OYZHYJJWroBaegKS69ik7Syz7e_1le46SEmS6ZIlg&openid=OPENID&lang=zh_CN
       
23.**微信登陆测试tinker**

    $accessToken = '33_8-gwAELlp7YRhlavJu0FXSSkWXJJL89OHxaT6b6CEqbYD408ZsoFDOrHBkV3V5FI8HpKzIQUXTml7_Gk_9zFNA'; 
    $openID = 'openID'; 
    $driver = Socialite::driver('weixin'); 
    $driver->setOpenId($openID); 
    $oauthUser = $driver->userFromToken($accessToken);
    
    
24.**微信中利用tinker登录参照22**

    $code = '011do9zj2QvPfB0sGUzj2kDYyj2do9zX'; 
    $driver = Socialite::driver('weixin'); 
    $response = $driver->getAccessTokenResponse($code); 
    $driver->setOpenId($response['openid']); 
    $oauthUser = $driver->userFromToken($response['access_token']);
    
25.**使用jwt-auth laravel5.5 适配版本 jwt-auth:1.0.0-rc.2或者jwt-auth:1.0.0-rc.1**
    
    composer require tymon/jwt-auth:1.0.0-rc.2
    php artisan jwt:secret        设置一下 JWT 的 secret，这个 secret 很重要，
                                  用于最后的签名，更换这个secret 会导致之前生成的所有 token 无
                                  效

