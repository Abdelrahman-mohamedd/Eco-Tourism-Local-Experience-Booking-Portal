function valGuideSetup(e) {
    console.log("Validation started..."); 

    
    const checkboxes = document.querySelectorAll('input[name="languages[]"]');
    let isChecked = false;

    
    checkboxes.forEach((cb) => {
        if (cb.checked) {
            isChecked = true;
        }
    });

    const langBox = document.getElementById("languagesBox");
    const langError = document.getElementById("langError");

    if (!isChecked) {
        e.preventDefault(); 
        langError.innerHTML = "Please select at least one language!";
        if(langBox) langBox.classList.add("invalid-box");
        
        
        langBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        return false;
    } else {
        langError.innerHTML = "";
        if(langBox) langBox.classList.remove("invalid-box");
        return true;
    }
}