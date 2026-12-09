<?php
$select_site = $objData->getAll("select * from tbl_sitename where Id = '1'");
?>
<div class="footer">

		<div class="footer-inner">

			<?php echo date('Y') ." &copy; " .$select_site[0]['Name']; ?>

		</div>

		<div class="footer-tools">

			<span class="go-top">

			<i class="icon-angle-up"></i>

			</span>

		</div>

	</div>
<script type="text/javascript">
	// Deletes are posted, never linked, so a stray image tag cannot remove a record.
	function pcgPost(url, id, message, field){
		var fields = {};
		if(id !== null && id !== undefined){
			fields[(field ? field : 'id')] = id;
		}
		return pcgPostFields(url, fields, message);
	}

	function pcgPostFields(url, fields, message){
		if(!confirm(message ? message : 'Do you want to delete it?')){
			return false;
		}
		var frm = document.createElement('form');
		frm.method = 'post';
		frm.action = url;
		var token = document.createElement('input');
		token.type = 'hidden';
		token.name = '_csrf';
		token.value = '<?php echo $objModule->getCsrfToken(); ?>';
		frm.appendChild(token);
		for(var key in fields){
			if(!fields.hasOwnProperty(key)){ continue; }
			var input = document.createElement('input');
			input.type = 'hidden';
			input.name = key;
			input.value = fields[key];
			frm.appendChild(input);
		}
		document.body.appendChild(frm);
		frm.submit();
		return false;
	}
</script>
