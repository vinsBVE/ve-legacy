function generateTree(idTree,idSubmit,readOnly)
{
    var tree = eval(idTree);
    var displayableTree = parsingJsonTree(tree);
    var $tree = $("#"+idTree);
    
    var treeObject = {
        showcheck: true,
        onnodeclick:readOnly,
        oncheckboxclick:readOnly
    }; 
    
    
    treeObject.data = displayableTree;
    $tree.treeview(treeObject);
    $tree.trigger('treeready');

}

function parsingJsonTree(jsontree)
{
    var arrTree = [];
    
    for(dataTree in jsontree){
            if(jsontree[dataTree]['children']){

                arrTree.push({
                    'id' : String(jsontree[dataTree]['id']),
                    'text' : String(jsontree[dataTree]['label']),
                    'value' : String(jsontree[dataTree]['id']),
                    'showcheck' : true,
                    'complete' : true,
                    'isexpand' : false,
                    'checkstate' : String(jsontree[dataTree]['isChecked']),
                    'hasChildren' : true,
                    'ChildNodes' : parsingJsonTree(jsontree[dataTree]['children'])
                });

            }else{
                arrTree.push({
                    'id' : String(jsontree[dataTree]['id']),
                    'text' : String(jsontree[dataTree]['label']),
                    'value' : String(jsontree[dataTree]['id']),
                    'showcheck' : true,
                    'complete' : true,
                    'isexpand' : false,
                    'checkstate' : String(jsontree[dataTree]['isChecked']),
                    'hasChildren' : false
                });

            }
    }
    return arrTree;
}

function  var_dump(obj)  {
   if(typeof  obj  ==  "object")  {
      alert("Type:"+typeof(obj)+((obj.constructor)  ?  "\nConstructor:"+obj.constructor  :  "")+"\nValue:"  +  obj);
   } else  {
      alert("Type:"+typeof(obj)+"\nValue:"+obj);
   }
}



