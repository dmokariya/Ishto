Hello {{ ucwords($visitedUser["u_firstnm"]." ".$visitedUser["u_lastnm"]) }},<br/><br/>

{{ ucwords($loggedInUser["u_firstnm"]." ".$loggedInUser["u_lastnm"]) }} might be interested in some of your products as they just viewed some of your products on <a href="{{ route('home') }}">Ishto</a>. Click on the on the below button to view more details about them. Chat with them, ask them what products are interesting to them.<br/><br/>

<a href="{{ route('userDetail', $loggedInUser["u_name"]) }}">
<button type="button" 
            style="color: #fff;
            background-color: #5cb85c;
            border-color: #4cae4c;
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -ms-touch-action: manipulation;
            touch-action: manipulation;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;"
>View {{ ucwords($loggedInUser["u_firstnm"]) }}'s Profile</button></a><br/><br/>

Regards,<br/>
Team Ishto!

