<?php
include('../../lib/module.php');
if(!isset($_SESSION['pcb_admin_id']) || (int)$_SESSION['pcb_admin_id'] < 1){
    $objModule->redirect('../login.php');
}
$strId = isset($_REQUEST['pid']) ? preg_replace("/[^a-zA-Z0-9_-]/", "", $_REQUEST['pid']) : "";
?>
<div id="<?php echo $strId; ?>">
    <div class="control-group">
        <label class="control-label">Weight in kg<span class="required">*</span></label>
        <div class="controls">
            <input type="text" name="weight[]" class="span6 m-wrap required" maxlength="3"/>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label">Shipping Cost<span class="required">*</span></label>
        <div class="controls">
            <input type="text" id="ctr_scost"  name="scost[]"  class="span6 m-wrap required shipping_cost" maxlength="4"/>
        </div>
    </div>
</div>
