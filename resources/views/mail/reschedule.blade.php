<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h6 style="font-size: 22px; font-weight:bold;">Dear : {{$mailname}}</h6>
    <h4>{{$mailsubject}}</h4>
    Date : {{$maildate}} <br>
    Time : {{$mailtime}} <br>
    Service Name : {{$mailservicename}} <br>
    Stylish Name : {{$mailemployeename}}
    <p>{{$mailmessage}}</p>
</body>
</html>
