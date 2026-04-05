const registerForm = document.getElementById("registerForm");

registerForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(registerForm);
    
    try {
        const res = await fetch("http://localhost/ecommerce-system/backend/auth/register.php", {
            method: "POST",
            body: formData
        });

        const result = await res.text();

        if(result === "success") {
            alert("Registration successful! Please login.");
            window.location.href = "login.html";
        } else {
            alert(result); // shows error from PHP
        }
    } catch (error) {
        alert("Error during registration: " + error.message);
    }
});
