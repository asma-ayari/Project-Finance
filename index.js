

function onDeviceReady() {
document.getElementById("ShowTable").addEventListener("click",affichage);
function affichage(){
    document.getElementById("TableData").innerHTML="";
    myDB.transaction(function(transaction){
        transaction.executeSql('SELECT * FROM DSI31',[], 
        function (tx,results)
        {
            var len = result.rows.length,i;
            document.getElementById("rowsCount").innerHTML=len;
            for(i=0 ; i<len ; i++){
                document.getElementById("TableData").innerHTML +="<tr><td onclick= 'supprimer(this)' style='cursor:pointer'>"+ results.rows.item(i).id+"</td><td>"+results.rows.item(i).nom+"</td><td>"+results.rows.item(i).prenom+"</td><td>"+results.rows.item(i).matiere+"</td><td><a href='edit.html?id="+results.rows.item(i).id+"&nom="+results.rows.item(i).nom+"&prenom="+results.rows.item(i).prenom+"&matiere="+results.rows.item(i).matiere+"&platforme="+platforme+"'>mise a jour</a></td></tr>";
            
            }
        },null);
    });
}}