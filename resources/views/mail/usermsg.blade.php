<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h6 style="font-size:22px;">{{$username}}</h6>
    <h4>{{$mailsubject}}</h4>
    <p>{{$mailmessage}}</p>

<p>
  <strong>Your Register Credentials:</strong><br>
  Email: <span style="display:inline-block;padding:4px 8px;background-color:#f0f0f0;border-radius:4px;color:#0564E8;font-family:Arial, sans-serif;">{{$usermail}}</span><br>
  Password: <span style="display:inline-block;padding:4px 8px;background-color:#f0f0f0;border-radius:4px;color:#e63946;font-family:Arial, sans-serif;">{{$userpassword}}</span>
</p>
</body>
</html>