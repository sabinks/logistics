<template>
	<div>
		<h5>Equipment Dispatch</h5>
        <a @click= "createShow = !createShow" class="btn btn-primary btn-click">Create New Dispatch</a>
        <a><i class="fa fa-refresh"></i></a>
            <p></p>
            <div v-show="createShow" id="createDispatch" >
              <input type="text" class="input" v-model="eqDispatch[0].sitename" placeholder="Site Name">
              <input type="text" class="input" v-model="eqDispatch[0].siteid" placeholder="Site ID">
              <select class="input select input-lg" v-model="eqDispatch[0].bo">
                  <option disabled value="" selected="selected" class="select">BO</option>
                  <option v-for="list in BO">{{list}}</option>
              </select>
              <input type="date" v-model="eqDispatch[0].date" required pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" id="date" placeholder="YYYY-MM-DD" title="In Date">
              <select class="input select input-lg" v-model="eqDispatch[0].urgency">
                  <option disabled value="" selected="selected" class="select">Urgency</option>
                  <option v-for="list in URGENCY">{{list}}</option>
              </select>
              <textarea rows="4" cols="50" v-model="eqDispatch[0].list" placeholder="Equipment List">

              </textarea>
              <a @click = "createDispatch" class="btn btn-success btn-click">Create</a>
            </div>
			<table class="table table-striped fixed_header" id="showDispatch" v-show="!createShow"> 
				<!-- need to put scrollable list css -->
           	<thead >
               <tr class="table-header">
                   <th>Site ID</th>                       
                   <th>Site Name</th>
                   <th>BO</th>
                   <th>Date</th>
                   <th>Urgency</th>
                   <th>Dispatch</th>
                   <th id="list">List</th>
               </tr>
           </thead>
           <tbody>
               <tr v-for="(eq, index) in listEqDispatchItem">
                   <td>{{ eq.siteid }}</td>
                   <td>{{ eq.sitename }}</td>
                   <td>{{ eq.bo }}</td>
                   <td>{{ eq.date }}</td>
                   <td>
                      <select class="input select input-lg" v-model="eq.urgency" @change="outchgValue(eq.id, eq.urgency, 'urgency')">
                        <option disabled value="" selected="selected" class="select">Urgency</option>
                        <option v-for="list in URGENCY">{{list}}</option>
                    </select>
                  </td>
                   <td> 
                      <select class="input select input-lg" v-model="eq.dispatch" @change="outchgValue(eq.id, eq.dispatch, 'dispatch')">
                        <option disabled value="" selected="selected" class="select">Dispatch</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                  </td>
                   <td><input type="text" v-model="eq.list" @change="outchgValue(eq.id, eq.list, 'list')" id="input-list"></td>
               </tr>
              
           	</tbody>
         </table> 
           <br>
        

	</div>
</template>

<script>
	export default{
    created(){
      this.index();
    },
		data(){
			return{
				'createShow' : false, message : "",
        listEqDispatch : '',
				BO : ["KTM HO", "HTD BO", "BDS BO", "BTL BO", "PKR BO", "PCL BO", "DDL BO"],
				eqDispatch : [{
              "sitename":'', "siteid":'', "bo":'', "urgency":'', "date":'', "dispatch" : '', "list" : ''
        }],
        URGENCY : ["High", "Medium" , "Low"],
				
			}

		},
		methods : {
		  createDispatch(){
        // console.log(this.eqDispatch);
        axios.get('/eqdispatch/create', { params: {
          sitename : this.eqDispatch[0].sitename,     siteid : this.eqDispatch[0].siteid,     bo : this.eqDispatch[0].bo,
          urgency : this.eqDispatch[0].urgency,       date : this.eqDispatch[0].date,         dispatch : this.eqDispatch[0].dispatch,
          list : this.eqDispatch[0].list,
       } })
      .then(response => { 
          this.message = response.data;
           if(this.message == 'success'){
              console.log('Equipment entry completed.');
              this.message = 'failure';
              this.listEqDispatch = '';
              this.index();
          }else if(this.message == 'failure'){
              console.log('Check input again!');
          } 
      })
      .catch(
          error =>{ if(error.response.status == 500){
              console.log('Check input again!');
          }} );
          this.createShow = false;
      },

      index(){
        console.log('hello123');
        axios.get('/eqdispatch')
        .then(response => { this.listEqDispatch = response.data; })
        .catch(error => { console.log(error.response.status); });
      },

      outchgValue(id, change, param){
        axios.get('/eqdispatch/outchgvalue', { params: {
          id : id, change : change, param : param
         } })
        .then( response => { console.log( response.data )})
        .catch( error => { console.log( error.response.status ); });
      }
		},

    computed : {
      listEqDispatchItem : function (){
        return this.listEqDispatch;
      },
    }
	}
</script>

<style scoped>
  .btn-click{
    padding: 0px 12px !important;
  }
  input{
    line-height: 1;
    padding: 1px;
  }
  .table th, .table td{
    padding-top : 0 !important;
    padding-bottom : 0 !important;
  }
  #list{
    width: 38%;
  }
  textarea{
    display: block;
    margin-bottom: 5px;
    margin-top: 5px;
  }
  #input-list{
    width: 100%;
  }
  div td{
    font-size: 13px;
  }
  #createDispatch{
    position: absolute;
    z-index: 1px;
  }
</style>