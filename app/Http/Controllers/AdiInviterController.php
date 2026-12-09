<?php

namespace App\Http\Controllers;

class AdiInviterController extends Controller
{
	public function inpage_model($page = '')
	{
		$base_path = getcwd();
		$contents = $adi_title = '';
		
		include($base_path.DIRECTORY_SEPARATOR.'find_friends'.DIRECTORY_SEPARATOR.'adi_inpage.php');
		$adi_title = 'Import Contacts';

		$roor_rel_url = $adiinviter->settings['adiinviter_root_url_rel'];

		return view('adiinviter', [
			'adi_roor_rel_url' => $roor_rel_url,
			'adi_contents'  => $contents,
			'adi_title'     => $adi_title,
		]);
	}


	public function invite_history($page = '')
	{
		$base_path = getcwd();
		$contents = $adi_title = '';

		include($base_path.DIRECTORY_SEPARATOR.'find_friends'.DIRECTORY_SEPARATOR.'adi_invite_history.php');
		$adi_title = 'Invite History';

		$roor_rel_url = $adiinviter->settings['adiinviter_root_url_rel'];

		return view('adiinviter', [
			'adi_roor_rel_url' => $roor_rel_url,
			'adi_contents'  => $contents,
			'adi_title'     => $adi_title,
		]);
	}

	public function verify_invitation($page = '')
	{
		$base_path = getcwd();
		$contents = $adi_title = '';

		include($base_path.DIRECTORY_SEPARATOR.'find_friends'.DIRECTORY_SEPARATOR.'adi_verify.php');
		$adi_title = 'Verify Invitation';

		$roor_rel_url = $adiinviter->settings['adiinviter_root_url_rel'];

		return view('adiinviter', [
			'adi_roor_rel_url' => $roor_rel_url,
			'adi_contents'  => $contents,
			'adi_title'     => $adi_title,
		]);
	}

}
