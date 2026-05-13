function val(e) {
   
    document.querySelectorAll('.error-msg').forEach(msg => msg.innerHTML = "");
    document.querySelectorAll('input').forEach(input => input.classList.remove('invalid'));

    let isValid = true;

    
    const name = document.getElementById("regName").value.trim();
    const email = document.getElementById("regEmail").value.trim();
    const pass = document.getElementById("regPassword").value.trim();
    const conf = document.getElementById("regConfirmPassword").value.trim();


    let nameErrors = [];
    if (name === "") {
        nameErrors.push("Required field.");
    } else {
        if (name.length < 3) nameErrors.push("At least 3 characters.");
        if (!isNaN(name)) nameErrors.push("Cannot be only numbers.");
    }
    
    if (nameErrors.length > 0) {
        document.getElementById("nameError").innerHTML = nameErrors.join("<br>"); 
        document.getElementById("regName").classList.add("invalid");
        isValid = false;
    }

    
    let emailErrors = [];
    const emailPat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        emailErrors.push("Required field.");
    } else if (!emailPat.test(email)) {
        emailErrors.push("Invalid email format (e.g., name@mail.com).");
    }

    if (emailErrors.length > 0) {
        document.getElementById("emailError").innerHTML = emailErrors.join("<br>");
        document.getElementById("regEmail").classList.add("invalid");
        isValid = false;
    }

  
    let passErrors = [];
    if (pass === "") {
        passErrors.push("Required field.");
    } else {
        if (pass.length < 8) passErrors.push("At least 8 characters.");
        if (!/[A-Z]/.test(pass)) passErrors.push("Must contain an uppercase letter.");
        if (!/[0-9]/.test(pass)) passErrors.push("Must contain a number.");
        if (!/[!@#$%^&*]/.test(pass)) passErrors.push("Must contain a special character.");
    }

    if (passErrors.length > 0) {
        document.getElementById("passError").innerHTML = passErrors.join("<br>");
        document.getElementById("regPassword").classList.add("invalid");
        isValid = false;
    }

    
    if (conf === "") {
        document.getElementById("confError").innerHTML = "Please confirm your password.";
        document.getElementById("regConfirmPassword").classList.add("invalid");
        isValid = false;
    } else if (pass !== conf) {
        document.getElementById("confError").innerHTML = "Passwords do not match.";
        document.getElementById("regConfirmPassword").classList.add("invalid");
        isValid = false;
    }

   
    if (!isValid) {
        e.preventDefault();
    }

   
    return isValid;
}
function togglePassword(id) {
    const input = document.getElementById(id);
    if (input) { 
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }
}