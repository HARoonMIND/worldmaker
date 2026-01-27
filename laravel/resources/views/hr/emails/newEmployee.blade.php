<html>
<body>
<div>
    <div>Dear {{ $employee_name }},</div>
    </br>
    <div>You are successfully registered as an employee.</div>
    </br>
    <div>Credentials:</div>
    <div>Username - {{$emp_code}}</div>
    <div>Password - {{$password}}</div>
    </br>
    <div><a href="{{ url($login_url) }}">{{ 'Click Here' }}</a> for login.</div>
</div>
</body>
</html>