

<x-message-banner msg="login success" class="green"/>
<x-message-banner msg="signup succcess" class="red"/>

<h1>about</h1>
<h1>{{$myName}}</h1>

<a href="/">welcome page</a>

@include('superadmin.stuname', ['StuName' => $myName])





