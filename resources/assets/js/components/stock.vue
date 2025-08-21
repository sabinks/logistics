<template>
    <div class="container">
        <a class="btn btn-primary btn-click" v-on:click="incoming = !incoming">Incoming</a>
        <a class="btn btn-primary btn-click" v-on:click="outgoing = !outgoing">Outgoing</a>
        <a class="btn btn-primary btn-click" v-on:click="createStock = !createStock">Create Equipment</a>
        <a @click='list()' class="btn btn-primary btn-click">Equipment List</a>
        <a class="btn btn-primary btn-click" v-on:click="reportStock = !reportStock">Summary Report</a>
        <a class="btn btn-primary btn-click" v-on:click="eqdispatch = !eqdispatch">Equipment Dispatch</a>

        <p></p>
        <!--+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->
        <div id="incoming" v-show="incoming">   
            <h5>Incoming Stock</h5>
            <h6>Create Incoming Stock</h6>
            <input type="date" v-model="inStock[0].date" required pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" id="date" placeholder="YYYY-MM-DD" title="In Date">
            <!-- <input type="text" class="input input-lg" v-model="inStock[0].date" name="" placeholder="In Date"> -->
            <select class="input select input-lg" v-model="inStock[0].site" @change="inSearch">
              <option disabled value="" selected="selected" class="select">Site</option>
              <option v-for="s in site">{{s}}</option>
            </select>
            <!-- <datetime format="MM/DD/YYYY" width="300px"></datetime> -->
            <select class="input select input-lg" v-model="inStock[0].eqcat" @change="inSearch">
              <option disabled value="" selected="selected" class="select">Select Equipment Category</option>
              <option v-for="cat in category">{{cat}}</option>
            </select>
            <input type="text" class="input input-me" v-model="inStock[0].eqid" placeholder="Eq. ID" >
            <!-- <input type="text" class="input" v-model="inStock[0].eqname" placeholder="Eq. Name"> -->
             <select class="input select input-lg" v-model="inStock[0].eqname" @change="inEqName">
              <option disabled value="" selected="selected" class="select">Select Eq</option>
              <option v-for="list in inEqNameList">{{list}}</option>
            </select>
            <input type="text" class="input" v-model="inStock[0].eqserial" placeholder="Serial Number">   <!-- Not compulion  -->           
            <input type="text" class="input input-sm" v-model="inStock[0].eqfrom" placeholder="Eq. from">
            <input type="text" class="input" v-model="inStock[0].eqinrem" placeholder="Eq. In Remark">
            <input type="text" class="input input-sm" v-model="inStock[0].eqqty" placeholder="Eq. Qty">
            <!-- <input type="text" class="input" name="" placeholder="Eq. Remark"> -->
            <input type="text" class="input input-me" v-model="inStock[0].eqdo" placeholder="Eq. DO No">
            <br>
            <button @click='inStockEntry()' class="btn btn-success btn-click success">Create</button>
            <button @click='inStockSearch()' class="btn btn-success btn-click">Search</button>
        </div>
        
        <div id="instocklist" v-show="instocklist">
            
            <h6>Item Listing</h6>
            <table class="table table-striped fixed_header">
                    <thead >
                        <tr class="table-header">
                            <th>ID</th>
                            <th>In Date</th>
                            <th>Eq Cat</th>
                            <th>Eq Id</th>
                            <th>Eq Name</th>
                            <th>Eq From</th>
                            <th>Eq Qty</th>
                            <th>Eq DO</th>
                            <th>Eq In Remark</th>
                            <th>Eq Serial No</th>   
                            <th>Edit</th>                        
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(eq, index) in inEqStock">
                            <td>{{ eq.id }}</td>
                            <td>{{ eq.date }}</td>
                            <td>{{ eq.eqcat }}</td>
                            <td>{{ eq.eqid }}</td>
                            <td>{{ eq.eqname }}</td>
                            <td>{{ eq.eqfrom }}</td>
                            <td>{{ eq.eqqty }}</td>
                            <td>{{ eq.eqdo }}</td>
                            <td>{{ eq.eqinrem }}</td>
                            <td>{{ eq.eqserial }}</td>
                            <td></td>
                        </tr>
                       
                    </tbody>
            </table> 
        </div>


        <!--+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->
        <div id="outgoing" v-show="outgoing"> 
            <h6>Outgoing Stock</h6>
            <!-- "date":'', "eqserial":'', "site":'', "eqid":'', "eqname": '', "eqcat":'', "eqwhere":'',"eqstatus":'',"eqto":'', "eqqty":'', "eqdo":'', "eqremarks":'', -->

            <h6>Create Outgoing Equipment</h6>
            <input type="date" v-model="outStock[0].date" required pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" id="date" placeholder="YYYY-MM-DD" title="In Date">
            <!-- <input type="text" class="input input-lg" v-model="outStock[0].date" name="" placeholder="In Date"> -->
            <select class="input select input-lg" v-model="outStock[0].site" @change="outSearch">
              <option disabled value="" selected="selected" class="select">Site</option>
              <option v-for="s in site">{{s}}</option>
            </select>
            <!-- <datetime format="MM/DD/YYYY" width="300px"></datetime> -->
            <select class="input select input-lg" v-model="outStock[0].eqcat" @change="outSearch">
              <option disabled value="" selected="selected" class="select">Select Equipment Category</option>
              <option v-for="cat in category">{{cat}}</option>
            </select>
            <input type="text" class="input input-me" v-model="outStock[0].eqid" placeholder="Eq. ID" >
            <!-- <input type="text" class="input" v-model="outStock[0].eqname" placeholder="Eq. Name"> -->
             <select class="input select input-lg" v-model="outStock[0].eqname" @change="outEqName">
              <option disabled value="" selected="selected" class="select">Select Eq</option>
              <option v-for="list in outEqNameList">{{list}}</option>
            </select>
            <input type="text" class="input" v-model="outStock[0].eqserial" placeholder="Serial Number">   <!-- Not compulion  -->           
            <!-- <input type="text" class="input input-sm" v-model="outStock[0].eqwhere" placeholder="Eq. Where"> -->
            <select class="input select input-lg" v-model="outStock[0].eqwhere">
                <option disabled value="" selected="selected" class="select">BO</option>
                <option v-for="list in BO">{{list}}</option>
            </select>

            <!-- <input type="text" class="input input-sm" v-model="outStock[0].eqstatus" placeholder="Eq. Status"> -->
            <select class="input select input-lg" v-model="outStock[0].eqstatus" placeholder="Eq Status">
                <option disabled value="" selected="selected" class="select">Eq Status</option>
                <option v-for="list in eqStatus">{{list}}</option>
            </select>
            <input type="text" class="input input-sm" v-model="outStock[0].eqto" placeholder="Eq. To">
            <input type="text" class="input input-sm" v-model="outStock[0].eqqty" placeholder="Eq. Qty">
            <input type="text" class="input input-me" v-model="outStock[0].eqdo" placeholder="Eq. DO No">
            <input type="text" class="input" v-model="outStock[0].eqinrem" placeholder="Eq. In Remark">
            <!-- <input type="text" class="input" name="" placeholder="Eq. Remark"> -->
            <button @click='outStockEntry()' class="btn btn-success btn-click success">Create</button>
            <button @click='outStockSearch()' class="btn btn-success btn-click">Search</button>
            <br>
            List Items : 
            <table class="table table-striped fixed_header">
          
                <thead >
                    <tr class="table-header">
                        <th>ID</th>
                        <th>In Date</th>
                        <!-- <th>Eq Cat</th> -->
                        <th>Eq Id</th>
                        <th>Eq Name</th>
                        <th>Eq Where</th>
                        <th>Eq Status</th>
                        <th>Eq To</th>  
                        <th>Eq Serial No</th>   
                        <th>Eq Qty</th>                       
                        <th>Eq Remarks</th>
                        <th>Eq DO</th>
                    </tr>
                </thead>
                <tbody>
                    <tr  v-for="(eq, index) in outEqStock">
                        <td class="input-sm">{{ eq.id }}</td>
                        <td>{{ eq.date }}</td>
                        <!-- <td>{{ eq.eqcat }}</td> -->
                        <td>{{ eq.eqid }}</td>
                        <td>{{ eq.eqname }}</td>
                        <td> 
                            <select class="input select input-lg" v-model="eq.eqwhere" @change="outchgValue(eq.eqwhere, eq.id, 'eqwhere')">
                                <option disabled value="" selected="selected" class="select">{{ eq.eqwhere }}</option>
                                <option v-for="list in BO">{{list}}</option>
                            </select>
                        </td>
                        <td> <select class="input select input-lg" v-model="eq.eqstatus" @change="outchgValue(eq.eqstatus, eq.id, 'eqstatus')">
                                <option disabled value="" selected="selected" class="select">{{ eq.eqstatus }}</option>
                                <option v-for="list in eqStatus">{{list}}</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="input" v-model="eq.eqto" placeholder="To Site" @change="outchgValue(eq.eqto, eq.id, 'eqto')">
                        </td>
                        <td>
                            <input type="text" class="input" v-model="eq.eqserial" placeholder="Serial No" @change="outchgValue(eq.eqserial, eq.id, 'eqserial')">
                        </td>
                        <td>
                            <input type="text" class="input input-sm" v-model="eq.eqqty" placeholder="Qty" @change="outchgValue(eq.eqqty, eq.id, 'eqqty')">
                        </td>
                        <td>
                            <input type="text" class="input input-lg" v-model="eq.eqrem" placeholder="Remarks" @change="outchgValue(eq.erem, eq.id, 'eqrem')">
                        </td>
                        <td>{{ eq.eqdo }}</td>
                    </tr>
                   
                </tbody>
            </table>         
        </div>


        <!--+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->
        <div id="create" v-if="createStock == true">
           <h5>Create Equipment</h5>
           <!-- {{ message | capitalize }} -->

           <select class="input select" v-model="equipment[0].site">
              <option disabled value="" selected="selected" class="select">Select Site</option>
              <option v-for="s in site">{{s}}</option>
            </select>
            <select class="input select" v-model="equipment[0].eqcat">
              <option disabled value="" selected="selected" class="select">Select Equipment Category</option>
              <option v-for="cat in category">{{cat}}</option>
            </select>
            <input type="text" class="input" name="" v-model="equipment[0].eqid" @input="onSearch" placeholder="Equipment ID" >
            <input type="text" class="input" name="" v-model="equipment[0].eqname" placeholder="Equipment Name">
            <input type="text" class="input text" name="" v-model="equipment[0].eqremark" placeholder="Equipment Remarks">
            <button @click='createEquipment()' class="btn btn-danger btn-click">Create</button>
        </div>

        <!--+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->
        <div id="list" v-if="listStock == true">
            <h5>Equipment List</h5>
            Search: 
            <select class="input select" v-model="eqsite">
              <option disabled value="" selected="selected" class="select">Select Site</option>
              <option v-for="s in site">{{s}}</option>
            </select>
             <select class="input select" v-model="eqcat">
              <option disabled value="" selected="selected" class="select">Select Equipment Category</option>
              <option v-for="cat in category">{{cat}}</option>
            </select>
            <button @click='eqSearch()' class="btn btn-primary btn-click">Search</button>

            <table class="table table-striped fixed_header">
                <thead >
                    <tr class="table-header">
                        <th>#</th>
                        <th scope="col">Equipment Name</th> 
                        <th scope="col">Equipment Category</th>
                        <th scope="col">Equipment ID</th>  
                        <th scope="col"><i class="fa fa-times">Delete</i></th>                  
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(eq, index) in equipments">
                        <td>{{ eq.index }}</td>
                        <td>{{ eq.eqname }}</td>
                        <td>{{ eq.eqcat }}</td>
                        <td>{{ eq.eqid }}</td>
                        <td><a @click="equipDelete(eq.id)" class="btn btn-click btn-sm"><i class="fa fa-times">X</i></a></td>
                    </tr>
                   
                </tbody>
            </table> 

        </div>


        <!--+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++-->
        <div id="report" v-if="reportStock == true">
            <h6>Summary Report</h6>
            <select class="input select input-lg" v-model="inSummary[0].site" @click="reportSummary">
              <option disabled value="" selected="selected" class="select">Site</option>
              <option v-for="s in site">{{s}}</option>
            </select>
            <h6>Summary Report for {{ inSummary[0].site }} Equipment</h6>

             <table class="table table-striped fixed_header">
                    <thead >
                        <tr class="table-header">
                            <th>ID</th>  
                            <th>Eq Name</th>  
                            <th>Eq Id</th> 
                            <th>Eq Cat</th>
                            <th>Before Date</th>
                            <th>Before Qty</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>Balance</th>
                            <th>Good</th>
                            <th>Fault</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(eq, index) in inSummaryReport">
                            <td>{{ eq.id }}</td>
                            <td>{{ eq.eqname}}</td>
                            <td>{{ eq.eqid }}</td>
                            <td>{{ eq.eqcat }}</td>
                            <td>
                                <input type="text" v-model="eq.bfdate" style="width:90px; text-align: center;" @change="changeValue(eq.bfdate, eq.id, 'bfdate')">
                            </td>
                            <td>
                                 <input type="text" v-model="eq.bf" style="width: 40px; text-align: center;" @change="changeValue(eq.bf, eq.id, 'bf')">
                            </td>
                            <td>{{ eq.in }}</td>
                            <td>{{ eq.out }}</td>
                            <td>{{ eq.in - eq.out }}</td>
                            <td>{{ eq.good }}</td>
                            <td>{{ eq.fault }}</td>
                        </tr>
                    </tbody>
            </table> 
        </div>

        <app-eqdispatch v-show="eqdispatch"></app-eqdispatch>

    </div>

