<!DOCTYPE html>
<html lang="en">
<head>
<title>JavaScript Hide Button After Click</title>
</head>
<body>


 <!-- <BUTTON ONCLICK="ShowAndHide()">Click me</BUTTON>
 <BUTTON ID="SectionName">Click me</BUTTON> -->

 <button class="btn1">CLICK</button> 
<button class="btn2">wow you really clicked</button> 

</body>
<SCRIPT>

document.querySelector('.btn2').style.display = 'none'; 
document.querySelector('.btn1').addEventListener('click', showBtn); 

function showBtn(e) { 
 document.querySelector('.btn2').style.display = 'block'; 
 e.preventDefault(); 
} 

// function ShowAndHide() {
//     var x = document.getElementById('SectionName');
//     if (x.style.display == 'none') {
//         x.style.display = 'block';
//     } else {
//         x.style.display = 'none';
//     }
// }
</SCRIPT>
</html>