	<!DOCTYPE HTML>
	<html>
		<head>
			<title>
				My first page
			</title>
			<meta charset="utf-8">
			<style>
				*{
					box-sizing: border-box;
					margin: 0px;
					padding: 0px;
				}
				.container{
					display:flex;
					width:100vw;
					height:100vh;
					border: 2px solid black;
					flex-direction:column;
					align-itemts: center;
					justify-content:space-around
					}
				.header
				{
					width:90%;
					height: fit-content;
					min-height:20%;
					border: 10px double blue;
				}
				.wrap
				{
					width: 95%; /*ширина в % от родительского блока*/
					height: fit-content; /* высота блока по содержимому*/
					min-height: 70%; /*но не меньше чем 20/% от родителя*/
					border: 2px solid red;

					display: flex;
					flex-direction:row;
					justify-content: flex-end;
					align-items: center;
				}
				.footer
				{
					width: 90%; /*ширина в % от родительского блока*/
					height: fit-content; /* высота блока по содержимому*/
					min-height: 10%; /*но не меньше чем 20/% от родителя*/
					border: 2px solid blue;
					text-align:right
				}
				.anketa{
					display:_flex
					width: 30%;
					height: fit-content;
					min-height: 100%;
					border: 2px solid blue;
					padding: 20px;
				}
				.ad{
					width: 40%;
					height: fit-content;
					min-height: 50%;
					border: 2px solid green;
				}
				.mybutton{
					text-decoration: none;
					margin: 10px;
					padding: 10px;
					border: 2px solid blue;

				}            
				.form{
				text-align: center;
				padding: 20px;
				}
				.menu{
					width:95%;
					height:fit-content;
					min-height: 100px;
					border: 2px solid black
					
					display:flex;
					flex-direction:column;
					align-items:center;
					justify-content:flex-start
				}
				.menu_bar{
					width: 70%;
					height: 100%;
					display: flex;
					flex-direction: column;
					justify-content: space-around;
					
					border: 2px solid green;
					margin-right: 15px;
					padding: 20px;
				}
				.menu_with_image{
				width:90%;
				border: 4px solid blue;
				display:flex
				}
				.menu_with_button
				{
					border: 2px solid blue;
					height:30%;
					width:70%;
					margin:20px;
					padding:30px;
				}
				.background{
				background-image:url("https://abrakadabra.fun/uploads/posts/2022-03/1646801364_2-abrakadabra-fun-p-oboi-linuks-na-rabochii-stol-2.png");	
				}
			</style>
		</head>
		<body class = "background">
			<div class = "container">	
				<div class ="header">		
				<h1 style="text-align:center;">Анкета любителей GNU/LINUX</h1>
				<br>
			</div>
			<div class ="wrap">
				<div class="menu_bar">
					<div class = "menu_with_image">
					<img src ="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTZABTdWERQzNBXzB5Tr4LHCjnoIKdpeW_1-Q&s" alt="hat">
					<img src ="https://upload.wikimedia.org/wikipedia/commons/thumb/1/13/Arch_Linux_%22Crystal%22_icon.svg/250px-Arch_Linux_%22Crystal%22_icon.svg.png" width=300,height=300 alt = "arch">
					</div>
					<div class = "menu_with_button">
					<a class = "mybutton" href="index.php">На главную</a>
					<a class = "mybutton" href="obrab.php">Результаты</a>
					</div>
				</div>
				<div class = "anketa">
					<h1>Какой дистрибутив вам больше нравится</h1>
					<form action="obrab.php" method="GET">
						<label>Debian
							<input type = "checkbox"name="ptype[]" value="debian">
						</label>				
						<br>
						<label>Fedora
							<input type = "checkbox"name="ptype[]" value="Fedora">
						</label>
						<br>
						<label>Arch
							<input type = "checkbox"name="ptype[]" value="Arch">
						</label>    
						<br>
						<label>Ubuntu
							<input type = "checkbox"name="ptype[]" value="Ubuntu">
						</label>
						<br>
						<label>WINDOWS ONE LOVE
							<input type = "checkbox"name="ptype[]" value="openSUSE">
						</label>
						<br>
						<br>
						<a class = "mybutton" href="obrab.php">Результаты</a>
					</form>
					
				</div>
			</div>
			<div class ="footer">
						<H1>HELLO FROM FOOTER</H1>	
					</div>
		</div>
		</body>
	</html>
