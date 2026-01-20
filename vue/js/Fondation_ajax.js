
/************************************************************************
                                                Fonctions d'appels AJAX
************************************************************************/


	function getXhr(){
		var xhr = null;
		try {
  			xhr = new XMLHttpRequest();
			//xhr.overrideMimeType('text/html');
		}
		catch(e)
		{
   			xhr = new ActiveXObject("Microsoft.XMLHTTP");
		}
		return xhr;
	}
	
	function call (url, response, concatener) {
		var xhr = getXhr();
		xhr.onreadystatechange  = function()
    	{
			if(xhr.readyState == 4 && xhr.status  == 200){
				var d = document.createElement('div');
				d.innerHTML = xhr.responseText;
				response.innerHTML = "";
				response.appendChild(d);
			}
    	};
   	xhr.open( "GET", url,  true);
   	xhr.send(null);
	}
	function call_asynch (url, response, concatener) {
		var xhr = getXhr();
		xhr.open( "GET", url,  false);
		xhr.send(null);
		if(concatener == 1){
                response.innerHTML += xhr.responseText;
		}else{
			var d = document.createElement('div');
			
			//alert(d.style.height);
			d.innerHTML = xhr.responseText;
			response.innerHTML = "";
			response.appendChild(d);	
		}
	}
	function call_post (url,argument,response) {
		var xhr = getXhr();
		
		var d = document.createElement('div');
		xhr.open( "POST", url,  false);
		xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
		xhr.send(argument);
		response.innerHTML = "";
		d.innerHTML = xhr.responseText;
		response.appendChild(d);
	}

