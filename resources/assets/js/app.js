

import router from './routes.js';

require('./bootstrap');


const app = new Vue({
    el: '#app',
    router
});