</template>

<script>
   import Eqdispatch from '../components/eqdispatch.vue';

    export default { 
        components : {
            'app-eqdispatch' : Eqdispatch
        }, 
        data() {
            return {
                eqsite:'none', eqcat: 'none', eqname: '', eqid: '', message:'failure',
                incoming : false, outgoing : false, createStock : false, listStock : false, reportStock : false, instocklist : false, 
                eqdispatch : false,

                equipment : [{
                    "site" : '', "eqcat" : '', "eqcatslug" : '', "eqid" : '', "eqname" : '', "eqremark" : ''
                }],
                // ['date', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqserial', 'eqfrom', 'eqinrem', 'eqqty', 'eqrem', 'eqdo'];
                inStock : [{
                    "date":'', "eqcat":'', "eqcatslug":'', "eqid":'', "eqname":'', "eqserial":'', "eqfrom":'', "eqinrem":'', "eqqty":'', "eqrem":'None', 
                    "eqdo":''
                }],
                outStock: [{
                    "date":'', "eqserial":'', "site":'', "eqid":'', "eqname": '', "eqcat":'', "eqwhere":'',"eqstatus":'',"eqto":'', "eqqty":'', "eqdo":'', "eqrem":'None' 
                }],
                inSummary: [{ "site": 'HW', }],
                inSummaryReport :'',
                inEqStock : '', outEqStock: '',
                inEqNameList :'', inEqIdList : '',  outEqNameList :'', outEqIdList : '',
                outEq : [{"eqwhere":''}],
                equipments : '',
                equipList : '',
                BO : ["KTM HO", "HTD BO", "BDS BO", "BTL BO", "PKR BO", "PCL BO", "DDL BO"],
                eqStatus : ["Good", "Replaced", "Installed"],
                site : ["HW", "ZTE", "DG"],
                category : ["ALL", "Power", "Battery", "Transmission", "Controller", "Solar Panel", "Antenna", "Cable", "Box", "Connector", "BBU"],
            }
        },
        // components: { datetime },
        methods : {
            list(){
                this.listStock = !this.listStock;
                this.listEquipment(); 
            },

            createEquipment(){
                // slug name auto generate
                // if(this.equipment[0].eqcatslug != NULL)
                    this.equipment[0].eqcatslug = this.equipment[0].eqcat.toLowerCase().split(' ').join('_');
                axios.get('/equipment/create', { params: { site: this.equipment[0].site, eqcat: this.equipment[0].eqcat, eqcatslug: this.equipment[0].eqcatslug, eqid: this.equipment[0].eqid, eqname: this.equipment[0].eqname, eqremark: this.equipment[0].eqremark,} })
                    .then(response => { 
                        this.message = response.data;
                         if(this.message == 'success'){
                            this.showAlert('Equipment entry completed.');
                            this.message = 'failure';
                        }else if(this.message == 'failure'){
                            this.showAlert('Check input again!');
                        } 
                    })
                    .catch(
                        error =>{ if(error.response.status == 500){
                            this.showAlert('Check input again!');
                        } }
                    );
                    this.createStock = false;   
                     // this.inStockEntry();
                     
            },
            inStockEntry(){
                var result = '';
                this.inStock[0].eqcatslug = this.inStock[0].eqcat.toLowerCase().split(' ').join('_');
                // ['date', 'eqcat', 'eqcatslug', 'eqid', 'eqname', 'eqserial', 'eqfrom', 'eqinrem', 'eqqty', 'eqrem', 'eqdo'];
                 axios.get('/instock/create', { params: {
                    date : this.inStock[0].date, eqcat : this.inStock[0].eqcat, eqcatslug : this.inStock[0].eqcatslug, 
                    eqid : this.inStock[0].eqid, eqname : this.inStock[0].eqname, eqserial : this.inStock[0].eqserial, 
                    eqfrom : this.inStock[0].eqfrom, eqinrem : this.inStock[0].eqinrem, eqqty : this.inStock[0].eqqty, 
                    eqrem : this.inStock[0].eqrem, eqdo : this.inStock[0].eqdo, site : this.inStock[0].site
                 } })
                .then(response => { 
                    this.message = response.data;
                     if(this.message == 'success'){
                        console.log('Equipment entry completed.');
                        this.message = 'failure';
                    }else if(this.message == 'failure'){
                        console.log('Check input again!');
                    } 
                })
                .catch(
                    error =>{ if(error.response.status == 500){
                        console.log('Check input again!');
                    } }
                );
                this.createStock = false;
               
            },
            outStockEntry(){

                var result = '';
                // this.inStock[0].eqcatslug = this.inStock[0].eqcat.toLowerCase().split(' ').join('_');
                // "date":'', "eqserial":'', "site":'', "eqid":'', "eqname": '', "eqcat":'', "eqwhere":'',"eqstatus":'',"eqto":'', "eqqty":'', "eqdo":'', "eqrem":'None' 
                 axios.get('/outstock/create', { params: {
                    date : this.outStock[0].date,       site : this.outStock[0].site,           eqid : this.outStock[0].eqid, 
                    eqname : this.outStock[0].eqname,   eqcat : this.outStock[0].eqcat,         eqserial : this.outStock[0].eqserial, 
                    eqwhere : this.outStock[0].eqwhere, eqstatus : this.outStock[0].eqstatus,   eqto : this.outStock[0].eqto, 
                    eqqty : this.outStock[0].eqqty,       eqrem : this.outStock[0].eqrem,     eqdo : this.outStock[0].eqdo,           
                 } })
                .then(response => { 
                    this.message = response.data;
                    console.log(this.message);
                     if(this.message == 'success'){
                        this.showAlert('Equipment entry completed.');
                        this.message = 'failure';
                    }else if(this.message == 'failure'){
                        this.showAlert('Check input again!');
                    } 
                })
                .catch(
                    error =>{ if(error.response.status == 500){
                        this.showAlert('Check input again!');
                    } }
                );
                this.createStock = false;
               
            },
            inStockSearch(){
                this.instocklist = !this.instocklist;
                 axios.get('/instock/search', { params: {
                    eqid : this.inStock[0].eqid,  site : this.inStock[0].site  
                 } })
                    .then(response => { this.inEqStock = response.data; })
                    .catch();
                     // this.createStock = false;
            },
            outStockSearch(){
                 axios.get('/outstock/search', { params: {
                    eqid : this.outStock[0].eqid,  site : this.outStock[0].site,  
                 } })
                    .then(response => { this.outEqStock = response.data; console.log(response.data); })
                    .catch();
                     // this.createStock = false;
            },

            listEquipment(){
                this.equipments = '';
                axios.get('/equipment')
                .then(response => { this.equipments = ''; this.equipments = response.data; })
                .catch();
            },

            onSearch(){
                axios.get('/equipment/search/' + this.equipment[0].eqid)
                .then(response => { this.equipment[0].eqname = response.data; })
                .catch();        
            },
            eqSearch(){
                axios.get('/equipment/list/' + this.eqsite + '/' + this.eqcat)
                .then(response => { this.equipments=''; this.equipments = response.data; })
                .catch(); 
            },

            inSearch(){
                // console.log(123);
                // console.log(this.inStock[0].eqcat);
                 axios.get('/equipment/search/' + this.inStock[0].eqcat + '/' + this.inStock[0].site)
                .then(response => { this.inEqNameList = response.data[1];  this.inEqIdList  = response.data[0]; })
                .catch(); 

                this.instocklist = true;
            },
            inEqName(){
                var index = this.inEqNameList.indexOf(this.inStock[0].eqname);
                this.inStock[0].eqid = this.inEqIdList[index];
            },

            outSearch(){
                 axios.get('/equipment/search/' + this.outStock[0].eqcat + '/' + this.outStock[0].site)
                .then(response => { this.outEqNameList = response.data[1];  this.outEqIdList  = response.data[0]; })
                .catch(); 

                this.outstocklist = true;
            },
            outEqName(){
                var index = this.outEqNameList.indexOf(this.outStock[0].eqname);
                this.outStock[0].eqid = this.outEqIdList[index];
            },

            equipDelete(id){
                axios.get('/equipment/delete/' + id)
                .then(response => response.data)
                .catch();
                this.equipments = ''; //other option to remove it from array from indexing, quick
                this.listEquipment();
            },
            showAlert(message){
            // Use sweetalret2
            this.$swal(message);
            }, 
            reportSummary(){
                axios.get('/report/summary/' + this.inSummary[0].site)
                .then(response => { 
                    // console.log( response.data);
                    this.inSummaryReport = response.data; 
                })
                .catch(  error => { console.log(error.response.status); });
            },
            changeValue(change, id, param){
                axios.get('/report/changevalue', { params: {
                    change : change, id : id, param : param, site: this.inSummary[0].site
                 } })
                .then( response => { console.log( response.data )})
                .catch( error => { console.log( error.response.status ); });
                // console.log(change + " " + id + " " + param + " " + this.inSummary[0].site);
            },
            outchgValue(change, id, param){
                axios.get('/outstock/outchgvalue', { params: {
                    site: this.outStock[0].site, param : param, id : id, change : change 
                 } })
                .then( response => { console.log( response.data )})
                .catch( error => { console.log( error.response.status ); });
                // console.log(change + " " + id + " " + param + " " + this.inSummary[0].sit  
            }
        },
        // filters : {
        //     siteList : function(value){
        //         return value.toUpperCase();
        //     },
        //     catList : function(value){

        //     }
        // },
        // computed: {
        //     equipList() {
        //         return this[this.eqsite]
        //     },
        //     ALL(){
        //         return this.equipList = this.equipments.filter((equip) => equip.site == this.eqsite)
        //     }


        // },
        mounted() {
            console.log('Stock Mounted');
        }
    }
