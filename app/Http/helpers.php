<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function slugify($text) {
    $text = str_replace('&amp;', 'and', $text);
// replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);

// transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

// remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);

// trim
    $text = trim($text, '-');

// remove duplicate -
    $text = preg_replace('~-+~', '-', $text);

// lowercase
    $text = strtolower($text);

    if (empty($text)) {
        return 'n-a';
    }

    return $text;
}

function welcomeEmail($name, $email)
{
    
    $data["subject"] = App\EmailTemplate::where('type', 'welcome_email_subject')->first()->value;
    $data["email"] = $email;
    $messageContent = App\EmailTemplate::where('type', 'welcome_email')->first()->value;
    $messageContent = str_replace("{name}", $name, $messageContent);
    
    Mail::send('auth.emails.contentEmail', array('messageContent' => $messageContent), function($message) use ($data) {
        $message->to($data['email'])
                ->replyTo(env('MAIL_REPLY_TO'), env('MAIL_REPLY_TO_NAME'))
                ->subject($data['subject']);
    });
    
}

function updatePopularity($type, $ids){
    
    if($type == "list_view"){
        $increment = 1;
    }else if($type == "modal_view"){
        $increment = 2;
    }else if($type == "detail_view"){
        $increment = 3;
    }
    
    DB::table('tbl_item')
        ->whereIn('i_id', $ids)
        ->update([
            'popularity' => DB::raw('popularity + '.$increment)
        ]);
}

function get_forum_tags($id)
{
    $category = \DB::table('forum_tags')
        ->where('id',$id)
        ->first();
        
    return $category->name;
}

function get_user_detail($id)
{
    $users = \DB::table('users')
        ->where('u_id',$id)
        ->first();

    // Discussions outlive their authors: deleted accounts used to crash the
    // listing with "Trying to get property of non-object".
    if (!$users) {
        $users = (object) array(
            'u_id'      => 0,
            'u_name'    => 'deleted-user',
            'u_firstnm' => 'Deleted',
            'u_lastnm'  => 'user',
            'u_image'   => '',
        );
    }

    return $users;
}

function clean_html($text)
{
    $allowed = '<p><br><b><strong><i><em><u><ul><ol><li><a><blockquote><h3><h4>';
    $text = strip_tags((string) $text, $allowed);

    // strip event handlers and javascript: urls left behind by the editor
    $text = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $text);
    $text = preg_replace('/javascript\s*:/i', '', $text);

    return $text;
}

function get_count_category($id)
{
    $users = \DB::table('forum_discussion')
        ->where('category',$id)
        ->count();

    return $users;
}

function get_count_comments($post_id)
{
    
    $commentCount = \DB::table('comments')
            ->where('comments.post_id','=',$post_id)
            ->where('comments.step_id','=',0)
            ->count();
    
    return $commentCount;
}