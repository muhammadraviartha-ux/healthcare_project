<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard RS</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, Helvetica, sans-serif;
}

body{
  background:#f4f6f9;
}

/* LAYOUT */
.content{
  margin-left:240px;
  padding:30px;
}

/* DASHBOARD CARD */
.cards{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.card{
  height:110px;
  border-radius:8px;
  padding:20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  color:#fff;
  box-shadow:0 4px 10px rgba(0,0,0,0.15);
}

.card h1{
  font-size:34px;
  margin-bottom:5px;
}

.card p{
  font-size:15px;
}

.card .icon{
  font-size:60px;
  opacity:0.25;
}

/* WARNA SESUAI FOTO */
.blue{background:#17a2b8;}
.green{background:#28a745;}
.yellow{background:#ffc107; color:#000;}
.yellow .icon{color:#000;}

/* TABLE */
table{
  width:100%;
  background:#fff;
  border-collapse:collapse;
  margin-top:20px;
}

th,td{
  padding:12px;
  border-bottom:1px solid #ddd;
}

th{
  background:#343a40;
  color:#fff;
  text-align:left;
}

tr:hover{
  background:#f1f1f1;
}

a{
  text-decoration:none;
  color:inherit;
}
</style>

</head>
<body>
