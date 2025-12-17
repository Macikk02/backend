const categoryTableBody=document.querySelector('#categoriesTable tbody');
const propertyTableBody=document.querySelector('#propertiesTable tbody');
const thermal_imagerTableBody=document.querySelector('#thermal_imagersTable tbody');
const categoryForm=document.getElementById('categoryForm');
const propertyForm=document.getElementById('propertyForm');
const thermal_imagerForm=document.getElementById('thermal_imagerForm');
const categoryRow=document.getElementById('categoryRow');
const propertyRow=document.getElementById('propertyRow');
const thermal_imagerRow=document.getElementById('thermal_imagerRow');
const navMenu=document.getElementById('navMenu');
const loginForm=document.getElementById('loginForm');
const inputContainer=document.getElementById('thermal_imagersPropertiesInput');
const categoriesSelect=document.getElementById('categoriesSelect');
let ffData={}
let ipData={}
let tiData={}
fetch('http://localhost/BE%20LABS/BE_LR_8/api/profile')
    .then((response) => response.json())
    .then((data) => {
        if (data['login']){
            navMenu.style.display="flex";
            loginForm.style.display="none";
        }else{
            loginForm.style.display="block";
            navMenu.style.display="none";
            categoryRow.style.display="none";
            propertyRow.style.display="none";
            thermal_imagerRow.style.display="none";
        }   
    })
        .catch(console.error);
function displayCategories(){
    fetch('http://localhost/BE%20LABS/BE_LR_8/api/form_factors')
    .then((response) => response.json())
    .then((data) => {
        ffData=data;
        let content=``;
        let inputContent=``;
        for(let i=0; i<data.length;i++){
            content+= `<tr>
            <td>` +data[i]['id']+`</td>
            <td>`+data[i]['name']+`</td>
            <td><a href="#" class="edit-category" data-id="`+data[i]['id']+`">Редагувати</a>
            <a href="#" class="delete-category" data-id="`+data[i]['id']+`">Видалити</a></td>
            </tr>`
            inputContent+=`<option value="`+data[i]['id']+`">`+data[i]['name']+`</option>`
        }
        categoryTableBody.innerHTML=content;
        categoriesSelect.innerHTML=inputContent;
    })
    .catch(console.error);
}
function displayProperties(){
    fetch('http://localhost/BE%20LABS/BE_LR_8/api/properties')
    .then((response) => response.json())
    .then((data) => {
        ipData=data;
        let content=``;
        let inputContent=``;
        for(let i=0; i<data.length;i++){
            content+= `<tr>
            <td>` +data[i]['id']+`</td>
            <td>`+data[i]['name']+`</td>
            <td>`+data[i]['units']+`</td>
            <td><a href="#" class="edit-property" data-id="`+data[i]['id']+`">Редагувати</a>
            <a href="#" class="delete-property" data-id="`+data[i]['id']+`">Видалити</a></td>
            </tr>`;
            inputContent+=`<p><input type="text" class="ti-param-input" data-paramid="`+data[i]['id']+`" name="param`+data[i]['id']+`" placeholder="`+data[i]['name']+` (`+data[i]['units']+`)"/></p>`
            inputContainer.innerHTML=inputContent;
        }
        propertyTableBody.innerHTML=content;
    })
    .catch(console.error);
}
function displayThermal_Imagers(query){
    let url="http://localhost/BE%20LABS/BE_LR_8/api/thermal_imagers";
    if(query!==null){
        url="http://localhost/BE%20LABS/BE_LR_8/api/thermal_imagers?query="+ query;
    }
    fetch(url)
    .then((response) => response.json())
    .then((data) => {
        tiData=data;
        let content=``;
        for(let i=0; i<data.length;i++){
            let propsRaw = data[i].properties;
            let tiPropsData;
            try {
                tiPropsData = (typeof propsRaw === 'string') ? JSON.parse(propsRaw) : propsRaw;
            } catch (e) { tiPropsData = []; }
            let thermal_imagerContent=``;
            if (Array.isArray(tiPropsData)) {
                for (let j = 0; j < tiPropsData.length; j++) {
                     let unit = tiPropsData[j]['units'] ? tiPropsData[j]['units'] : '';
                     thermal_imagerContent += tiPropsData[j]['name'] + `: ` + tiPropsData[j]['value'] + ' ' + unit + '<br>';
                }
            } else {
                for (let key in tiPropsData) {
                     thermal_imagerContent += key + `: ` + tiPropsData[key] + '<br>';
                }
            }
            content+= `<tr>
            <td>`+data[i]['id']+`</td>
            <td>`+data[i]['manufacturer']+`</td>
            <td>`+data[i]['model']+`</td>
            <td>`+data[i]['form_factor']+`</td>
            <td>`+thermal_imagerContent+`</td>
            <td><a href="#" class="edit-thermal_imager" data-id="`+data[i]['id']+`">Редагувати</a>
            <a href="#" class="delete-thermal_imager" data-id="`+data[i]['id']+`">Видалити</a></td>
            </tr>`
        }
        thermal_imagerTableBody.innerHTML=content;
    })
    .catch(console.error);
}
  displayCategories();
  displayProperties();
  displayThermal_Imagers(null);
