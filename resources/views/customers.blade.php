<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>POS - Customers</title>
<style>body{font-family:Arial,sans-serif;max-width:800px;margin:30px auto;padding:0 16px;line-height:1.5}nav{margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid #ccc}nav a{margin-right:14px;text-decoration:none;color:#1d4ed8}nav a:hover{text-decoration:underline}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{border:1px solid #ccc;padding:8px;text-align:left}th{background:#f3f4f6}</style>
</head>
<body>
<nav><a href="/">Home</a><a href="/about">About</a><a href="/customers">Customers</a><a href="/users">Users</a></nav>
<h1>Customer Accounts</h1>
<table>
<tr><th>Full Name</th><th>Email</th><th>Phone</th></tr>
@foreach($customers as $customer)
<tr><td>{{ $customer->full_name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone }}</td></tr>
@endforeach
</table>
</body>
</html>