</script>


<style scoped>
    .btn-click {
        padding: 2px 8px;
        margin-right: 10px;
        /*background-color: #f0f0f0;*/
        border: 1px solid #e0e0e0;
        color: white;
    }
    .btn-sm{
        padding: 0px 6px !important;
    } 
    .input{
        line-height: 1;
    }
    .input-lg{
        width: 90px;
    }
    .input-me       {
        width: 75px;
    }
    .input-sm{
        width: 60px;
    }

    .select{
        padding: 1px;
    }
    .text{
        width: 250px;
    }
    ::-webkit-input-placeholder {
        color: blue;
        font-weight: bold;
    }
    ::-moz-placeholder {
        color: blue;
        font-weight: bold;
    }
    ::-o-input-placeholder {
        color: blue;
        font-weight: bold;
    }
    .select{
        color: blue;
        font-weight: bold;
    }
    #incoming, #outgoing, #create, #list, #report{
        margin-top: 8px;
    }
    .table th, .table td{
        padding: 1px 0px;
        line-height: 1.3;
    }
    /*force changed*/
    .py-4{
        padding-top: 0.6rem !important;
    }
</style>
<style >
    #date{
        height: 23px;
        width: 140px;
        font-size: 14px;
        position: relative;
        border: 1px solid #d0d0d0;
        top: -2px;
    }
</style>
