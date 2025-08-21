/*including vue-router for instance */
import Vue from 'vue';
import VueSweetalert2 from 'vue-sweetalert2';
Vue.use(VueSweetalert2);

import VueRouter from 'vue-router';
// import datetime from 'vuejs-datetimepicker';
// import VueLocalStorage from 'vue-localstorage'

let routes = [
  { path: '/home', component: require('./components/incoming') },
  { path: '/stock', component: require('./components/stock') },
];


export default new VueRouter({
  mode: 'history',
  routes
}); 