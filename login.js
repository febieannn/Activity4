function validateForm() {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (email === "" || password === "") {
        alert("Please fill in both username and password.");
        return false; 
    }

    
    console.log("Email:", email);
    console.log("Password:", password);

    return true; 
}