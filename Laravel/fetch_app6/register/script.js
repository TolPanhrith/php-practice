const form=document.getElementById("registerForm");
const message=document.getElementById("message");

form.addEventListener("submit", async (event)=>{
    event.preventDefault();

    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const password_confirmation = document.getElementById("password_confirmation").value;

    try{
        const response=await axios.post("http://127.0.0.1:8000/api/register",
            {
                name,
                email,
                password,
                password_confirmation
            });
        console.log(response.data);
        message.textContent="Registration successful!";
        setTimeout(()=>{
            window.location.href = "../login/login.html";
        }, 1000);
    }catch(error){
        console.log(error.response);
        if(error.response?.data?.errors){
            const errors=error.response.data.errors;
            message.textContent=Object.values(errors).flat().join(" ");
        }else{
            message.textContent=error.response?.data?.message || "Registration failed.";
        }
    
    }
})