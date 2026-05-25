<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERP</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#1f1f1f;
}

.wrapper{
    width:88%;
    margin:20px auto;
    background:#fff;
    min-height:92vh;
    display:flex;
}

.sidebar{
    width:170px;
    border-right:1px solid #ececec;
    padding:18px;
    display:flex;
    flex-direction:column;
}

.logo{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:30px;
    font-size:14px;
    font-weight:bold;
}

.menu a{
    display:flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
    color:#444;
    font-size:13px;
    padding:10px;
    border-radius:6px;
    margin-bottom:6px;
}

.menu a:hover{
    background:#f3f3f3;
}

.active{
    background:#f3f3f3;
}

.logout{
    margin-top:auto;
    font-size:12px;
    color:#666;
}

.content{
    flex:1;
}

.topbar{
    height:55px;
    border-bottom:1px solid #ececec;
    display:flex;
    align-items:center;
    padding:0 20px;
    font-size:13px;
    color:#444;
}

.main{
    padding:20px;
}

.flex-between{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn{
    background:#343a40;
    color:white;
    border:none;
    border-radius:8px;
    padding:10px 14px;
    font-size:12px;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    text-align:left;
    font-size:12px;
    color:#777;
    padding:14px 10px;
    border-bottom:1px solid #ececec;
}

table td{
    padding:16px 10px;
    border-bottom:1px solid #f5f5f5;
    font-size:13px;
    color:#333;
}

.badge{
    padding:4px 10px;
    border-radius:20px;
    font-size:11px;
    font-weight:bold;
}

.green{
    background:#dff5e4;
    color:#28a745;
}

.red{
    background:#fde2e2;
    color:#dc3545;
}

.action{
    cursor:pointer;
    font-size:14px;
}
.dropdown{
    position:relative;
    display:inline-block;
}

.dropbtn{
    cursor:pointer;
    font-size:15px;
    color:#444;
}

.dropdown-content{
    display:none;
    position:absolute;
    right:0;
    top:25px;
    background:white;
    min-width:170px;
    border:1px solid #eee;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    z-index:1;
    padding:10px 0;
}

.dropdown-content a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 18px;
    text-decoration:none;
    color:#333;
    font-size:14px;
}

.dropdown-content a:hover{
    background:#f7f7f7;
}

.dropdown:hover .dropdown-content{
    display:block;
}

.delete{
    color:red !important;
}

.modal{
    width:420px;
    background:#fff;
    margin:40px auto;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.modal h3{
    text-align:center;
    margin-bottom:20px;
    font-size:18px;
}

.input{
    width:100%;
    border:1px solid #ececec;
    padding:12px;
    border-radius:6px;
    margin-bottom:14px;
    font-size:13px;
}

.modal-footer{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:10px;
    margin-top:25px;
}

.cancel-btn{
    border:none;
    background:#f1f1f1;
    color:#444;
    padding:10px 18px;
    border-radius:8px;
    font-size:12px;
    cursor:pointer;
}

.modal-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.35);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.popup{
    width:430px;
    background:#fff;
    border-radius:6px;
    padding:28px;
}

.popup h2{
    text-align:center;
    font-size:30px;
    font-weight:bold;
    margin-bottom:28px;
    color:#333;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    font-size:14px;
    margin-bottom:8px;
    font-weight:600;
    color:#333;
}

.input{
    width:100%;
    height:42px;
    border:1px solid #e5e5e5;
    border-radius:8px;
    padding:0 14px;
    font-size:13px;
    color:#333;
    outline:none;
    background:#fafafa;
}

.input::placeholder{
    color:#aaa;
}

select.input{
    cursor:pointer;
}

.modal-footer{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
}

.cancel-btn{
    border:none;
    background:#f1f1f1;
    color:#444;
    padding:10px 18px;
    border-radius:8px;
    font-size:12px;
    cursor:pointer;
}

.submit-btn{
    border:none;
    background:#343a40;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    font-size:12px;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="wrapper">

<div class="sidebar">

<div class="logo">
<i class="fa-solid fa-database"></i>
ERP
</div>

<div class="menu">

<a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
<i class="fa-solid fa-users"></i>
Customers
</a>

<a href="/services"
class="{{ request()->is('services') ? 'active' : '' }}">
<i class="fa-solid fa-briefcase"></i>
Services
</a>

<a href="/subscriptions"
class="{{ request()->is('subscriptions') ? 'active' : '' }}">
<i class="fa-solid fa-file"></i>
Subscription
</a>

</div>

<div class="logout">
<i class="fa-solid fa-right-from-bracket"></i>
Sign Out
</div>

</div>

<div class="content">

<div class="topbar">
@yield('title')
</div>

<div class="main">
@yield('content')
</div>

</div>

</div>

</body>
</html>