document.addEventListener('submit', function(e) {
    if(e.target.id=="categoryForm"){
        e.preventDefault();
        let formId=document.querySelector('#categoryForm input[name="itemid"]').value;
        let formName=document.querySelector('#categoryForm input[name="name"]').value;
        if(formId==""){
            let data=JSON.stringify({"name":formName});
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/form_factors",
                {
                    method: "POST",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayCategories();
                categoryForm.reset();
                document.querySelector('#categoryForm input[name="itemid"]').value="";
            });
        } else{
             let data=JSON.stringify({"id":formId,"name":formName});
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/form_factors",
                {
                    method: "PUT",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayCategories();
                categoryForm.reset();
                document.querySelector('#categoryForm input[name="itemid"]').value="";
            });
        }
    }
    if(e.target.id=="propertyForm"){
        e.preventDefault();
        let formId=document.querySelector('#propertyForm input[name="itemid"]').value;
        let formName=document.querySelector('#propertyForm input[name="name"]').value;
        let formUnits=document.querySelector('#propertyForm input[name="units"]').value;
        if(formId==""){
            let data=JSON.stringify({"name":formName, "units":formUnits});
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/properties",
                {
                    method: "POST",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayProperties();
                propertyForm.reset();
                document.querySelector('#propertyForm input[name="itemid"]').value="";
            });
        } else{
             let data=JSON.stringify({"id":formId,"name":formName, "units":formUnits});
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/properties",
                {
                    method: "PUT",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayProperties();
                propertyForm.reset();
                document.querySelector('#propertyForm input[name="itemid"]').value="";
            });
        }
    }
    if(e.target.id=="thermal_imagerForm"){
        e.preventDefault();
        let formId=document.querySelector('#thermal_imagerForm input[name="itemid"]').value;
        let formManufacturer=document.querySelector('#thermal_imagerForm input[name="manufacturer"]').value;
        let formModel=document.querySelector('#thermal_imagerForm input[name="model"]').value;
        let formForm_factor=document.querySelector('#thermal_imagerForm select[name="form_factor"]').value;
        if(formId==""){
            let data=
                {
                    "manufacturer":formManufacturer,
                    "model":formModel,
                    "form_factor":formForm_factor, 
                };
            let paramInputs = document.querySelectorAll('.ti-param-input'); 
            for (let i = 0; i < paramInputs.length; i++) {
                data['param' + paramInputs[i].getAttribute('data-paramid')] = paramInputs[i].value;
            }
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/thermal_imagers",
                {
                    method: "POST",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayThermal_Imagers(null);
                thermal_imagerForm.reset();
                document.querySelector('#thermal_imagerForm input[name="itemid"]').value="";
            });
        } else{
             let data={
                    "id":formId,
                    "manufacturer":formManufacturer, 
                    "model":formModel, 
                    "form_factor":formForm_factor
                };
                let paramInputs = document.querySelectorAll('.ti-param-input'); 
                for (let i = 0; i < paramInputs.length; i++) {
                    data['param' + paramInputs[i].getAttribute('data-paramid')] = paramInputs[i].value;
                }
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/thermal_imagers",
                {
                    method: "PUT",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data),
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayThermal_Imagers(null);
                thermal_imagerForm.reset();
                document.querySelector('#thermal_imagerForm input[name="itemid"]').value="";
            });
        }
    }
    if(e.target.id=="loginForm"){
        e.preventDefault();
        let formLogin=document.querySelector('#loginForm input[name="login"]').value;
        let formPass=document.querySelector('#loginForm input[name="password"]').value;
            let data=JSON.stringify({"login":formLogin, "password":formPass});
            fetch("http://localhost/BE%20LABS/BE_LR_8/api/profile",
                {
                    method: "POST",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                if (data['login']){
            navMenu.style.display="flex";
            loginForm.style.display="none";
            }else{
                loginForm.style.display="block";
                navMenu.style.display="none";
                categoryRow.style.display="none";
                propertyRow.style.display="none";
                thermal_imagerRow.style.display="none";
            }   
        });
    }
    if(e.target.id=="searchForm"){
        e.preventDefault();
        let formQuery=document.querySelector('#searchForm input[name="query"]').value;
        displayThermal_Imagers(formQuery);
    }
  }, false);
  

  document.addEventListener('click', function(e) {
    if(e.target.classList.contains('edit-category')){
        e.preventDefault();
        for(let i=0;i<ffData.length;i++){
            if(ffData[i]['id']==e.target.getAttribute('data-id')){
                let itemData=ffData[i];
                document.querySelector('#categoryForm input[name="itemid"]').value=itemData['id'];
                document.querySelector('#categoryForm input[name="name"]').value=itemData['name'];
            }
        }
    } else if(e.target.classList.contains('delete-category')){
        e.preventDefault();
        let data=JSON.stringify({"id":e.target.getAttribute('data-id')})
        fetch("http://localhost/BE%20LABS/BE_LR_8/api/form_factors",
                {
                    method: "DELETE",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayCategories();
            });
    } else if(e.target.classList.contains('edit-property')){
        e.preventDefault();
        for(let i=0;i<ipData.length;i++){
            if(ipData[i]['id']==e.target.getAttribute('data-id')){
                let itemData=ipData[i];
                document.querySelector('#propertyForm input[name="itemid"]').value=itemData['id'];
                document.querySelector('#propertyForm input[name="name"]').value=itemData['name'];
                document.querySelector('#propertyForm input[name="units"]').value=itemData['units'];
            }
        }
    } else if(e.target.classList.contains('delete-property')){
        e.preventDefault();
        let data=JSON.stringify({"id":e.target.getAttribute('data-id')})
        fetch("http://localhost/BE%20LABS/BE_LR_8/api/properties",
                {
                    method: "DELETE",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayProperties();
            });
    } else if(e.target.classList.contains('edit-thermal_imager')){
        e.preventDefault();
        for(let i=0;i<tiData.length;i++){
            if(tiData[i]['id']==e.target.getAttribute('data-id')){
                let itemData=tiData[i];
                document.querySelector('#thermal_imagerForm input[name="itemid"]').value=itemData['id'];
                document.querySelector('#thermal_imagerForm input[name="manufacturer"]').value=itemData['manufacturer'];
                document.querySelector('#thermal_imagerForm input[name="model"]').value=itemData['model'];
                let select = categoriesSelect;
                for (let j=0; j<select.options.length; j++) {
                    if (select.options[j].text === itemData['form_factor']) select.selectedIndex = j;
                }
                document.querySelectorAll('.ti-param-input').forEach(el => el.value = '');
                let props = JSON.parse(itemData['properties']); 
                for(let k=0; k<ipData.length; k++){
                    let pName = ipData[k]['name'];
                    let pId = ipData[k]['id'];
                    if(props[pName]){
                         let input = document.querySelector('.ti-param-input[data-paramid="' + pId + '"]');
                         if(input) input.value = props[pName];
                    }
                }
            }
        }
    } else if(e.target.classList.contains('delete-thermal_imager')){
        e.preventDefault();
        let data=JSON.stringify({"id":e.target.getAttribute('data-id')})
        fetch("http://localhost/BE%20LABS/BE_LR_8/api/thermal_imagers",
                {
                    method: "DELETE",
                    headers: {
                        'Accept': 'application/json, text/plain, */*',
                        'Content-Type': 'application/json'
                    },
                    body: data
                })
            .then(function(res){ return res.json(); })
            .then(function(data){ 
                displayThermal_Imagers(null);
            });
    } else if(e.target.id=="categoriesButton"){
        e.preventDefault();
        categoryRow.style.display="flex";
        propertyRow.style.display="none";
        thermal_imagerRow.style.display="none";
    } else if(e.target.id=="propertiesButton"){
        e.preventDefault();
        categoryRow.style.display="none";
        propertyRow.style.display="flex";
        thermal_imagerRow.style.display="none";
    } else if(e.target.id=="thermal_imagersButton"){
        e.preventDefault();
        categoryRow.style.display="none";
        propertyRow.style.display="none";
        thermal_imagerRow.style.display="flex";
    } else if(e.target.id=="logoutButton"){
        e.preventDefault();
        fetch("http://localhost/BE%20LABS/BE_LR_8/api/profile?action=logout",
            )
        .then(function(res){ return res.json(); })
        .then(function(data){ 
                loginForm.style.display="block";
                navMenu.style.display="none";
                categoryRow.style.display="none";
                propertyRow.style.display="none";
                thermal_imagerRow.style.display="none"; 
        });
    }
  }, false);