document.addEventListener("DOMContentLoaded", () => {
    const signupForm = document.querySelector("form");
    signupForm.addEventListener("submit", (e) => {
      e.preventDefault();

  const fullname = document.getElementById("fullname").value.trim();
  const admissionNo = document.getElementById("admissionNo").value.trim();
  const password = document.getElementById("password").value;
  const confirmPassword = document.getElementById("confirmPassword").value;

  if (!fullname || !admissionNo || !password || !confirmPassword) {
    alert("Please fill all fields!");
    return;
  }

  if (password !== confirmPassword) {
    alert("Passwords do not match!");
    return;
  }
  const users = JSON.parse(localStorage.getItem("users")) || [];
  const existingUser = users.find(u => u.admissionNo === admissionNo);
  if (existingUser) {
    alert("admission number already exists! Choose a different one.");
    return;
  }

  const newUser = { fullname, admissionNo, password };
  users.push(newUser);

  localStorage.setItem("users", JSON.stringify(users));

  alert("Sign-up successful! You can now log in.");
  window.location.href = "index.html";
});
});


