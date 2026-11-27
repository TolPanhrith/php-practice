const form = document.getElementById("loginForm");

const message = document.getElementById("message");

form.addEventListener("submit", async (event) => {
  event.preventDefault();

  const email = document.getElementById("email").value;

  const password = document.getElementById("password").value;

  try {
    const response = await axios.post(
      "http://127.0.0.1:8000/api/login",

      {
        email,
        password,
      },
    );

    console.log(response.data);

    /*
        |--------------------------------------------------------------------------
        | Get token
        |--------------------------------------------------------------------------
        */

    const token = response.data.token;

    /*
        |--------------------------------------------------------------------------
        | Get user
        |--------------------------------------------------------------------------
        */

    const user = response.data.user;

    /*
        |--------------------------------------------------------------------------
        | Save token
        |--------------------------------------------------------------------------
        */

    localStorage.setItem("token", token);

    /*
        |--------------------------------------------------------------------------
        | Save user
        |--------------------------------------------------------------------------
        */

    localStorage.setItem("user", JSON.stringify(user));

    /*
        |--------------------------------------------------------------------------
        | Check role
        |--------------------------------------------------------------------------
        */

    if (user.role === "admin") {
      window.location.href = "admin_index.html";
    } else {
      window.location.href = "user_index.html";
    }
  } catch (error) {
    console.log(error.response);

    message.textContent = error.response?.data?.message || "Login failed.";
  }
});
