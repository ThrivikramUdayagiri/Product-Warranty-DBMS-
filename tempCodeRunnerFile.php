<?php
<script>

const dropdown = document.getElementById("countryCode");

fetch("https://countriesnow.space/api/v0.1/countries/codes")

.then(response => response.json())

.then(data => {

let countries = [];

data.forEach(country => {

if(country.idd && country.idd.root){

let root = country.idd.root;
let suffix = country.idd.suffixes ? country.idd.suffixes[0] : "";

let code = root + suffix;

countries.push({
name: country.name.common,
code: code
});

}

});

countries.sort((a,b)=>a.name.localeCompare(b.name));

countries.forEach(country => {

if(country.code !== "+91"){

let option = document.createElement("option");

option.value = country.code;

option.text = country.name + " (" + country.code + ")";

dropdown.appendChild(option);

}

});

})

.catch(error => {

console.log("API failed, default +91 kept");

});

</script>

</body>
</html>