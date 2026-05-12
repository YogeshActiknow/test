<?php
    if($_SESSION['admin_type'] == '2'){ 
        $redirect1 = 'agent/married/'.$this->uri->segment(3); 
    }
?>
<div class="container-fluid">
    <div class="content">
        <div class="container-fluid">
            <div class="block border-light skin-white">
                <div class="header"><h5 class="fw-600">
                    <?php
                        if($this->uri->segment(3) == base64_encode("colaM1")){
                            //echo "Married Pension WITH Automatic COLA (No Pension)";
                            echo "Married No Pension";
                        } else if($this->uri->segment(3) == base64_encode("colaM2")){
                            echo "Married Pension WITH Automatic COLA";
                        } else if($this->uri->segment(3) == base64_encode("colaM3")){
                            echo "Married Pension NO Automatic COLA";
                        } else if($this->uri->segment(3) == base64_encode("colaM4")){
                            //echo "Married One Spouse Already Filed Pension WITH Automatic COLA (No Pension)";
                            echo "Married One Spouse already Filed No Pension";
                        } else if($this->uri->segment(3) == base64_encode("colaM5")){
                            echo "Married One Spouse Already Filed Pension WITH Automatic COLA";
                        } else {
                            echo "Married One Spouse Already Filed Pension NO Automatic COLA";
                        }

                        if(!empty($this->uri->segment(3))){ 
                            echo anchor('married?cola='.$this->uri->segment(3).'', 'Add Enrollment', ['class'=>'btn btn-info btn-sm float-right', 'title'=>'Add Enrollment']); 
                        } 
                    ?></h5>
                </div>
                <div class="body-content">
                    <form autocomplete="off">
                        <?php
                            if(!empty($_SESSION['session_married_error_msg'])){
                                echo $_SESSION['session_married_error_msg'];
                            }
                            unset($_SESSION['session_married_error_msg']);
                        ?>
                        <table class="table table-default" id="enrollments">
                            <thead>
                                <tr class="">
                                    <th>ID</th>
                                    <th>Self</th>
                                    <th>Self (DOB)</th>
                                    <th>Spouse</th>
                                    <th>Spouse (DOB)</th>
                                    <th>Created On</th>
                                    <th>Last Update t</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if(count($data) > 0){
                                        $status = $title = "";
                                        foreach($data as $key){
                                            $intake_H4 = crypto_string('decrypt', $key->intake_H4);
                                            $intake_K4 = crypto_string('decrypt', $key->intake_K4);
                                            $intake_H5 = crypto_string('decrypt', $key->intake_H5);
                                            $intake_K5 = crypto_string('decrypt', $key->intake_K5);
                                ?>  
                                <tr>
                                    <td><?= $key->id ?></td>
                                    <td><?= $intake_H4 ?></td>
                                    <td><?= $intake_H5 ?></td>
                                    <td><?= $intake_K4 ?></td>
                                    <td><?= $intake_K5 ?></td>
                                    <td><?= $key->created_on ?></td>
                                    <td><?= $key->modify_on ?></td>
                                    <td>
                                        <?= anchor("MarriedPDF/index/".base64_encode($key->id)."", '<i class="fa fa-file-pdf-o"></i>', ['class'=>'v-btn v-btn-primary icon icon-sm', 'title'=>'PDF', 'target'=>'_blank']); ?>
                                            <?= anchor("married/index/".base64_encode($key->id)."/".$this->uri->segment(3)."", '<i class="fa fa-pencil-square-o"></i>', ['class'=>'v-btn v-btn-info icon icon-sm', 'title'=>'Edit']); ?>
                                        <?php
                                        if($this->uri->segment(3) == base64_encode("colaM1")){
                                            echo anchor("married/bucket/".base64_encode($key->id)."", '<i class="fa fa-bitbucket "></i>', ['class'=>'v-btn v-btn-primary icon icon-sm', 'title'=>'Bucket', 'target'=>'_blank']);
                                        }
                                        ?>
                                            <button type='button' class='v-btn v-btn-danger icon icon-sm deleteEnrollment' id='<?= $key->id ?>' value='<?= $intake_H4 ?> and <?= $intake_K4 ?>' title='Delete'><i class='fa fa-trash'></i>
                                            </button>
                                    </td>
                                </tr>
                                <?php } } ?>
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!--=========== Modal for Permanent Delete ======================-->
<div class="modal" id="marriedRemoveModal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="marriedRemoveHeader"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <span id="marriedRemoveMsg"></span>
                <h5 id="marriedRemoveTitle"></h5><br>
                <div class="form-group row" id="marriedRemovePWD">
                    <label for="marriedRemovePassword" class="col-sm-4 col-form-label col-form-label-sm">Confirm Password:</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control form-control-sm" id="marriedRemovePassword" placeholder="**********">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" id="marriedRemoveContinue" class="btn btn-danger btn-sm">Delete</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= base_url("assets/js/jquery-3.3.1.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/popper.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/js/bootstrap.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/datatable/jquery.dataTables.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("assets/datatable/dataTables.bootstrap4.min.js"); ?>"></script>
<script type="text/javascript" src="<?= base_url("custom-js/custom.js"); ?>"></script>
<script type="text/javascript">

$(document).ready(function(){
    
    // DataTable...........................................
    $('#enrollments').DataTable();
    
    // Remove Error Message.................................
    function marriedRemoveMsg(color, title, message){
        $('#marriedRemoveMsg').html('<div class="alert alert-dismissible alert-'+color+'"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>'+title+'</strong> '+message+'</div>');
    }
    
    // Permanent Delete Modal Show Message..................
    $(document).on('click', '.deleteEnrollment', function(){
        $('#marriedRemoveHeader').html('Do you want to Permanent DELETE?');
        $('#marriedRemoveTitle').html($(this).val());
        $('#marriedRemoveContinue').show().val($(this).attr('id'));
        $('#marriedRemoveModal').modal('show');
    });
    // Permanent Delete....................................
    $('#marriedRemoveContinue').click(function(){ 
        var id          = $(this).val();
        var password    = $('#marriedRemovePassword').val();
        if(id != ''){
            if(password == ''){
                marriedRemoveMsg('danger', 'Please,', 'Enter current password.');
                return false;
            } else {
                $.ajax({
                    url         :   '<?= site_url("married/deleteEnrollment"); ?>',
                    method      :   "POST",
                    data        :   {delete_id: id, password: password},
                    success     :   function(data){
                        if(data == 'success'){
                            window.location = '<?= site_url($redirect1); ?>';
                            return false;
                        } else if(data == 'invalid_password'){
                            marriedRemoveMsg('warning', 'Invalid!', 'Current password.');
                            return false;
                        } else {
                            marriedRemoveMsg('danger', 'OOPS!', 'Something went wrong.');
                            return false;
                        }
                    }
                });
            }
        }
    });
}); 
</script>
        
    </body>
</html>