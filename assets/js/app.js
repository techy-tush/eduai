const ctx=document.getElementById('progressChart');

if(ctx){

new Chart(ctx,{

type:'doughnut',

data:{

labels:['Completed','Remaining'],

datasets:[{

data:[70,30]

}]

}

});

}