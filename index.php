<!doctype html>
<html>
<head>
     <title>ABC Primary School </title>
<link href="css/style.css" rel="stylesheet" type="text/css">
<link href="css/style4.0css.css" rel="stylesheet" type="text/css">
</head>
<body>
	<header>
		<a href="index.html">
		<img src="images/logo.png" alt="ABC Primary School" title="ABC Primary School"
			 width="1500px">
		</a>
	</header>
	<form action="login.php" method="post">
		<?php if (isset($_GET['error'])){ ?>
	<p class='error'><?php echo $_GET['error'];?></p>
     <?php } ?>
		<label>eClass login</label>
			<input style="top:20px" type="text" name="elogin" placeholder="eClass login" required>
		 <label>Password</label>
			<input class="password" type="password" placeholder="Password" name="password" required >
			<img src="images/hide.png" alt="" onClick="passWord()"
			 class="pass-icon" id="pass-icon">
		    <button style="padding: 10px;" type="submit" onClick="login()">Login</button>
		</form>
	<script type="text/javascript">
		let x;
	function passWord(){
		if(x==1){
			document.getElementById('password').type ='password';
			document.getElementById('pass-icon').type ='images/hide.png';
			x=0;
		}
		else{
			document.getElementById('password').type ='text';
			document.getElementById('pass-icon').src ='images/show.png';
			x=1;
		}
	}
	</script>
	<nav>
		<table cellspacing="15" cellpadding="10">
		<tr>
			<td><a href="index.html">Home</a></td>
			<td><a href="about us.html">About us</a></td>
			<td><a href="health resource.html">Health resource</a></td>
			<td><a href="Contact us.html">Contact us</a></td>
		</tr>
		</table>
	</nav>
	<img src="images/sport.png"
	     height="600px" width="1000px">
	<hr>
	<h1>Last news/activity</h1>
	<h3><a href="sport rewards pg.html">Sports Award Scheme</a></h3>
	<img src="images/sport rs.png"
		 height="150px" width="250px">
	<h3><a href="influenza vaccination.html">Influenza vaccination</a></h3>
	<img src="images/influ.png"
		 height="150px" width="250px">
	<hr>
	<footer>ABC Primary School</footer>
	<footer>Adrdress:120 San Po Kong,Wong Tai Sin,Kowloon</footer>
	<footer>Tel:24768192</footer>
	<footer>Email:info@abc.edu.hk</footer>
	
</body>
</html>
