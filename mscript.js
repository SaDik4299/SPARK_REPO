function validate(){
	var sid=document.getElementById("sid").value;
	var sname=document.getElementById("sname").value;
	var spassword=document.getElementById("spassword").value;
	var sphone=document.getElementById("sphone").value;

	var r=/^(n|N)(0[8-9]|1[0-9]|2[0-5])\d{4}$/;
	if(!r.test(sid)){
		document.getElementById("sid").style.borderColor="red";
		return false;
	}
	if(sname.length<5 || sname.length>15){
		document.getElementById("sname").style.borderColor="red";
		return false;
	}
	if(spassword.length<8 || spassword.length>16){
		document.getElementById("spassword").style.borderColor="red";
		return false;
	}
	var j=/^[6789]\d{9}$/;
	if(!j.test(sphone)){
		document.getElementById("sphone").style.borderColor="red";
		return false;
	}
}
function lvalidate(){
	var sid=document.getElementById("sid").value;
	var spassword=document.getElementById("spassword").value;
	var r=/^(n|N)(0[8-9]|1[0-9]|2[0-8])\d{4}$/;
	if(!r.test(sid)){
		document.getElementById("sid").style.borderColor="red";
		return false;
	}
	if(spassword.length<8 || spassword.length>16){
		document.getElementById("spassword").style.borderColor="red";
		return false;
	}
}
function fvalidate(){
	var sid=document.getElementById("sid").value;
	var npassword=document.getElementById("npassword").value;
	var sphone=document.getElementById("sphone").value;

	var r=/^(n|N)(0[8-9]|1[0-9]|2[0-5])\d{4}$/;
	if(!r.test(sid)){
		document.getElementById("sid").style.borderColor="red";
		return false;
	}
	if(npassword.length<8 || npassword.length>16){
		document.getElementById("npassword").style.borderColor="red";
		return false;
	}
	var j=/^[6789]\d{9}$/;
	if(!j.test(sphone)){
		document.getElementById("sphone").style.borderColor="red";
		return false;
	}
}
function gvalidate(){
	var sid=document.getElementById("sid").value;
	var mid1=document.getElementById("mid1").value;
	var mid2=document.getElementById("mid2").value;
	var mid3=document.getElementById("mid3").value;
	var sem=document.getElementById("sem").value;



	var r=/^(n|N)(0[8-9]|1[0-9]|2[0-5])\d{4}$/;
	var k= /^(?:[0-9]|1[0-9]|20)$/;
	var s=/^(?:[0-9]|[1-5][0-9]|60)$/;
	if(!r.test(sid)){
		document.getElementById("sid").style.borderColor="red";
		return false;
	}
	if(!k.test(mid1)){
		document.getElementById("mid1").style.borderColor="red";
		return false;
	}
	if(!k.test(mid2)){
		document.getElementById("mid2").style.borderColor="red";
		return false;
	}if(!k.test(mid3)){
		document.getElementById("mid3").style.borderColor="red";
		return false;
	}
	if(!s.test(sem)){
		document.getElementById("sem").style.borderColor="red";
		return false;
	}
}