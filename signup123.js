  document.getElementById("signupForm").addEventListener("submit", function (e) {
    e.preventDefault(); // prevent default form submit

    // Collect form values
    const firstName = document.getElementById("firstName").value;
    const surname = document.getElementById("surname").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const gender = document.querySelector('input[name="gender"]:checked')?.value || "";
    const day = document.getElementById("day").value;
    const month = document.getElementById("month").value;
    const year = document.getElementById("year").value;
    const birthday = `${year}-${month}-${day}`;

    // Send data to PHP script via fetch
    fetch("signup.php", {  // adjust this if your PHP file has a different name/path
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: new URLSearchParams({
        firstName,
        surname,
        email,
        password,
        gender,
        birthday
      }),
    })
    .then(response => response.text())
    .then(data => {
      if (data.trim() === "success") {
        alert("Signup successful! Data saved to database.");
        this.reset();
      } else {
        alert("Error saving data: " + data);
      }
    })
    .catch(error => {
      console.error("Error:", error);
      alert("An unexpected error occurred.");
    });
  });
