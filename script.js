function loginProvjera(e) {
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;
    let poruka = "";

    if(username.length < 4 || username.length > 20){
        poruka += "Korisničko ime mora biti između 4 i 20 karaktera.<br>";
    }
    if(password.length < 4 || password.length > 6){
        poruka += "Lozinka mora biti između 4 i 6 karaktera.";
    }
    if(poruka !== ""){
        document.getElementById("poruka").innerHTML = poruka;
        e.preventDefault();
        return false;
    } else {
        document.getElementById("poruka").innerHTML = "";
    }
    return true;
}

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("loginForm").addEventListener("submit", loginProvjera);
});

function registracija(e) {
    let usernameReg = document.getElementById("username").value;
    let passwordReg = document.getElementById("password").value;
    let poruka = "";

    if (usernameReg.length < 4 || usernameReg.length > 20) {
        poruka += "Korisničko ime mora biti između 4 i 20 karaktera.<br>";
    }
    if (passwordReg.length < 4 || passwordReg.length > 6) {
        poruka += "Lozinka mora biti između 4 i 6 karaktera.";
    }
    if (poruka !== "") {
        document.getElementById("poruka").innerHTML = poruka;
        e.preventDefault();
        return false;
    } else {
        document.getElementById("poruka").innerHTML = "";
    }
    return true;
}

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("registrationForm").addEventListener("submit", registracija);
});