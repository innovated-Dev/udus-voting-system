 document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.querySelector("form");
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
    
  const admissionNo = document.getElementById("admissionNo").value.trim();
  const password = document.getElementById("password").value.trim();

  const users = JSON.parse(localStorage.getItem("users")) || [];

  const user = users.find(
    u => u.admissionNo === admissionNo && u.password === password
  );

  if (user) {
    alert("Login successful!");
    localStorage.setItem("currentUser", JSON.stringify(user));
    window.location.href = "dashboard.php";
  } else {
    alert("Invalid Admission Number or password!");
  }
});
});
  

