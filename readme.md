##企鹅公装网---电销系统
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
        
        
        
##导入配置 并启动登录
        cd ~/Homestead && vagrant provision && vagrant up
        vagrant ssh
###切换镜像
    阿里云镜像 composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/
    composer create-project laravel/laravel laravel-shop --prefer-dist "5.5.*"
