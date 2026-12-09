<?php
include('../lib/module.php');
include("includes/chksession.php");
$strId = isset($_REQUEST['pid']) ? preg_replace("/[^a-zA-Z0-9_-]/", "", $_REQUEST['pid']) : "";
?>
<div id="<?php echo $strId; ?>">
<div class="control-group">
    <label class="control-label">Weight in kg<span class="required">*</span></label>
    <div class="controls">
        <input type="text" name="weight[]" value="" class="span6 m-wrap required" maxlength="3"/>
    </div>
</div>

<div class="control-group">
    <label class="control-label">Shipping Cost<span class="required">*</span></label>
    <div class="controls">
        <input type="text" id="ctr_scost"  name="ctr_scost[]" value="" class="span6 m-wrap required" maxlength="4"/>
    </div>
</div>
<div class="control-group">
    <label class="control-label">Fuel Cost<span class="required">*</span></label>
    <div class="controls">
        <input type="text" id="fuel_cost" name="fuel_cost[]" value="" class="span6 m-wrap required" />
    </div>
</div>
</div>
