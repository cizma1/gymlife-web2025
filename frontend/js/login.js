const container = document.getElementById("container");
const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");

// Toggle between sign-up and sign-in panels
registerBtn.addEventListener("click", () => {
  container.classList.add("active");
});

loginBtn.addEventListener("click", () => {
  container.classList.remove("active");
});

// Handle login form submit
document.querySelector(".sign-in form").addEventListener("submit", function (e) {
  e.preventDefault();
  const email = document.getElementById("logEmail").value.trim();
  const password = document.getElementById("logPassword").value.trim();

  if (!email || !password) {
    toastr.error("Please enter both email and password.");
    return;
  }

  UserService.login({ email, password });
});

// Handle register form submit
document.querySelector(".sign-up form").addEventListener("submit", function (e) {
  e.preventDefault();
  const name = document.getElementById("regName").value.trim();
  const email = document.getElementById("regEmail").value.trim();
  const password = document.getElementById("regPassword").value.trim();

  if (!name || !email || !password) {
    toastr.error("Please fill all registration fields.");
    return;
  }

  UserService.register({ name, email, password });
});
