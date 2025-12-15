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
let ffData={}
let ipData={}
let tiData={}
fetch('http://localhost/BE%20LABS/BE_LR_4/api/profile.php')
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
    fetch('http://localhost/BE%20LABS/BE_LR_4/api/form_factors-json.php')
    .then((response) => response.json())
    .then((data) => {
        ffData=data;
        let content=``;
        for(let i=0; i<data.length;i++){
            content+= `<tr>
            <td>` +data[i]['id']+`</td>
            <td>`+data[i]['name']+`</td>
            <td><a href="#" class="edit-category" data-id="`+data[i]['id']+`">Редагувати</a>
            <a href="#" class="delete-category" data-id="`+data[i]['id']+`">Видалити</a></td>
            </tr>`
        }
        categoryTableBody.innerHTML=content;
    })
    .catch(console.error);
}
function displayProperties(){
    fetch('http://localhost/BE%20LABS/BE_LR_4/api/properties-json.php')
    .then((response) => response.json())
    .then((data) => {
        ipData=data;
        let content=``;
        for(let i=0; i<data.length;i++){
            content+= `<tr>
            <td>` +data[i]['id']+`</td>
            <td>`+data[i]['name']+`</td>
            <td>`+data[i]['units']+`</td>
            <td><a href="#" class="edit-property" data-id="`+data[i]['id']+`">Редагувати</a>
            <a href="#" class="delete-property" data-id="`+data[i]['id']+`">Видалити</a></td>
            </tr>`
        }
        propertyTableBody.innerHTML=content;
    })
    .catch(console.error);
}
function displayThermal_Imagers(){
    fetch('http://localhost/BE%20LABS/BE_LR_4/api/thermal_imagers-json.php')
    .then((response) => response.json())
    .then((data) => {
        tiData=data;
        let content=``;
        for(let i=0; i<data.length;i++){
            let tiData=JSON.parse(data[i].properties);
            let thermal_imagerContent=``;
            for (let key in tiData) {
                 thermal_imagerContent+= key+`: `+tiData[key]+'<br>';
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
  displayThermal_Imagers();
document.addEventListener('submit', function(e) {
    if(e.target.id=="categoryForm"){
        e.preventDefault();
        let formId=document.querySelector('#categoryForm input[name="itemid"]').value;
        let formName=document.querySelector('#categoryForm input[name="name"]').value;
        if(formId==""){
            let data=JSON.stringify({"name":formName});
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/form_factors-json.php",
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
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/form_factors-json.php",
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
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/properties-json.php",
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
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/properties-json.php",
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
        let formForm_factor=document.querySelector('#thermal_imagerForm input[name="form_factor"]').value;
        let formProperties=document.querySelector('#thermal_imagerForm input[name="properties"]').value;
        if(formId==""){
            let data=JSON.stringify(
                {
                    "manufacturer":formManufacturer,
                    "model":formModel,
                    "form_factor":formForm_factor, 
                    "properties":formProperties
                });
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/thermal_imagers-json.php",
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
                displayThermal_Imagers();
                thermal_imagerForm.reset();
                document.querySelector('#thermal_imagerForm input[name="itemid"]').value="";
            });
        } else{
             let data=JSON.stringify(
                {
                    "id":formId,
                    "manufacturer":formManufacturer, 
                    "model":formModel, 
                    "form_factor":formForm_factor, 
                    "properties":formProperties
                });
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/thermal_imagers-json.php",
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
                displayThermal_Imagers();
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
            fetch("http://localhost/BE%20LABS/BE_LR_4/api/profile.php",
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
        fetch("http://localhost/BE%20LABS/BE_LR_4/api/form_factors-json.php",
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
        fetch("http://localhost/BE%20LABS/BE_LR_4/api/properties-json.php",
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
                document.querySelector('#thermal_imagerForm input[name="form_factor"]').value=itemData['form_factor'];
                document.querySelector('#thermal_imagerForm input[name="properties"]').value=itemData['properties'];
            }
        }
    } else if(e.target.classList.contains('delete-thermal_imager')){
        e.preventDefault();
        let data=JSON.stringify({"id":e.target.getAttribute('data-id')})
        fetch("http://localhost/BE%20LABS/BE_LR_4/api/thermal_imagers-json.php",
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
                displayThermal_Imagers();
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
        fetch("http://localhost/BE%20LABS/BE_LR_4/api/profile.php?action=logout",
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