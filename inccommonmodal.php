 <div class="modal fade" id="modal-report" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 70rem; ">
        <div class="modal-content">
          
            
            <div class="modal-header">
                <h5 class="modal-title">Add New</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="card mb-4">
<div class="card-body">
    <form action="" method="POST" id="validation-form" novalidate="novalidate" >
<div class="form-row align-items-center">
 
  
<div class="col-md-10">
      <label class="form-label">Description <span class="text-danger">*</span></label>
      <input type="text" name="Description" id="Description" class="form-control" placeholder="Description" value="">
</div> 
 <input type="hidden" name="OldValue" id="OldValue" value="">
 <input type="hidden" name="ModalValue" id="ModalValue" value="">
 <input type="hidden" name="ValueId" id="ValueId" value="">
 <input type="hidden" name="id" id="descid" value="">
 <input type="hidden" name="action" id="DescAction" value="Save">
<div class="col-md-2">
<label class="form-label d-none d-md-block">&nbsp;</label>
<button type="button" id="btn_search" class="btn btn-primary btn-block" onclick="addDesc()">Add</button>
</div>
</div>
</form>
</div>
</div>
<!--   <button class="btn btn-success" type="button" onclick="showValue()"><i class="feather icon-plus"></i> Add</button> -->
<label class="nav-item navbar-text navbar-search-box p-0 active" style="float:right;">
                                <i class="feather icon-search navbar-icon align-middle"></i>
                                <span class="navbar-search-input pl-2">
                                  <input type="text" id="search_text" class="form-control navbar-text mx-2" placeholder="Search..." oninput="searchRec()">
                                </span>
                            </label><br><br>
 <style>
        table.scrolldown {
            width: 100%;
              
            /* border-collapse: collapse; */
            border-spacing: 0;
            /*border: 2px solid black;*/
        }
          
        /* To display the block as level element */
        table.scrolldown tbody, table.scrolldown thead {
            display: block;
        } 
          
        thead tr th {
            /*height: 40px; 
            line-height: 40px;*/
        }
          
        table.scrolldown tbody {
              
            /* Set the height of table body */
            height: 300px; 
              
            /* Set vertical scroll */
            overflow-y: auto;
              
            /* Hide the horizontal scroll */
            overflow-x: hidden; 
        }
    </style>                              
<div class="table-responsive" id="tableresult">
                                            
</div>

<script type="text/javascript">
function showValue(){
    var ValueId = $('#ValueId').val();
    var CurrValue = $('#'+ValueId).val();
    var OldValue = $('#OldValue').val();
     var ModalValue = $('#ModalValue').val();
     
     $('#'+ValueId).val(OldValue);
     $('#modal-report').modal("hide");
     
     if(CurrValue==""){
        $('#'+ValueId).val(OldValue);
        
     }
     else{
       var ConcatValue =  CurrValue+","+OldValue;
       //var ConcatValue = ConcatValue.substring(1);
       //var result = ConcatValue.substr(2);
        $('#'+ValueId).val(ConcatValue); 
     }
    

}
  function desc_lists(val){
  var action = 'view';
  var ModalValue = $('#ModalValue').val();
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_descriptions.php",
   data:{action:action,ModalValue:val},  
  success: function(data){
      $('#tableresult').html(data);
  }
  });
    }

function addDesc(){
    var Description = $('#Description').val();
    var ModalValue = $('#ModalValue').val();
    var action = $('#DescAction').val();
    var id = $('#descid').val()
    if(Description.trim() == ''){
       alert("Please Enter Description");
        $('#Description').focus();
    }
    else{
     $.ajax({
  type: "POST",
  url: "ajax_files/ajax_descriptions.php",
   data:{action:action,Description:Description,ModalValue:ModalValue,id:id},  
   beforeSend:function(){
     $('#btn_search').attr('disabled','disabled');
     $('#btn_search').text('Please Wait...');
    },
  success: function(data){
    $('#Description').val('');
    $('#descid').val('');  
    $('#DescAction').val('Save');
      desc_lists(ModalValue);

      $('#btn_search').attr('disabled',false);
      $('#btn_search').text('Add');
  }
  });
 }
    }

 
  $(document).ready(function(){
  function load_data(query)
 {
     var action = 'search';
    var ModalValue = $('#ModalValue').val();
  $.ajax({
   url:"ajax_files/ajax_descriptions.php",
   method:"POST",
   data:{query:query,action:action,ModalValue:ModalValue},
   success:function(data)
   {
    //alert(data);
    $('#tableresult').html(data);
    
   }
  });
 }
 $('#search_text').keyup(function(){
  var search = $(this).val();
  if(search != '')
  {
   load_data(search);
  }
  else
  {
   load_data();
  }
 });

 
   $(document).on("click", ".update", function(event){
 event.preventDefault();
 event.stopPropagation();
 var id = $(this).attr("data-id");
 var action = "fetch_record";
 $.ajax({  
                url:"ajax_files/ajax_descriptions.php",  
                method:"POST",  
                data:{action:action,id:id},  
                dataType:"json",  
                success:function(data){  
                $('#Description').val(data.Description);  
                $('#ModalValue').val(data.Type);
                $('#descid').val(id);  
                $('#DescAction').val('Edit');
                $('#btn_search').text("Update");   
                $('.modal-title').html("Update <span class='font-weight-light'>Description</span>"); 
                     
                }  
           });
});

   $(document).on("click", ".delete", function(event){
 event.preventDefault();
 var id = $(this).attr("data-id");
 var ModalValue = $('#ModalValue').val();
 var action = "delete";
    if(confirm("Are you sure you want to delete This Record?"))  
        {
              $.ajax({
          type: "POST",
          url: "ajax_files/ajax_descriptions.php",
           data:{action:action,id:id},  
           success: function(data){
            alert(data);
            desc_lists(ModalValue);
           }
        });
  }

           
 });
   
  });

    function getDescValue(val){
    var ValueId = $('#ValueId').val();
    var CurrValue = $('#'+ValueId).val();
    var OldValue = val;
     var ModalValue = $('#ModalValue').val();
     
     $('#'+ValueId).val(OldValue);
    
     
     if(CurrValue==""){
        $('#'+ValueId).val(OldValue);
        
     }
     else{
       var ConcatValue =  CurrValue+", "+OldValue;
        $('#'+ValueId).val(ConcatValue); 
     }
      $('#modal-report').modal("hide");
    }
</script>                
            </div>
        </div>
    </div>
</div>