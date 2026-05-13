function valLogin(e) {
   
    document.querySelectorAll('.error-msg').forEach(msg => msg.innerHTML = "");
    let isValid = true;

    const email = document.getElementById("loginEmail").value.trim();
    const pass = document.getElementById("loginPassword").value.trim();

    if (email === "") {
        document.getElementById("loginEmailError").innerHTML = "Email is required.";
        isValid = false;
    }
    
    if (pass === "") {
        document.getElementById("loginPassError").innerHTML = "Password is required.";
        isValid = false;
    }

    if (!isValid) e.preventDefault();
    return isValid;
}


function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}
