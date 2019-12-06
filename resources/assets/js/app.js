
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue');

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

Vue.component('example-component', require('./components/ExampleComponent.vue'));

// 此处需在引入 Vue 之后引入省市联动
require('./components/SelectDistrict');
//select-district 组件抛出的 change 事件，把事件的数据复制到本组件中。
require('./components/UserAddressesCreateAndEdit');


const app = new Vue({
    el: '#app'
});
